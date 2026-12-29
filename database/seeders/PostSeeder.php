<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

// Puts the first work post in the database.
class PostSeeder extends Seeder
{
    public function run(): void
    {
        if (Post::exists()) {
            return;
        }

        Post::create([
            'title' => 'Spice Route Kitchen',
            'label' => 'Demo website',
            'date' => '2026-12-28',
            'summary' => 'A booking website with an AI assistant. The restaurant is not real, so you can test everything yourself.',
            'picture' => '/images/spice-route-home.jpg',
            'picture_text' => 'The Spice Route Kitchen home page with its menu and prices',
            'link' => 'https://spice-route-next.vercel.app',
            'link_text' => 'Try the demo',
            'published' => true,
            'business' => 'Restaurant',
            'computer_picture' => '/images/spice-route-computer.webp',
            'phone_picture' => '/images/spice-route-phone.webp',
            'body' => <<<'TEXT'
                We built Spice Route Kitchen to show what a booking website can do. The restaurant does not exist, so feel free to filter the menu, ask the assistant a question and send a test booking.

                ## What a guest can do

                - See the menu and prices, and filter by dinner, brunch or drinks
                - Ask the AI assistant about dishes, prices and opening hours
                - Book a table from a phone

                ![The assistant suggests dishes under ₦8,000 and prepares a booking for four](/images/spice-route-chat.jpg)
                ![The booking form on a phone](/images/spice-route-booking.jpg)

                ## What the owner gets

                - Every booking saved, emailed and added to a Google Sheet
                - A list of tomorrow's guests every evening
                - No bookings for times when the restaurant is closed

                ## How we checked it

                - Google's Lighthouse test for phones gave it 95 out of 100 for speed, and 100 for both accessibility and best practices, on 28 December 2026
                - The booking form and the assistant follow the same opening hours, so a guest gets the same answer from both
                - Automatic tests check the booking rules every time the code changes
                TEXT,
        ]);
    }
}
