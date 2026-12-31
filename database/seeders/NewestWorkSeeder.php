<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

// Adds Tea and Flames and Ozovehe Fittings to the work posts.
// Running it again changes nothing.
class NewestWorkSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->posts() as $post) {
            if (! Post::where('slug', $post['slug'])->exists()) {
                (new Post)->forceFill($post + ['published' => true])->save();
            }
        }
    }

    private function posts(): array
    {
        return [
            [
                'slug' => 'tea-and-flames',
                'title' => 'Tea and Flames',
                'label' => 'Preview, some prices are still to come',
                'date' => '2026-12-31',
                'summary' => 'A restaurant in Wuse, Abuja. Guests order and save a seat.',
                'picture' => '/images/tea-and-flames-home.jpg',
                'picture_text' => 'The first screen of the Tea and Flames website: Eat. Sip. Chill.',
                'link' => 'https://tea-and-flames.netlify.app/',
                'link_text' => 'Open the website',
                'business' => 'Restaurant',
                'computer_picture' => '/images/tea-and-flames-computer.webp',
                'phone_picture' => '/images/tea-and-flames-phone.webp',
                'body' => <<<'TEXT'
                    Tea and Flames is a real restaurant in Wuse Zone 5, Abuja, with outdoor tables, food off the fire and Arabian tea. This is a preview of its website.

                    ## What a guest can do

                    - See the menu with photos
                    - Choose dishes and send the order on WhatsApp, already typed out
                    - Ask for a table on a phone

                    ## What the owner gets

                    - A private page with each booking and the number of guests expected
                    - Dishes, prices and opening hours that can be changed at any time
                    - A switch to mark a dish as sold out

                    ## About this preview

                    Some dish names and prices, and the opening hours, still have to come from the restaurant. The private page is not part of the preview.
                    TEXT,
            ],
            [
                'slug' => 'ozovehe-fittings',
                'title' => 'Ozovehe Fittings',
                'label' => 'Preview, most prices are samples',
                'date' => '2026-12-30',
                'summary' => 'A clothing store for aso oke, kaftan and agbada.',
                'picture' => '/images/ozovehe-home.jpg',
                'picture_text' => 'The first screen of the Ozovehe Fittings store: a blue kaftan on a clothes rail',
                'link' => 'https://ozovehe-fittings.netlify.app/',
                'link_text' => 'Open the store',
                'business' => 'Clothing store',
                'computer_picture' => '/images/ozovehe-computer.webp',
                'phone_picture' => '/images/ozovehe-phone.webp',
                'body' => <<<'TEXT'
                    Ozovehe Fittings is a Nigerian clothing brand that makes aso oke caps, kaftan, agbada and Adigun sets. This is a preview of its online store.

                    ## What a customer can do

                    - Swipe the clothes along a rail, and see each piece from the front and the back
                    - Choose a colour and a size
                    - Send the order on WhatsApp, already typed out

                    ## What the owner gets

                    - A private page with orders, customers and stock
                    - Prices, sizes and delivery fees that can be changed at any time

                    ## About this preview

                    The clothes are 3D drawings, and most prices are samples until the owner adds the real ones. The private page is not part of the preview.
                    TEXT,
            ],
        ];
    }
}
