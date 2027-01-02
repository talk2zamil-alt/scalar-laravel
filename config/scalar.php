<?php

// The words and details of the website that rarely change.
// Services, prices and work posts are in the database.
return [
    // The address of the live website. "php artisan site:save" uses it in links and for Google.
    'site' => 'https://scalar.ng',

    // Where "php artisan site:save" puts the files for Cloudflare.
    'save_to' => base_path('live/website'),

    // Your real number goes in the .env file as WHATSAPP_NUMBER,
    // because GitHub is public. This one is fake.
    'whatsapp' => env('WHATSAPP_NUMBER', '2340000000000'),
    'email' => 'scalarng@gmail.com',
    'instagram' => 'https://www.instagram.com/scalar_ng/',

    // The menu.
    'nav' => [
        ['href' => '/work', 'label' => 'Our work'],
        ['href' => '/services', 'label' => 'Services and prices'],
        ['href' => '/#how', 'label' => 'How it works'],
        ['href' => '/about', 'label' => 'About'],
    ],

    // The small words under each service on Home, by the end of its address
    // (/services#websites). A new service works without them.
    'service_tags' => [
        'websites' => ['Business website', 'Booking website', 'Online store', 'Your own dashboard'],
        'automation' => ['Answers from your prices', 'Bookings saved', 'Evening list'],
        'google-profile' => ['Opening hours', 'Photos', 'Help with verification'],
        'video' => ['Script and captions', 'Voice-over or music', 'Sizes for Reels'],
        'meta-ads' => ['Ad words and pictures', 'Weekly checks', 'Your own ad account'],
        'google-ads' => ['Search words', 'Ads for each service', 'Weekly checks'],
    ],

    // The colour and small words of each website's card, by the end of its
    // address (/work/tea-and-flames). A new post works without them.
    // Colours: ink, blue, stone, clay.
    'work_cards' => [
        'kogi-colour-culture-fest' => ['colour' => 'sun', 'tag' => 'Event website', 'foot' => 'Lokoja, Kogi State'],
        'tea-and-flames' => ['colour' => 'ink', 'tag' => 'Food ordering', 'foot' => 'Wuse Zone 5, Abuja'],
        'ozovehe-fittings' => ['colour' => 'blue', 'tag' => 'Online store', 'foot' => 'Kaftan, agbada, aso oke'],
        'westlux-originals' => ['colour' => 'stone', 'tag' => 'Online store', 'foot' => 'Graphic tees'],
        'spice-route-kitchen' => ['colour' => 'clay', 'tag' => 'Table booking', 'foot' => 'Scalar’s demo'],
    ],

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
    'steps' => [
        [
            'title' => 'Send us a message',
            'text' => 'Tell us what you sell and what you want customers to do. WhatsApp is enough.',
        ],
        [
            'title' => 'See your price',
            'text' => 'You get the plan and the exact price in writing before you pay anything.',
        ],
        [
            'title' => 'We build it',
            'text' => 'You pay half to start and half when it is ready. We do the technical part.',
        ],
        [
            'title' => 'Try it, then open',
            'text' => 'You test it on your own phone first. When you are happy, we put it online.',
        ],
    ],

    // Home shows the first six. The prices page shows them all.
    // :websites and :video turn into the lowest price of that service.
    'questions' => [
        [
            'question' => 'How much does it cost?',
            'answer' => 'Websites cost :websites and short videos :video. You get your exact price in writing before any work starts.',
        ],
        [
            'question' => 'How long does a website take?',
            'answer' => 'A booking website is ready 2 weeks after you send your words and photos. For anything bigger, the date is in your written plan.',
        ],
        [
            'question' => 'I don\'t know much about computers. Is that a problem?',
            'answer' => 'No. You talk to us on WhatsApp in plain words, and we do the technical part.',
        ],
        [
            'question' => 'Can I change the website myself?',
            'answer' => 'Yes, if you want to. We can give you a private page where you log in to change things like your prices and photos. Your written plan shows what it costs.',
        ],
        [
            'question' => 'Who owns the website?',
            'answer' => 'You do. Your web address is in your name, so it stays with you if we stop working together. If we run ads for you, the ad account is yours too.',
        ],
        [
            'question' => 'Can you promise me a number of sales?',
            'answer' => 'No. Results depend on your offer, your price and how fast you reply to people. We promise the work we agreed, and a clear report on how it did.',
        ],
        [
            'question' => 'What kinds of business do you work with?',
            'answer' => 'Any Nigerian business: shops, salons, schools, clinics, food businesses, events, property and more. If we are not right for the job, we will say so.',
        ],
        [
            'question' => 'Can the automatic replies get something wrong?',
            'answer' => 'Yes. An AI assistant writes them, and any AI can make mistakes. We give it your own details to answer from, such as prices and opening hours, and customers check and send the booking form themselves.',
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
            'year' => '2025',
            'title' => 'Graduated from university',
            'text' => 'Zamil graduated from the Geology department of the Federal University of Technology, Minna.',
        ],
        [
            'year' => '2024',
            'title' => 'Started an event brand',
            'text' => 'Zamil owns Kogi Colour and Culture Fest in Kogi State, which held its second edition in 2025, and ran its Facebook and Instagram ads.',
            'href' => 'https://kccf.ng',
            'link_text' => 'See the festival’s website',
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
