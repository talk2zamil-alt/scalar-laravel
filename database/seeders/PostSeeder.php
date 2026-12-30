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
            'summary' => 'A booking website with an AI assistant and a dashboard for the owner. The restaurant is not real, so you can send a test booking.',
            'picture' => '/images/spice-route-home.jpg',
            'picture_text' => 'The Spice Route Kitchen home page with a bowl of jollof rice and suya',
            'link' => 'https://spice-route-next.vercel.app',
            'link_text' => 'Try the demo',
            'published' => true,
            'business' => 'Restaurant',
            'computer_picture' => '/images/spice-route-computer.webp',
            'phone_picture' => '/images/spice-route-phone.webp',
            'body' => <<<'TEXT'
                We built Spice Route Kitchen to show what a booking website can do. The restaurant does not exist, so feel free to filter the menu, ask the assistant a question and send a test booking.

                ## What a guest can do

                - See each dish with its photo and price, and filter by dinner, brunch or drinks
                - Ask the AI assistant about dishes, prices and opening hours
                - Book a table from a phone

                ![The assistant suggests dishes under ₦8,000 and prepares a booking for four](/images/spice-route-chat.jpg)
                ![The booking form on a phone](/images/spice-route-booking.jpg)

                ## What the owner gets

                - Every booking saved, emailed and added to a Google Sheet
                - A list of tomorrow's guests every evening
                - No bookings for times when the restaurant is closed
                - A private dashboard to manage the website

                ## The owner's dashboard

                The owner logs in on a phone or a computer. When the owner saves a change, the website, the booking form and the assistant all follow it.

                - Confirm or cancel bookings, and add the ones that come by phone
                - Change dishes, prices and photos, or mark a dish as sold out today
                - Set opening hours and closed days, or pause online booking
                - Change the words on the page

                ![The owner's first page: guests expected today, requests waiting for an answer and today's tables](/images/spice-route-owner.jpg)

                The bookings in this picture are samples. The dashboard stays private, so visitors can't change the demo.

                ## How we checked it

                - The booking form and the assistant follow the same opening hours, so a guest gets the same answer from both
                - Automatic tests check the booking rules and the owner's login every time the code changes

                The food photos are samples too. [See who took them](https://spice-route-next.vercel.app/photo-credits).
                TEXT,
        ]);
    }
}
