<?php

// The words and details of the website that rarely change.
// Services, prices and work posts are in the database.
return [
    // The address of the live website. "php artisan site:save" uses it in links and for Google.
    'site' => 'https://scalar.ng',

    // Where "php artisan site:save" puts the files for Netlify.
    'save_to' => base_path('live/website'),

    // Your real number goes in the .env file as WHATSAPP_NUMBER,
    // because GitHub is public. This one is fake.
    'whatsapp' => env('WHATSAPP_NUMBER', '2340000000000'),
    'email' => 'scalarng@gmail.com',
    'instagram' => 'https://www.instagram.com/scalar_ng/',

    // The menu.
    'nav' => [
        ['href' => '/services', 'label' => 'Services'],
        ['href' => '/work', 'label' => 'Work'],
        ['href' => '/services#prices', 'label' => 'Prices'],
        ['href' => '/about', 'label' => 'About'],
    ],

    // Shown under the first screen.
    'platforms' => ['WordPress', 'Laravel', 'Next.js', 'WhatsApp', 'Google Sheets', 'Google Gemini', 'Make', 'Supabase'],

    // What Scalar stands for. Shown on the About page.
    'promises' => [
        [
            'title' => 'The price comes first',
            'text' => 'You get the plan and the price in writing before you pay anything.',
        ],
        [
            'title' => 'What we set up is yours',
            'text' => 'Your web address and your ad account are in your name, and they stay with you.',
        ],
        [
            'title' => 'You test it first',
            'text' => 'You try everything on your own phone and ask for changes before it goes live.',
        ],
        [
            'title' => 'You hear the truth',
            'text' => 'Once it is live, we tell you plainly what is working and what is not.',
        ],
    ],
    'tools' => [
        ['job' => 'Websites', 'names' => 'WordPress, Laravel and Next.js'],
        ['job' => 'Automation', 'names' => 'Google Gemini, Make, Supabase and Google Sheets'],
        ['job' => 'Video', 'names' => 'AI animation'],
        ['job' => 'Ads', 'names' => 'Meta (Facebook and Instagram) and Google'],
    ],
    'steps' => [
        [
            'title' => 'You send a message',
            'text' => 'Tell us what you do, where you are and what takes too much of your time.',
        ],
        [
            'title' => 'We send a plan and a price',
            'text' => 'You see what we will do and what it costs before you pay anything.',
        ],
        [
            'title' => 'We build and test',
            'text' => 'You try it on your own phone and ask for changes before it goes live.',
        ],
        [
            'title' => 'You go live',
            'text' => 'We launch, watch how it does and tell you plainly what is working.',
        ],
    ],

    // :websites and :video turn into the lowest price of that service.
    'questions' => [
        [
            'question' => 'How much does it cost?',
            'answer' => 'Websites cost :websites and AI animations :video. The price list on the Services page shows each one. Automation and ads depend on the job. You get the exact price in writing before any work starts.',
        ],
        [
            'question' => 'How long does a website take?',
            'answer' => 'A booking website is ready 2 weeks after you send your words and photos. For anything bigger, the date is in your written plan.',
        ],
        [
            'question' => 'Can I change the website myself?',
            'answer' => 'Yes, if you want to. WordPress comes with its own dashboard. We can also build a private one with Laravel for your website, where you log in to change things like prices, services and posts. Tell us what you want to change, and your written plan will show what it costs.',
        ],
        [
            'question' => 'What kinds of business do you work with?',
            'answer' => 'Any Nigerian business that wants a better website or less admin: shops, salons, schools, clinics, food businesses, events, property and more. If we are not right for the job, we will say so.',
        ],
        [
            'question' => 'What can you automate?',
            'answer' => 'Work that follows the same steps every time: answering common questions, taking bookings, checking opening hours, emailing you, filling a Google Sheet and sending a daily list. Tell us what you do by hand today and we will say if it can be automated.',
        ],
        [
            'question' => 'Can the AI assistant get something wrong?',
            'answer' => 'Yes, any AI can make mistakes. We give it your own details to answer from, such as prices and opening hours, and customers check and send the booking form themselves.',
        ],
        [
            'question' => 'Do you also run ads?',
            'answer' => 'Yes, on Facebook, Instagram and Google, if you want more people to see your website. You pay the ad budget directly to Meta or Google, and our fee is separate.',
        ],
        [
            'question' => 'Can you promise me a number of sales?',
            'answer' => 'No. Results depend on your offer, your price and how fast you reply to people. We promise the work we agreed, and a clear report on how it did.',
        ],
        [
            'question' => 'Who owns the website and the ad account?',
            'answer' => 'You do. Your web address and your ad account are set up in your name, so they stay with you if we stop working together.',
        ],
    ],

    // The founder's story, newest first. Only write what you can prove.
    'founder_story' => [
        [
            'year' => '2026',
            'title' => 'Founded Scalar',
            'text' => 'One agency for the website and the automation behind it.',
        ],
        [
            'year' => '2024',
            'title' => 'Started an event brand',
            'text' => 'Zamil owns Kogi Colour and Culture Fest in Kogi State, which held its second edition in 2025, and ran its Facebook and Instagram ads.',
            'href' => 'https://www.instagram.com/kogicolor_fest',
            'link_text' => 'See the event on Instagram',
        ],
        [
            'year' => '2023',
            'title' => 'Trained in marketing and WordPress',
            'text' => 'Advanced Diploma in Mastering Elite Digital Marketing for Consultants, and a certificate in Build WordPress Sites That Attract Free Traffic. Both from Alison.',
        ],
        [
            'year' => '2020',
            'title' => 'Started in digital marketing',
            'text' => 'Zamil has worked on personal projects and for other people, whose names stay private.',
        ],
        [
            'year' => '2018',
            'title' => 'Started as a blogger',
            'text' => 'Zamil ran a Nigerian entertainment blog before moving into marketing.',
        ],
    ],
];
