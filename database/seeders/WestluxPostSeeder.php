<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

// Adds the Westlux store to the work posts. Running it again changes nothing.
class WestluxPostSeeder extends Seeder
{
    public function run(): void
    {
        if (Post::where('slug', 'westlux-originals')->exists()) {
            return;
        }

        Post::create([
            'title' => 'Westlux Originals',
            'label' => 'Online store, opening soon',
            'date' => '2026-12-29',
            'summary' => 'An online store we built for a real clothing brand. This preview has sample prices, and you can\'t place a real order in it.',
            'picture' => '/images/westlux-home.jpg',
            'picture_text' => 'The first screen of the Westlux store: a steel and red W on black satin',
            'link' => '/westlux/',
            'link_text' => 'Open the preview',
            'published' => true,
            'business' => 'Clothing store',
            'computer_picture' => '/images/westlux-computer.webp',
            'phone_picture' => '/images/westlux-phone.webp',
            'body' => <<<'TEXT'
                Westlux Originals sells graphic tees. We built its online store with Laravel. It opens when the owner has a web address and has added the real prices and stock. Until then you can try a small copy of it here.

                ## What a customer can do

                - See each shirt from the front and the back, in each colour
                - Choose a size and fill a bag
                - Order with a delivery address, and send the order to the owner on WhatsApp

                ## What the owner gets

                - A private dashboard with orders, customers, products and delivery fees
                - Stock that goes down with each order, so nobody can order a size that is finished
                - A checklist that keeps the store closed until the prices, delivery fee and bank details are ready

                ## About this preview

                The shirts are real. The names and prices are samples. Nothing you do in the preview is saved or sent.
                TEXT,
        ]);
    }
}
