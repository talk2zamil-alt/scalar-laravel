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
        foreach (['/', '/services', '/about', '/work', '/work/spice-route-kitchen', '/work/tea-and-flames', '/work/ozovehe-fittings', '/work/kogi-colour-culture-fest', '/sitemap.xml'] as $page) {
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
        $this->get('/')->assertSee('From ₦100,000')->assertSee('"@context":"https://schema.org"', false);
        $this->get('/services')->assertSee('Websites cost from ₦100,000');

        Service::firstWhere('slug', 'websites')->prices()->first()->update(['amount' => 90000]);

        $this->get('/')->assertSee('From ₦90,000')->assertDontSee('From ₦100,000');
        $this->get('/services')->assertSee('Websites cost from ₦90,000');
    }

    public function test_a_new_service_and_a_new_post_need_no_extra_words(): void
    {
        Service::create(['title' => 'Logo design', 'text' => 'A new logo.', 'points' => [], 'message' => 'Hello', 'position' => 9]);
        Post::firstWhere('slug', 'tea-and-flames')->replicate()->forceFill(['slug' => null, 'title' => 'New shop', 'business' => null])->save();

        $this->get('/')->assertSee('Logo design')->assertSee('New shop');
        $this->get('/work')->assertSee('New shop');
        $this->get('/work/new-shop')->assertOk();
    }

    public function test_visitors_cannot_see_drafts(): void
    {
        Post::firstWhere('slug', 'spice-route-kitchen')->update(['published' => false]);

        $this->get('/')->assertDontSee('Spice Route Kitchen');
        $this->get('/work')->assertDontSee('/work/spice-route-kitchen');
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

    public function test_the_simple_words_keep_your_own_changes_and_prices(): void
    {
        Post::whereIn('slug', ['tea-and-flames', 'ozovehe-fittings'])->delete();
        $automation = Service::firstWhere('slug', 'automation');
        $automation->update(['title' => 'AI and automation', 'text' => 'My own words.']);
        Service::firstWhere('slug', 'websites')->update(['points' => ['Landing pages', 'Business websites', 'Booking websites', 'Online stores']]);

        $change = require database_path('migrations/2026_12_31_170000_simple_words_and_new_work.php');
        $change->up();
        $change->up(); // a second time changes nothing more

        $automation->refresh();
        $this->assertSame('Automatic replies', $automation->title);
        $this->assertSame('My own words.', $automation->text);
        $this->assertSame('Easy to use on any phone', Service::firstWhere('slug', 'websites')->points[0]);
        $this->assertSame(5, Post::count());
        $this->get('/')->assertSeeInOrder(['Kogi Colour & Culture Fest', 'Tea and Flames', 'Ozovehe Fittings', 'Westlux Originals', 'Spice Route Kitchen']);
    }

    public function test_the_festival_is_added_once_to_a_website_that_is_in_use(): void
    {
        $this->seed();
        Post::where('slug', 'kogi-colour-culture-fest')->delete();
        Post::firstWhere('slug', 'spice-route-kitchen')->update(['summary' => 'My own words.']);

        $change = require database_path('migrations/2027_01_01_210000_add_festival_post.php');
        $change->up();
        $change->up(); // a second time changes nothing more

        $this->assertSame(1, Post::where('slug', 'kogi-colour-culture-fest')->count());
        $this->get('/')->assertSeeInOrder(['Kogi Colour &amp; Culture Fest', 'My own words.'], false);
        $this->get('/work/kogi-colour-culture-fest')->assertSee('No tickets are on sale yet.')->assertSee('https://kccf.ng/');
    }
}
