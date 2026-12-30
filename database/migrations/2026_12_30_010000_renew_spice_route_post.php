<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Spice Route Kitchen now has food photos and a dashboard for the owner.
// This changes only the old sentences that are still in your post.
// Sentences you wrote or changed yourself stay as they are.
return new class extends Migration
{
    public function up(): void
    {
        $post = DB::table('posts')->where('slug', 'spice-route-kitchen')->first();

        if (! $post) {
            return;
        }

        foreach ($this->sentences() as [$column, $old, $new]) {
            $post->$column = str_replace($old, $new, (string) $post->$column);
        }

        DB::table('posts')->where('id', $post->id)->update([
            'summary' => $post->summary,
            'picture_text' => $post->picture_text,
            'body' => $post->body,
        ]);
    }

    public function down(): void
    {
        // The old words are not needed again.
    }

    // The column, the old sentence and the new one.
    private function sentences(): array
    {
        return [
            ['summary', 'A booking website with an AI assistant. The restaurant is not real, so you can test everything yourself.', 'A booking website with an AI assistant and a dashboard for the owner. The restaurant is not real, so you can send a test booking.'],
            ['picture_text', 'The Spice Route Kitchen home page with its menu and prices', 'The Spice Route Kitchen home page with a bowl of jollof rice and suya'],
            ['body', '- See the menu and prices, and filter by dinner, brunch or drinks', '- See each dish with its photo and price, and filter by dinner, brunch or drinks'],
            ['body', '- No bookings for times when the restaurant is closed', <<<'TEXT'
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
                TEXT],
            // This speed test was done before the photos and the moving dish were added.
            ['body', '- Google\'s Lighthouse test for phones gave it 95 out of 100 for speed, and 100 for both accessibility and best practices, on 28 December 2026'."\r\n", ''],
            ['body', '- Google\'s Lighthouse test for phones gave it 95 out of 100 for speed, and 100 for both accessibility and best practices, on 28 December 2026'."\n", ''],
            ['body', '- Automatic tests check the booking rules every time the code changes', <<<'TEXT'
                - Automatic tests check the booking rules and the owner's login every time the code changes

                The food photos are samples too. [See who took them](https://spice-route-next.vercel.app/photo-credits).
                TEXT],
        ];
    }
};
