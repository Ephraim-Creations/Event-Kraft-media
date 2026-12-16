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
        'title' => 'Editorial & Event Photography',
        'short' => 'Crisp, colour-true still photography engineered for weddings, ruracios, graduations, portraits, and corporate milestones.',
        'desc'  => 'From candid laughter in the bridal suite to full-frame academic portraits and stage keynotes, our photographers capture decisive moments with fast prime optics, studio-grade lighting, and refined colour grading.',
        'image' => 'ekm-41.webp',
        'deliverables' => [
            'High-resolution retouched & colour-graded digital gallery',
            'Fast preview highlights within 24–48 hours',
            'Online cloud sharing & print-ready master files',
            'Optional custom hardcover photobooks & framed mounts',
        ],
    ],
    [
        'num'   => '02',
        'slug'  => 'videography',
        'title' => 'Cinematic 4K Videography',
        'short' => 'Story-driven highlight films, full ceremony documentaries, music videos, and commercial promotional reels.',
        'desc'  => 'We film with cinema cameras, motorized gimbals, and dedicated wireless lapel & ambient audio recorders so vows, speeches, and performances sound as unforgettable as they look.',
        'image' => 'ekm-44.webp',
        'deliverables' => [
            '4K UHD cinematic highlight film (3–6 min) + full event edit',
            'Crisp wireless microphone & board-feed audio capture',
            'Social-ready vertical reels for Instagram, TikTok & WhatsApp',
            'Professional colour grading & licensed soundtrack',
        ],
    ],
    [
        'num'   => '03',
        'slug'  => 'drone',
        'title' => 'Aerial Drone Cinematography',
        'short' => 'Sweeping overhead establishing shots and dynamic aerial tracking that elevate outdoor weddings, concerts, and venues.',
        'desc'  => 'Give your celebration true cinema scale. Our aerial pilots capture breathtaking venue reveals, convoy arrivals, garden ceremonies, and crowd panoramas seamlessly cut into your main film.',
        'image' => 'ekm-42.webp',
        'deliverables' => [
            '4K stabilized aerial video clips & high-res stills',
            'Venue establishing sweeps & grand arrival coverage',
            'Seamless colour-matching with ground cinema cameras',
            'Safe, coordinated flight planning around your schedule',
        ],
    ],
    [
        'num'   => '04',
        'slug'  => 'livestream',
        'title' => 'Multi-Camera Live Streaming',
        'short' => 'Broadcast weddings, church services, graduations, and corporate conferences live in HD to family and guests worldwide.',
        'desc'  => 'Distance should never mean missing life’s biggest milestones. We deploy multi-angle live switching, clean broadcast graphics, and dedicated bonded internet links to stream smoothly to YouTube, Facebook, or Zoom.',
        'image' => 'ekm-50.webp',
        'deliverables' => [
            'Multi-camera HD switching with lower-third titles',
            'Direct mixer audio feed for crystal-clear sound',
            'Private or public YouTube / Facebook / Zoom links',
            'Full downloadable recording archived after broadcast',
        ],
    ],
];

$EKM_EVENT_TYPES = [
    'Weddings & White Weddings',
    'Ruracio & Traditional Dowry',
    'Graduations & Academic Shoots',
    'Birthdays & Private Parties',
    'Studio & Outdoor Portraits',
    'Baby Bump & Baby Showers',
    'Bridal Showers & Engagements',
    'Corporate Events & Conferences',
    'Concerts & Live Performances',
    'Church & Thanksgiving Services',
    'School & College Ceremonies',
    'Music Videos & Brand Adverts',
];

$EKM_PACKAGES = [
    [
        'tier'     => 'Portrait & Studio',
        'badge'    => 'Sessions',
        'tagline'  => 'Personal Branding, Graduation, Fashion & Baby Bump',
        'features' => [
            '1–2 hour guided indoor studio or outdoor location shoot',
            '15–30 professionally retouched high-resolution portraits',
            'Pose direction & lighting setup included',
            'Express 48-hour digital gallery delivery',
        ],
        'featured' => false,
        'ctaText'  => 'Book Portrait Shoot',
        'waMsg'    => 'Hello Event Kraft Media, I would like to book the Portrait & Studio photography package.',
    ],
    [
        'tier'     => 'Full Event Photo + Film',
        'badge'    => 'Most Popular',
        'tagline'  => 'Weddings, Ruracio, Graduations & Milestone Celebrations',
        'features' => [
            'Full-day multi-photographer & 4K videographer crew',
            'Unlimited edited high-resolution gallery + highlights preview',
            'Cinematic 4K highlight film + full edited ceremony video',
            'Optional Aerial Drone & Live Streaming add-on',
        ],
        'featured' => true,
        'ctaText'  => 'Reserve Event Date',
        'waMsg'    => 'Hello Event Kraft Media, I would like a quote for the Full Event Photo + Film package.',
    ],
    [
        'tier'     => 'Corporate, Drone & Live',
        'badge'    => 'Production',
        'tagline'  => 'Conferences, Concerts, Church Broadcasts & Commercials',
        'features' => [
            'Multi-camera HD live streaming to YouTube / Zoom / Facebook',
            'Dedicated event photography + same-day press highlights',
            '4K aerial drone coverage & branded recap reel',
            'Dedicated production lead & on-time delivery guarantee',
        ],
        'featured' => false,
        'ctaText'  => 'Request Production Quote',
        'waMsg'    => 'Hello Event Kraft Media, I would like to inquire about Corporate / Drone / Live Streaming coverage.',
    ],
];

$EKM_FAQS = [
    [
        'q' => 'How far in advance should we book Event Kraft Media?',
        'a' => 'For weddings, ruracios, and major corporate events, we recommend booking 2–8 weeks ahead to lock your date. For studio portraits, graduations, and birthdays, we can often accommodate bookings with 48–72 hours notice depending on availability.',
    ],
    [
        'q' => 'Do you cover events outside Nairobi / across Kenya?',
        'a' => 'Yes! Event Kraft Media travels nationwide across Kenya for weddings, traditional ceremonies (ruracio), graduations, church events, and corporate productions.',
    ],
    [
        'q' => 'How soon will we receive our edited photos and videos?',
        'a' => 'We deliver a curated batch of preview highlights within 24–48 hours so you can share immediately. Full retouched photo galleries are delivered within 5–7 business days, and cinematic 4K films within 10–14 business days.',
    ],
    [
        'q' => 'Can we combine photography, videography, drone, and live streaming?',
        'a' => 'Absolutely. Most of our wedding and graduation clients bundle photography + 4K videography with aerial drone or multi-camera live streaming so the entire crew works under one coordinated direction.',
    ],
    [
        'q' => 'How do I confirm my booking date?',
        'a' => 'Simply reach out via WhatsApp or call us directly on 0742 508 863 with your event date, venue, and coverage needs. Once we confirm availability and finalize your custom package, a booking deposit locks your date on our production calendar.',
    ],
];
