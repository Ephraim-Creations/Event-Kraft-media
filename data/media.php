<?php
declare(strict_types=1);

/**
 * Event Kraft Media — Curated WebP Media Catalog, Services & Content Data
 * Every gallery image has a full-res WebP in /assets/images/gallery/
 * and an optimized fast-loading thumbnail WebP in /assets/images/thumbs/.
 */

$EKM_CATEGORIES = [
    'all'         => 'All Works',
    'weddings'    => 'Weddings',
    'graduations' => 'Graduations',
    'portraits'   => 'Studio & Portraits',
    'events'      => 'Live Events',
    'lifestyle'   => 'Lifestyle',
];

$EKM_HERO_SLIDES = [
    [
        'id'       => '01',
        'file'     => 'ekm-42.webp',
        'category' => 'Weddings & Cinema',
        'title'    => 'Garden Wedding Editorial',
        'exif'     => '85mm · f/1.8 · 1/1250s · ISO 100',
        'position' => 'center 30%',
    ],
    [
        'id'       => '02',
        'file'     => 'ekm-25.webp',
        'category' => 'Graduations & Milestones',
        'title'    => 'Crimson Regalia Portrait',
        'exif'     => '50mm · f/2.0 · 1/800s · ISO 160',
        'position' => 'center 22%',
    ],
    [
        'id'       => '03',
        'file'     => 'ekm-01.webp',
        'category' => 'Editorial Lifestyle',
        'title'    => 'Cobalt & Crimson Reflections',
        'exif'     => '70-200mm · f/2.8 · 1/1600s · ISO 100',
        'position' => 'center 24%',
    ],
    [
        'id'       => '04',
        'file'     => 'ekm-23.webp',
        'category' => 'Studio Lookbook',
        'title'    => 'Charcoal Studio Monochrome',
        'exif'     => '85mm · f/2.8 · 1/200s · ISO 100',
        'position' => 'center 18%',
    ],
];

/**
 * Curated portfolio items (53 unique, sharp WebP photographs from client Drive).
 * Near-duplicate frames (03, 12, 13) remain converted on disk while keeping the live
 * gallery tightly edited like an agency portfolio.
 */
