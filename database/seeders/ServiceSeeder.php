<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

// Puts your first services and prices in the database.
// After that, you change them on the website, not here.
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Never overwrite what you changed in the dashboard.
        if (Service::exists()) {
            return;
        }

        $services = [
            [
                'slug' => 'websites',
                'note' => 'You pay half at the start and half when it is ready. Hosting, your web address and later changes are not in these prices. Their costs are written in your plan before you pay anything.',
                'title' => 'Websites',
                'text' => 'A fast website that works well on a phone and gives every visitor a clear next step: book, order or send you a message. Built with WordPress or Laravel, with a dashboard if you want to change it yourself.',
                'points' => ['Landing pages', 'Business websites', 'Booking websites', 'Online stores'],
                'proof_text' => 'See our demo booking website',
                'proof_link' => '/work/spice-route-kitchen',
                'message' => 'Hello Scalar, I want a website for my business.',
            ],
            [
                'slug' => 'automation',
                'title' => 'AI and automation',
                'text' => 'Your website answers common questions, puts each booking in your email and a Google Sheet, and sends you a daily list. Nobody has to type anything twice.',
                'points' => [
                    'An assistant that answers from your details',
                    'Each booking in your email and Google Sheet',
                    'A list of tomorrow\'s bookings every evening',
                ],
                'proof_text' => 'See the assistant in our demo',
                'proof_link' => '/work/spice-route-kitchen',
                'message' => 'Hello Scalar, I want to ask about AI and automation for my business.',
            ],
            [
                'slug' => 'google-profile',
                'note' => 'This is a one-time setup.',
                'title' => 'Google Business Profile',
                'text' => 'We set up your business on Google Search and Maps, so people nearby can find you, call you and get directions.',
                'points' => [
                    'Opening hours, photos and contacts',
                    'Your services and a short description',
                    'Help with Google\'s verification',
                ],
                'message' => 'Hello Scalar, I want my business set up on Google.',
            ],
            [
                'slug' => 'video',
                'note' => 'Each animation includes one idea, the script, a voice-over or music, captions, sizes for Reels and WhatsApp Status, and one round of changes. Money for ads is separate.',
                'title' => 'AI animation',
                'text' => 'Short animated videos for your product, offer or event, made with AI tools, so you don\'t need a film crew.',
                'points' => [
                    'Script and captions',
                    'Voice-over or music',
                    'Sizes for Reels and WhatsApp Status',
                ],
                'message' => 'Hello Scalar, I want to ask about an AI animation for my business.',
            ],
            [
                'slug' => 'meta-ads',
                'title' => 'Meta ads',
                'text' => 'We plan, make and manage your ads on Facebook and Instagram. People who see them can message you on WhatsApp, book or order.',
                'points' => [
                    'Campaign and audience setup',
                    'Ad words, pictures and videos',
                    'Weekly checks and changes',
                ],
                'extra' => true,
                'message' => 'Hello Scalar, I want to talk about Meta ads for my business.',
            ],
            [
                'slug' => 'google-ads',
                'title' => 'Google ads',
                'text' => 'We put your business in front of people who are searching on Google for what you sell.',
                'points' => [
                    'Search words and campaign setup',
                    'Ads written for each service',
                    'Weekly checks and changes',
                ],
                'extra' => true,
                'message' => 'Hello Scalar, I want to talk about Google ads for my business.',
            ],
        ];

        // The prices of each service, by its slug.
        $prices = [
            'websites' => [
                [
                    'name' => 'Landing page',
                    'amount' => 100000,
                    'is_from' => true,
                    'text' => 'One page for an ad, a launch or an event. It leads people to a single action, such as sending you a message.',
                ],
                [
                    'name' => 'Business website',
                    'amount' => 150000,
                    'is_from' => true,
                    'text' => 'Pages for your services, your work, your prices and how to reach you, with a WhatsApp button always in view.',
                ],
                [
                    'name' => 'Booking website',
                    'amount' => 200000,
                    'is_from' => true,
                    'text' => 'Customers book from their phone. You get an email and a Google Sheet row for each booking, and a list of tomorrow\'s bookings every evening.',
                ],
                [
                    'name' => 'Online store',
                    'amount' => 200000,
                    'is_from' => true,
                    'text' => 'Your products with photos, prices and a clear way to order. Online payment and delivery are planned and priced with you.',
                ],
            ],
            'google-profile' => [
                [
                    'name' => 'Google Business Profile setup',
                    'amount' => 20000,
                    'is_from' => false,
                    'text' => 'Your business on Google Search and Maps, with your opening hours, photos, phone number and website.',
                ],
            ],
            'video' => [
                [
                    'name' => '15-second animation',
                    'amount' => 20000,
                    'is_from' => true,
                    'text' => 'One clear message, such as an offer, a new product or an event date.',
                ],
                [
                    'name' => '30-second animation',
                    'amount' => 40000,
                    'is_from' => true,
                    'text' => 'Time to show a problem, your product and what to do next.',
                ],
                [
                    'name' => '60-second animation',
                    'amount' => 60000,
                    'is_from' => true,
                    'text' => 'A short story that explains your business or how your service works.',
                ],
            ],
        ];

        foreach ($services as $index => $details) {
            $service = Service::create($details + ['position' => $index + 1]);

            foreach ($prices[$service->slug] ?? [] as $order => $price) {
                $service->prices()->create($price + ['position' => $order + 1]);
            }
        }
    }
}
