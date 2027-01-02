<?php

namespace Tests\Feature;

use App\Models\Post;
use Database\Seeders\WestluxPostSeeder;
use ErrorException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Sleep;
use Tests\TestCase;

class SaveWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private string $folder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->folder = storage_path('framework/testing/website');
        File::deleteDirectory($this->folder);
        config(['scalar.save_to' => $this->folder, 'scalar.whatsapp' => '2348012345678']);
        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->folder);
        parent::tearDown();
    }

    private function everything(): string
    {
        return collect(File::allFiles($this->folder))
            ->filter(fn ($file) => in_array($file->getExtension(), ['html', 'xml', 'txt']))
            ->map(fn ($file) => $file->getContents())
            ->implode("\n");
    }

    public function test_it_saves_every_page_with_the_live_address(): void
    {
        $this->artisan('site:save')->assertSuccessful();

        foreach (['index', 'services/index', 'work/index', 'about/index', 'work/spice-route-kitchen/index', '404'] as $page) {
            $this->assertFileExists("$this->folder/$page.html");
        }

        $this->assertFileExists("$this->folder/js/site.js");
        $this->assertStringContainsString('<link rel="canonical" href="https://scalar.ng/services/">', File::get("$this->folder/services/index.html"));
        $this->assertStringContainsString('<loc>https://scalar.ng/work/spice-route-kitchen/</loc>', File::get("$this->folder/sitemap.xml"));
        $this->assertStringNotContainsString('localhost', $this->everything());
    }

    public function test_private_things_are_not_saved(): void
    {
        $this->artisan('site:save')->assertSuccessful();

        $this->assertStringNotContainsString('8012345678', $this->everything());
        $this->assertStringContainsString('wa.me/2340000000000', $this->everything());
        $this->assertFileDoesNotExist("$this->folder/css/admin.css");
        $this->assertDirectoryDoesNotExist("$this->folder/admin");
        $this->assertDirectoryDoesNotExist("$this->folder/login");
    }

    public function test_it_stops_when_a_post_has_the_real_number(): void
    {
        Post::first()->update(['body' => 'Call me on 0801 234 5678']);

        $this->artisan('site:save')->assertFailed();
        $this->assertDirectoryDoesNotExist($this->folder);
    }

    public function test_only_published_posts_and_their_pictures_are_saved(): void
    {
        $picture = UploadedFile::fake()->image('shop.jpg')->store('posts', 'public');
        $post = Post::create([
            'title' => 'New shop', 'label' => 'Website', 'date' => '2027-01-05', 'summary' => 'A shop.',
            'body' => 'Hello', 'picture' => "/storage/$picture", 'published' => false,
        ]);

        $this->artisan('site:save')->assertSuccessful();
        $this->assertStringNotContainsString('New shop', $this->everything());
        $this->assertDirectoryDoesNotExist("$this->folder/storage");

        $post->update(['published' => true]);
        $this->artisan('site:save')->assertSuccessful();
        $this->assertFileExists("$this->folder/work/new-shop/index.html");
        $this->assertFileExists("$this->folder/storage/$picture");

        // Hiding it again takes it off the website.
        $post->update(['published' => false]);
        $this->artisan('site:save')->assertSuccessful();
        $this->assertFileDoesNotExist("$this->folder/work/new-shop/index.html");
        $this->assertFileDoesNotExist("$this->folder/storage/$picture");
    }

    public function test_it_tries_again_when_windows_refuses_a_file_for_a_moment(): void
    {
        Sleep::fake();
        $refused = 0;
        View::composer('pages.about', function () use (&$refused) {
            if ($refused < 2) {
                $refused++;
                throw new ErrorException('rename(): Access is denied (code: 5)');
            }
        });

        $this->artisan('site:save')->assertSuccessful();
        $this->assertSame(2, $refused);
        $this->assertFileExists("$this->folder/about/index.html");
    }

    public function test_it_stops_when_a_link_goes_nowhere(): void
    {
        Post::first()->update(['published' => false]);

        $this->artisan('site:save')
            ->expectsOutputToContain('links to /work/spice-route-kitchen')
            ->assertFailed();
    }

    public function test_the_westlux_preview_is_saved_but_kept_out_of_google(): void
    {
        $this->seed(WestluxPostSeeder::class); // a second time must not add a second post
        $this->assertSame(1, Post::where('title', 'Westlux Originals')->count());

        $this->artisan('site:save')->assertSuccessful();

        $this->assertStringContainsString('noindex', File::get("$this->folder/westlux/index.html"));
        $this->assertStringNotContainsString('scalar.ng/westlux/', File::get("$this->folder/sitemap.xml"));
        $this->assertStringContainsString('href="/westlux/"', File::get("$this->folder/index.html"));

        // Nobody can send an order or a message from the preview.
        $this->assertDoesNotMatchRegularExpression('/<form|fetch\(|wa\.me|\d{10}/', File::get("$this->folder/westlux/store.js").File::get("$this->folder/westlux/index.html"));
    }
}
