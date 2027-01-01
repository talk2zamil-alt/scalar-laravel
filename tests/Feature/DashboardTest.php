<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Price;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function owner(): User
    {
        return User::factory()->create(['email' => 'owner@example.com', 'password' => 'a-long-password']);
    }

    public function test_strangers_are_sent_to_the_login_page(): void
    {
        foreach (['/admin', '/admin/services', '/admin/services/1/edit', '/admin/prices/1/edit', '/admin/posts'] as $page) {
            $this->get($page)->assertRedirect('/login');
        }

        $this->put('/admin/prices/1', ['amount' => 1])->assertRedirect('/login');
        $this->delete('/admin/services/1')->assertRedirect('/login');
        $this->assertSame(100000, Price::find(1)->amount);
    }

    public function test_the_owner_can_log_in_and_out(): void
    {
        $this->owner();

        $this->post('/login', ['email' => 'owner@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'owner@example.com', 'password' => 'a-long-password'])->assertRedirect('/admin');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_guessing_the_password_is_stopped(): void
    {
        foreach (range(1, 5) as $try) {
            $this->post('/login', ['email' => 'owner@example.com', 'password' => 'guess'])->assertRedirect();
        }

        $this->post('/login', ['email' => 'owner@example.com', 'password' => 'guess'])->assertTooManyRequests();
    }

    public function test_the_first_page_shows_what_is_in_the_database(): void
    {
        $this->app['env'] = 'local';
        config(['scalar.save_to' => storage_path('framework/testing/dashboard')]);
        $this->artisan('site:save'); // everything is saved for the website now
        $this->actingAs($this->owner())->get('/admin')->assertOk()
            ->assertSee('₦100,000')->assertSee('Spice Route Kitchen')->assertSee('No new changes');

        Price::find(1)->update(['amount' => 90000]);
        $this->get('/admin')->assertSee('₦90,000')->assertSee('You have changes to put online.');

        File::deleteDirectory(storage_path('framework/testing/dashboard'));

        // It also works with nothing in it.
        Service::query()->delete();
        Price::query()->delete();
        Post::query()->delete();
        $this->get('/admin')->assertOk()->assertSee('No price yet')->assertSee('No posts yet.');
    }

    public function test_every_form_opens(): void
    {
        $this->actingAs($this->owner());

        foreach (['services/create', 'services/1/edit', 'services/1/prices/create', 'prices/1/edit', 'posts/create', 'posts/1/edit'] as $page) {
            $this->get("/admin/$page")->assertOk()->assertSee('Save');
        }
    }

    public function test_the_owner_can_change_a_price(): void
    {
        $price = ['name' => 'Landing page', 'amount' => '120000', 'is_from' => '1', 'text' => 'One page.', 'position' => 1];

        $this->actingAs($this->owner())->put('/admin/prices/1', $price)->assertRedirect('/admin/services');
        $this->get('/services')->assertSee('From ₦120,000');

        $this->put('/admin/prices/1', ['amount' => '120,000'] + $price)->assertSessionHasErrors('amount');
    }

    public function test_the_owner_can_add_change_and_delete_a_service(): void
    {
        $service = [
            'title' => 'Logo design', 'text' => 'A new logo.', 'points' => "Three ideas\r\n\r\nFinal files",
            'message' => 'Hello Scalar, I want a logo.', 'position' => 9, 'extra' => '0',
        ];

        $this->actingAs($this->owner())->post('/admin/services', $service)->assertRedirect('/admin/services');
        $new = Service::firstWhere('slug', 'logo-design');
        $this->assertSame(['Three ideas', 'Final files'], $new->points);

        $this->put("/admin/services/$new->id", ['title' => 'Logos'] + $service);
        $this->get('/services')->assertSee('<h2>Logos</h2>', false)->assertSee('id="logo-design"', false);

        $this->post("/admin/services/$new->id/prices", ['name' => 'Logo', 'amount' => 30000, 'is_from' => '0', 'text' => 'One logo.', 'position' => 1]);
        $this->get('/services')->assertSee('<strong>₦30,000</strong>', false);

        $this->delete("/admin/services/$new->id");
        $this->get('/services')->assertDontSee('Logos');
        $this->assertSame(0, Price::where('name', 'Logo')->count());
    }

    public function test_the_owner_can_write_a_post_with_a_picture(): void
    {
        Storage::fake('public');
        $post = [
            'title' => 'New shop', 'label' => 'Website', 'date' => '2027-01-05', 'summary' => 'A shop.',
            'body' => '## What we did', 'published' => '0',
        ];

        $this->actingAs($this->owner())
            ->post('/admin/posts', $post + ['picture' => UploadedFile::fake()->image('shop.jpg')])
            ->assertRedirect('/admin/posts');

        $new = Post::firstWhere('slug', 'new-shop');
        $first = substr($new->picture, strlen('/storage/'));
        Storage::disk('public')->assertExists($first);
        $this->get('/work/new-shop')->assertNotFound();

        // Saving without a new picture keeps the old one.
        $this->put("/admin/posts/$new->id", ['published' => '1'] + $post);
        $this->get('/work/new-shop')->assertSee('<h2>What we did</h2>', false)->assertSee($new->picture);

        // A new picture replaces the old file.
        $this->put("/admin/posts/$new->id", $post + ['picture' => UploadedFile::fake()->image('new.png')]);
        Storage::disk('public')->assertMissing($first);

        $this->put("/admin/posts/$new->id", $post + ['picture' => UploadedFile::fake()->create('virus.php', 10)])
            ->assertSessionHasErrors('picture');

        $this->delete("/admin/posts/$new->id");
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_the_command_makes_a_login(): void
    {
        $this->artisan('owner:create')
            ->expectsQuestion('Your email', 'owner@example.com')
            ->expectsQuestion('Choose a password (you will not see it while you type)', 'a-long-password')
            ->assertSuccessful();

        $this->post('/login', ['email' => 'owner@example.com', 'password' => 'a-long-password']);
        $this->assertAuthenticated();
    }

    public function test_a_website_with_both_long_pictures_joins_the_preview(): void
    {
        Storage::fake('public');
        $post = [
            'title' => 'New shop', 'label' => 'Website', 'date' => '2027-01-05', 'summary' => 'A shop.', 'body' => 'Hello',
            'link' => 'https://shop.example.com', 'business' => 'Fashion', 'published' => '1',
        ];

        // Without the two long pictures, it is only on the Work page.
        $this->actingAs($this->owner())->post('/admin/posts', $post);
        $new = Post::firstWhere('slug', 'new-shop');
        $this->get('/')->assertDontSee('New shop');

        $this->put("/admin/posts/$new->id", $post + [
            'computer_picture' => UploadedFile::fake()->image('computer.png', 1280, 4000),
            'phone_picture' => UploadedFile::fake()->image('phone.png', 390, 4000),
        ])->assertRedirect('/admin/posts');

        $this->get('/work/new-shop')->assertSee('Fashion. Website');
        $this->get('/')->assertSee('New shop')->assertSee('Tea and Flames')->assertSee($new->refresh()->phone_picture);

        // A page on our own website can be the link, but not just any text.
        $this->put("/admin/posts/$new->id", ['link' => '/westlux/'] + $post)->assertSessionHasNoErrors();
        $this->put("/admin/posts/$new->id", ['link' => 'javascript:alert(1)'] + $post)->assertSessionHasErrors('link');
        $this->put("/admin/posts/$new->id", ['link' => '//shop.example.com'] + $post)->assertSessionHasErrors('link');

        // Deleting the post deletes its pictures too.
        $this->delete("/admin/posts/$new->id");
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
