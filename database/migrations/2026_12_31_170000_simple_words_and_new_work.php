<?php

use Database\Seeders\NewestWorkSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// The new look uses short, plain words, and shows two more websites.
// This changes only the words that are still the old ones.
// Words you wrote or changed yourself, and all prices, stay as they are.
return new class extends Migration
{
    public function up(): void
    {
        // An empty database gets the new words from the seeders.
        if (! DB::table('posts')->exists()) {
            return;
        }

        $this->change('services', $this->services());
        $this->change('posts', $this->posts());

        (new NewestWorkSeeder)->run();
    }

    public function down(): void
    {
        // The old words are not needed again.
    }

    private function change(string $table, array $all): void
    {
        foreach ($all as $slug => $columns) {
            $row = DB::table($table)->where('slug', $slug)->first();

            foreach ($row ? $columns : [] as $column => [$old, $new]) {
                $now = is_array($old) ? json_decode((string) $row->$column, true) : $row->$column;

                if ($now === $old) {
                    DB::table($table)->where('id', $row->id)->update([
                        $column => is_array($new) ? json_encode($new) : $new,
                    ]);
                }
            }
        }
    }

    // The column, the old words and the new ones.
    private function services(): array
    {
        return [
            'websites' => [
                'text' => [
                    'A fast website that works well on a phone and gives every visitor a clear next step: book, order or send you a message. Built with WordPress or Laravel, with a dashboard if you want to change it yourself.',
                    'Customers see what you sell and order from their phone.',
                ],
                'points' => [
                    ['Landing pages', 'Business websites', 'Booking websites', 'Online stores'],
                    ['Easy to use on any phone', 'A clear button to order, book or message you', 'Your own dashboard, if you want to change things yourself'],
                ],
            ],
            'automation' => [
                'title' => [
                    'AI and automation',
                    'Automatic replies',
                ],
                'text' => [
                    'Your website answers common questions, puts each booking in your email and a Google Sheet, and sends you a daily list. Nobody has to type anything twice.',
                    'Customers get answers while you are busy. Bookings are saved for you.',
                ],
                'points' => [
                    ['An assistant that answers from your details', 'Each booking in your email and Google Sheet', 'A list of tomorrow\'s bookings every evening'],
                    ['An AI assistant that answers from your own prices and opening hours', 'Each booking sent to your email and saved in a list', 'A list of tomorrow\'s bookings every evening'],
                ],
                'message' => [
                    'Hello Scalar, I want to ask about AI and automation for my business.',
                    'Hello Scalar, I want automatic replies for my business.',
                ],
            ],
            'google-profile' => [
                'title' => [
                    'Google Business Profile',
                    'Your business on Google',
                ],
                'text' => [
                    'We set up your business on Google Search and Maps, so people nearby can find you, call you and get directions.',
                    'People nearby find you on Google and Google Maps.',
                ],
            ],
            'video' => [
                'title' => [
                    'AI animation',
                    'Short videos',
                ],
                'text' => [
                    'Short animated videos for your product, offer or event, made with AI tools, so you don\'t need a film crew.',
                    'Animated videos for your WhatsApp Status and Instagram, made with AI tools.',
                ],
                'message' => [
                    'Hello Scalar, I want to ask about an AI animation for my business.',
                    'Hello Scalar, I want a short video for my business.',
                ],
            ],
            'meta-ads' => [
                'title' => [
                    'Meta ads',
                    'Facebook and Instagram ads',
                ],
                'message' => [
                    'Hello Scalar, I want to talk about Meta ads for my business.',
                    'Hello Scalar, I want to talk about Facebook and Instagram ads for my business.',
                ],
            ],
        ];
    }

    private function posts(): array
    {
        return [
            'spice-route-kitchen' => [
                'summary' => [
                    'A booking website with an AI assistant and a dashboard for the owner. The restaurant is not real, so you can send a test booking.',
                    'Our demo restaurant. Ask its assistant a question or send a test booking.',
                ],
                'label' => [
                    'Demo website',
                    'A demo, not a real restaurant',
                ],
            ],
            'westlux-originals' => [
                'summary' => [
                    'An online store we built for a real clothing brand. This preview has sample prices, and you can\'t place a real order in it.',
                    'A clothing brand with its own online store.',
                ],
                'label' => [
                    'Online store, opening soon',
                    'Opening soon, prices are samples',
                ],
            ],
        ];
    }
};