$EKM_GALLERY = [
    // --- WEDDINGS (10) ---
    ['file' => 'ekm-41.webp', 'cat' => 'weddings', 'title' => 'Bridal Grace & Ivory Bouquet', 'loc' => 'Bridal Portrait', 'w' => 1024, 'h' => 1536, 'featured' => true,  'focal' => 'center 20%'],
    ['file' => 'ekm-33.webp', 'cat' => 'weddings', 'title' => 'Ever After in the Gardens',    'loc' => 'Wedding Ceremony', 'w' => 1024, 'h' => 1535, 'featured' => true,  'focal' => 'center 18%'],
    ['file' => 'ekm-42.webp', 'cat' => 'weddings', 'title' => 'Lawn Vows & Joyful Veil',      'loc' => 'Couple Session',   'w' => 1535, 'h' => 1024, 'featured' => true,  'focal' => 'center 25%'],
    ['file' => 'ekm-34.webp', 'cat' => 'weddings', 'title' => 'Golden Afternoon Embrace',     'loc' => 'Couple Session',   'w' => 1024, 'h' => 1313, 'featured' => false, 'focal' => 'center 20%'],
    ['file' => 'ekm-38.webp', 'cat' => 'weddings', 'title' => 'Bridal Suite Laughter',        'loc' => 'Candid Moment',    'w' => 1535, 'h' => 1024, 'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-35.webp', 'cat' => 'weddings', 'title' => 'Hand in Hand Walk',            'loc' => 'Garden Portrait',  'w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-40.webp', 'cat' => 'weddings', 'title' => 'Maid of Honour Prep Notes',    'loc' => 'Bridal Party',     'w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-36.webp', 'cat' => 'weddings', 'title' => 'Bride, Gold Satin & Flower Girl','loc' => 'Wedding Reception','w' => 1535, 'h' => 1024, 'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-37.webp', 'cat' => 'weddings', 'title' => 'Warm Blessings at Reception',  'loc' => 'Family Toast',     'w' => 1536, 'h' => 1024, 'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-39.webp', 'cat' => 'weddings', 'title' => 'Generations of Joy',           'loc' => 'Wedding Family',   'w' => 1535, 'h' => 1025, 'featured' => false, 'focal' => 'center 22%'],

    // --- GRADUATIONS (14) ---
    ['file' => 'ekm-25.webp', 'cat' => 'graduations', 'title' => 'Crimson Suit & Academic Stole','loc' => 'Graduation Shoot', 'w' => 1024, 'h' => 1535, 'featured' => true,  'focal' => 'center 18%'],
    ['file' => 'ekm-26.webp', 'cat' => 'graduations', 'title' => 'Celebration Cake in the Park', 'loc' => 'Graduation Party', 'w' => 1024, 'h' => 1536, 'featured' => false, 'focal' => 'center 20%'],
    ['file' => 'ekm-30.webp', 'cat' => 'graduations', 'title' => 'Honours in Academic Regalia',  'loc' => 'Campus Portrait',  'w' => 1023, 'h' => 1537, 'featured' => true,  'focal' => 'center 18%'],
    ['file' => 'ekm-31.webp', 'cat' => 'graduations', 'title' => 'Proud Family Milestone',       'loc' => 'Graduation Day',   'w' => 1023, 'h' => 1537, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-29.webp', 'cat' => 'graduations', 'title' => 'Robe Dressing Candid',         'loc' => 'Behind the Moment','w' => 1023, 'h' => 1537, 'featured' => false, 'focal' => 'center 20%'],
    ['file' => 'ekm-60.webp', 'cat' => 'graduations', 'title' => 'Class Honours Portrait',       'loc' => 'Academic Ceremony','w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-52.webp', 'cat' => 'graduations', 'title' => 'Emerald Gown Full Frame',      'loc' => 'Outdoor Session',  'w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 16%'],
    ['file' => 'ekm-55.webp', 'cat' => 'graduations', 'title' => 'Joyful Family Embrace',        'loc' => 'Graduation Reception','w' => 1536,'h' => 1024,'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-58.webp', 'cat' => 'graduations', 'title' => 'Blessing & Gratitude Moment',  'loc' => 'Thanksgiving Service','w' => 1536,'h' => 1024,'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-47.webp', 'cat' => 'graduations', 'title' => 'Degree Certificate Celebration','loc' => 'Homecoming Party', 'w' => 1535, 'h' => 1024, 'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-56.webp', 'cat' => 'graduations', 'title' => 'Family Presentation Portrait', 'loc' => 'Graduation Party', 'w' => 1535, 'h' => 1024, 'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-50.webp', 'cat' => 'graduations', 'title' => 'Sanctuary Thanksgiving Service','loc' => 'Church Coverage',  'w' => 1535, 'h' => 1024, 'featured' => false, 'focal' => 'center 25%'],
    ['file' => 'ekm-61.webp', 'cat' => 'graduations', 'title' => 'Gift Presentation with Friends','loc' => 'Celebration',      'w' => 1536, 'h' => 1024, 'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-62.webp', 'cat' => 'graduations', 'title' => 'Graduation Speech on Stage',   'loc' => 'Live Reception',   'w' => 1535, 'h' => 1024, 'featured' => false, 'focal' => 'center 22%'],

    // --- STUDIO & PORTRAITS (12) ---
    ['file' => 'ekm-23.webp', 'cat' => 'portraits', 'title' => 'Charcoal Studio Lookbook I',    'loc' => 'Studio Editorial', 'w' => 1024, 'h' => 1536, 'featured' => true,  'focal' => 'center 16%'],
    ['file' => 'ekm-24.webp', 'cat' => 'portraits', 'title' => 'Charcoal Studio Lookbook II',   'loc' => 'Studio Editorial', 'w' => 1024, 'h' => 1536, 'featured' => false, 'focal' => 'center 16%'],
    ['file' => 'ekm-32.webp', 'cat' => 'portraits', 'title' => 'Cobalt Stripes & Open Sky',     'loc' => 'Outdoor Fashion',  'w' => 1024, 'h' => 1535, 'featured' => true,  'focal' => 'center 20%'],
    ['file' => 'ekm-17.webp', 'cat' => 'portraits', 'title' => 'Urban Jersey Streetwear',       'loc' => 'Street Editorial', 'w' => 1023, 'h' => 1537, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-18.webp', 'cat' => 'portraits', 'title' => 'Full-Frame Street Style',       'loc' => 'Location Shoot',   'w' => 1024, 'h' => 1536, 'featured' => false, 'focal' => 'center 16%'],
    ['file' => 'ekm-19.webp', 'cat' => 'portraits', 'title' => 'Monochrome Studio Poise',       'loc' => 'Studio Session',   'w' => 1024, 'h' => 1536, 'featured' => false, 'focal' => 'center 16%'],
    ['file' => 'ekm-20.webp', 'cat' => 'portraits', 'title' => 'Sunlit Studio Profile',         'loc' => 'Interior Portrait','w' => 1024, 'h' => 1536, 'featured' => false, 'focal' => 'center 16%'],
    ['file' => 'ekm-21.webp', 'cat' => 'portraits', 'title' => 'Warm Studio Accent Frame',      'loc' => 'Portrait Session', 'w' => 1024, 'h' => 1536, 'featured' => false, 'focal' => 'center 16%'],
    ['file' => 'ekm-22.webp', 'cat' => 'portraits', 'title' => 'High-Key Minimalist Studio',    'loc' => 'Fashion Lookbook', 'w' => 1024, 'h' => 1536, 'featured' => false, 'focal' => 'center 16%'],
    ['file' => 'ekm-27.webp', 'cat' => 'portraits', 'title' => 'Emerald Lawn Natural Light',    'loc' => 'Outdoor Portrait', 'w' => 1023, 'h' => 1537, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-28.webp', 'cat' => 'portraits', 'title' => 'Garden Walk Editorial',         'loc' => 'Lifestyle Portrait','w' => 1023,'h' => 1537, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-54.webp', 'cat' => 'portraits', 'title' => 'Natural Candid Smile',          'loc' => 'Outdoor Candid',   'w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 22%'],

    // --- LIVE EVENTS (7) ---
    ['file' => 'ekm-44.webp', 'cat' => 'events', 'title' => 'Master of Ceremonies on Mic',      'loc' => 'Stage Coverage',   'w' => 1024, 'h' => 1535, 'featured' => true,  'focal' => 'center 16%'],
    ['file' => 'ekm-43.webp', 'cat' => 'events', 'title' => 'Event Host Stage Presence',        'loc' => 'Live Event',       'w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-45.webp', 'cat' => 'events', 'title' => 'Celebration Host Portrait',        'loc' => 'Event Coverage',   'w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-63.webp', 'cat' => 'events', 'title' => 'Keynote Address & Toast',          'loc' => 'Ceremony Stage',   'w' => 1024, 'h' => 1536, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-57.webp', 'cat' => 'events', 'title' => 'Elder Speech & Blessings',         'loc' => 'Family Ceremony',  'w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-46.webp', 'cat' => 'events', 'title' => 'Open-Air Event Atmosphere',        'loc' => 'Outdoor Gathering','w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-49.webp', 'cat' => 'events', 'title' => 'Guest Table Candid',               'loc' => 'Reception',        'w' => 1024, 'h' => 1535, 'featured' => false, 'focal' => 'center 20%'],

    // --- LIFESTYLE & POOLSIDE (12) ---
    ['file' => 'ekm-01.webp', 'cat' => 'lifestyle', 'title' => 'Crimson & Cobalt Poolside',     'loc' => 'Resort Editorial', 'w' => 1280, 'h' => 1706, 'featured' => true,  'focal' => 'center 22%'],
    ['file' => 'ekm-08.webp', 'cat' => 'lifestyle', 'title' => 'High-Shutter Splash Action',    'loc' => 'Motion Capture',   'w' => 1800, 'h' => 1364, 'featured' => true,  'focal' => 'center 35%'],
    ['file' => 'ekm-02.webp', 'cat' => 'lifestyle', 'title' => 'Sunlit Pool Deck Editorial',    'loc' => 'Lifestyle Shoot',  'w' => 1351, 'h' => 1800, 'featured' => false, 'focal' => 'center 20%'],
    ['file' => 'ekm-04.webp', 'cat' => 'lifestyle', 'title' => 'Deep Blue Water Portrait',      'loc' => 'Resort Session',   'w' => 1351, 'h' => 1800, 'featured' => false, 'focal' => 'center 22%'],
    ['file' => 'ekm-05.webp', 'cat' => 'lifestyle', 'title' => 'Wide Cobalt Horizon',           'loc' => 'Poolside Lifestyle','w' => 1800,'h' => 1200, 'featured' => false, 'focal' => 'center 35%'],
    ['file' => 'ekm-06.webp', 'cat' => 'lifestyle', 'title' => 'Afternoon Glow in Blue',        'loc' => 'Resort Session',   'w' => 1280, 'h' => 1706, 'featured' => false, 'focal' => 'center 20%'],
    ['file' => 'ekm-07.webp', 'cat' => 'lifestyle', 'title' => 'Playful Summer Frame',          'loc' => 'Lifestyle Shoot',  'w' => 1280, 'h' => 1706, 'featured' => false, 'focal' => 'center 25%'],
    ['file' => 'ekm-10.webp', 'cat' => 'lifestyle', 'title' => 'Magenta Evening Editorial',     'loc' => 'Resort Fashion',   'w' => 1280, 'h' => 1706, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-11.webp', 'cat' => 'lifestyle', 'title' => 'Full-Length Resort Glam',       'loc' => 'Fashion Lifestyle','w' => 1351, 'h' => 1800, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-14.webp', 'cat' => 'lifestyle', 'title' => 'Vibrant Poolside Colour',       'loc' => 'Leisure Session',  'w' => 1500, 'h' => 1706, 'featured' => false, 'focal' => 'center 25%'],
    ['file' => 'ekm-15.webp', 'cat' => 'lifestyle', 'title' => 'Golden Sun Reflections',        'loc' => 'Resort Portrait',  'w' => 1351, 'h' => 1800, 'featured' => false, 'focal' => 'center 18%'],
    ['file' => 'ekm-16.webp', 'cat' => 'lifestyle', 'title' => 'Warm Smile by the Water',       'loc' => 'Close-up Portrait','w' => 1589, 'h' => 1800, 'featured' => false, 'focal' => 'center 22%'],
];

$EKM_SERVICES = [
    [
        'num'   => '01',
        'slug'  => 'photography',
        'title' => 'Event & Portrait Photography',
        'short' => 'Clear, bright photos for weddings, ruracios, graduations, birthdays, studio shoots, and family events.',
        'desc'  => 'We take sharp, well-lit photos that look natural and clean. Whether it is your wedding day, graduation, birthday, or a solo studio shoot, we guide your poses so you feel relaxed and look your best.',
        'image' => 'ekm-41.webp',
        'deliverables' => [
            'High-quality edited photos ready for phone and printing',
            'First preview photos shared within 24–48 hours',
            'Easy online download link to share with family and friends',
            'Optional printed photobooks and framed wall mounts',
        ],
    ],
    [
        'num'   => '02',
        'slug'  => 'videography',
        'title' => '4K Event Videography',
        'short' => 'Smooth 4K videos with clear sound for weddings, parties, church events, music videos, and business adverts.',
        'desc'  => 'We record steady 4K video and use clean wireless microphones so every speech, vow, song, and cheer sounds clear. You get a short highlight clip for social media plus your full event video.',
        'image' => 'ekm-44.webp',
        'deliverables' => [
            'Short 4K highlight video (3–6 minutes) + full event video',
            'Clear voice recording for speeches, vows, and MCs',
            'Short clips ready for TikTok, Instagram, and WhatsApp status',
            'Clean colour editing and well-matched background music',
        ],
    ],
    [
        'num'   => '03',
        'slug'  => 'drone',
        'title' => 'Aerial Drone Shots',
        'short' => 'Top-view drone photos and videos that show your whole venue, cars, decorations, and guests.',
        'desc'  => 'Add wide sky views to your wedding, ruracio, concert, or outdoor party. Our drone captures your venue, guest arrivals, and group scenes from above and blends smoothly into your main video.',
        'image' => 'ekm-42.webp',
        'deliverables' => [
            'Clear 4K aerial video clips and high-resolution sky photos',
            'Full venue views and grand entrance coverage',
            'Smooth editing mixed into your main event video',
            'Safe, well-planned flights around your event schedule',
        ],
    ],
    [
        'num'   => '04',
        'slug'  => 'livestream',
        'title' => 'Event Live Streaming',
        'short' => 'Stream your wedding, church service, graduation, or meeting live on YouTube, Facebook, or Zoom.',
        'desc'  => 'Let family and friends abroad or far away watch your event live in clear HD. We use multiple cameras, clear sound directly from the sound system, and reliable internet so the stream stays smooth.',
        'image' => 'ekm-50.webp',
        'deliverables' => [
            'Clear HD live video with multiple camera angles',
            'Direct sound feed so viewers hear every word clearly',
            'Public or private YouTube, Facebook, or Zoom stream link',
            'Full saved video copy you can watch again later',
        ],
    ],
];

$EKM_EVENT_TYPES = [
    'Weddings & Receptions',
    'Ruracio & Dowry Ceremonies',
    'Graduations & Thanksgiving',
    'Birthdays & Private Parties',
    'Studio & Outdoor Portraits',
    'Baby Bump & Baby Showers',
    'Bridal Showers & Engagements',
    'Corporate Events & Meetings',
    'Concerts & Live Shows',
    'Church Services & Crusades',
    'School & College Events',
    'Music Videos & Business Adverts',
];

$EKM_PACKAGES = [
    [
        'tier'     => 'Portrait & Studio Shoot',
        'badge'    => 'Sessions',
        'tagline'  => 'Great for graduations, birthdays, fashion, baby bump, and personal photos',
        'features' => [
            '1–2 hour guided indoor studio or outdoor shoot',
            '15–30 cleanly edited high-resolution photos',
            'Friendly pose guidance and pro lighting included',
            'Fast 48-hour digital delivery',
        ],
        'featured' => false,
        'ctaText'  => 'Book Portrait Shoot',
        'waMsg'    => 'Hello Event Kraft Media, I would like to book the Portrait & Studio Shoot package.',
    ],
    [
        'tier'     => 'Full Event Photo + Video',
        'badge'    => 'Most Popular',
        'tagline'  => 'Best for weddings, ruracios, graduations, and big family celebrations',
        'features' => [
            'Full-day photography and 4K videography team',
            'Full edited photo gallery + 48-hour preview photos',
            'Short 4K highlight clip + full edited event video',
            'Optional Drone and Live Streaming add-on',
        ],
        'featured' => true,
        'ctaText'  => 'Book Your Event Date',
        'waMsg'    => 'Hello Event Kraft Media, I would like a quote for the Full Event Photo + Video package.',
    ],
    [
        'tier'     => 'Corporate, Drone & Live',
        'badge'    => 'Events & Media',
        'tagline'  => 'Ideal for conferences, church events, concerts, and business adverts',
        'features' => [
            'Multi-camera HD live streaming on YouTube, Zoom, or Facebook',
            'Event photography with fast same-day highlight photos',
            '4K aerial drone coverage and short recap video',
            'Reliable team with on-time delivery',
        ],
        'featured' => false,
        'ctaText'  => 'Ask for a Quote',
        'waMsg'    => 'Hello Event Kraft Media, I would like a quote for Corporate, Drone, or Live Streaming coverage.',
    ],
];

$EKM_FAQS = [
    [
        'q' => 'Where is Event Kraft Media located?',
        'a' => 'We are based in Sultan Hamud, Makueni County, Kenya. We also travel to cover events across Makueni, Machakos, Wote, Emali, Kajiado, Nairobi, and all parts of Kenya.',
    ],
    [
        'q' => 'How early should I book my event?',
        'a' => 'For weddings, ruracios, and big events, book 2 to 8 weeks early so we can reserve your date. For portrait shoots, graduations, or birthdays, 2 to 3 days notice is often enough if the date is open.',
    ],
    [
        'q' => 'How long does it take to get my edited photos and videos?',
        'a' => 'We send your first preview photos within 24 to 48 hours so you can post and share right away. Full edited photo galleries take 5 to 7 working days, and full 4K videos take 10 to 14 working days.',
    ],
    [
        'q' => 'Can I book photography, video, drone, and live streaming together?',
        'a' => 'Yes. You can book photography alone, video alone, or combine photos, 4K video, drone shots, and live streaming in one simple package.',
    ],
    [
        'q' => 'How do I book Event Kraft Media?',
        'a' => 'Call or WhatsApp us on 0742 508 863 with your event date, location, and what you need covered. Once we agree on your package, a booking deposit locks your date on our calendar.',
    ],
];
