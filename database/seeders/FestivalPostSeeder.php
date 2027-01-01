<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

// Adds the website of Kogi Colour & Culture Fest to the work posts.
// Running it again changes nothing.
class FestivalPostSeeder extends Seeder
{
    public function run(): void
    {
        $slug = 'kogi-colour-culture-fest';

        if (Post::where('slug', $slug)->exists()) {
            return;
        }

        (new Post)->forceFill([
            'slug' => $slug,
            'title' => 'Kogi Colour & Culture Fest',
            'label' => 'Our founder’s own event',
            'date' => '2027-01-01',
            'summary' => 'A colour and culture festival in Lokoja, with its own blog.',
            'picture' => '/images/kccf-home.jpg',
            'picture_text' => 'The first screen of the festival website: Come in white, go home in colours.',
            'link' => 'https://kccf.ng/',
            'link_text' => 'Open the website',
            'published' => true,
            'business' => 'Festival',
            'computer_picture' => '/images/kccf-computer.webp',
            'phone_picture' => '/images/kccf-phone.webp',
            'body' => <<<'TEXT'
                Kogi Colour & Culture Fest is a festival of colour, music and culture in Lokoja, Kogi State. It belongs to Zamil, the founder of Scalar, so this is our own event and not a client's.

                ## What a visitor can do

                - See what the festival is like, with photos from the 2025 edition
                - Tap a white shirt and splash it with colour
                - Read the blog about Kogi's places, cloths and culture
                - Ask for the next date on WhatsApp, with the message already typed out

                ![The festival's blog, with posts about culture, places and the festival](/images/kccf-blog.jpg)

                ## What the organisers get

                - A private page to write blog posts and choose when they go up
                - The next date, venue and prices typed in one place, and changed on every page
                - Pages for tickets and for the Face of KCCF contest, which say "coming soon" until they open

                ## What comes next

                We have also built tickets with a QR code and a scanner for the gate. They work in our tests. No tickets are on sale yet.
                TEXT,
        ])->save();
    }
}
