<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_every_page_opens(): void
    {
        foreach (['/', '/services', '/about', '/work', '/work/spice-route-kitchen', '/sitemap.xml'] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_a_wrong_link_shows_our_own_page(): void
    {
        $this->get('/nothing-here')->assertNotFound()->assertSee('This page is not here');
        $this->get('/work/nothing-here')->assertNotFound();
    }

    public function test_prices_on_the_website_come_from_the_database(): void
    {
        $this->get('/')->assertSee('Websites cost from ₦100,000');

        Service::firstWhere('slug', 'websites')->prices()->first()->update(['amount' => 90000]);

        $this->get('/')->assertSee('Websites cost from ₦90,000');
        $this->get('/services')->assertSee('From ₦90,000');
    }

    public function test_visitors_cannot_see_drafts(): void
    {
        Post::first()->update(['published' => false]);

        $this->get('/work')->assertDontSee('Spice Route Kitchen</a>', false);
        $this->get('/work/spice-route-kitchen')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('spice-route-kitchen');
    }

    public function test_code_typed_in_a_post_does_not_run(): void
    {
        Post::first()->update(['body' => "Hello <script>alert('x')</script> [bad](javascript:alert(1))"]);

        $this->get('/work/spice-route-kitchen')
            ->assertDontSee('<script>alert', false)
            ->assertDontSee('javascript:alert', false);
    }

    public function test_the_new_spice_route_words_keep_your_own_changes(): void
    {
        $post = Post::firstWhere('slug', 'spice-route-kitchen');
        $post->update([
            'summary' => 'My own summary.',
            'body' => "My own first line.\r\n\r\n- No bookings for times when the restaurant is closed\r\n",
        ]);

        (require database_path('migrations/2026_12_30_010000_renew_spice_route_post.php'))->up();

        $post->refresh();
        $this->assertSame('My own summary.', $post->summary);
        $this->assertStringStartsWith('My own first line.', $post->body);
        $this->assertStringContainsString("## The owner's dashboard", $post->body);
    }
}
