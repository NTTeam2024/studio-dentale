<?php
use App\Models\Testimonial;

$currentPathSlug = trim(request()->path(), '/');
if (isset($post) && !empty($post->post_url)) {
    $currentPathSlug = $post->post_url;
}

// -------------------------------------------------------------
// Pages that display testimonials/reviews and video testimonials
// -------------------------------------------------------------
$pagesWithAllTestimonials = ['what-patients-say', 'testimonials'];
$pagesWithSliderTestimonials = [
    '',
    'home',
    'ceramic-crowns',
    'childrens-dental-checkups',
    'early-orthodontic-assessment',
    'smile-gallery',
    'zirconia-crowns',
];

$isAllPage = in_array($currentPathSlug, $pagesWithAllTestimonials);
$isSliderPage = in_array($currentPathSlug, $pagesWithSliderTestimonials);

$textReviews = collect();
$videoShorts = collect();

if ($isAllPage || $isSliderPage) {
    if (class_exists(Testimonial::class)) {
        try {
            $allLive = Testimonial::live()->orderBy('priority', 'asc')->orderBy('id', 'desc')->get();
            $liveText = $allLive->where('type', 'text');
            $liveVideo = $allLive->where('type', 'video');

            if ($isAllPage) {
                $textReviews = $liveText;
                $videoShorts = $liveVideo;
            } else {
                $textReviews = $liveText->take(6);
                $videoShorts = $liveVideo->take(5);
            }
        } catch (\Throwable $e) {
            // DB fallback if query fails
        }
    }

    // Default fallback dataset if DB query returns empty (to ensure rich snippets are preserved)
    if ($textReviews->isEmpty()) {
        $defaultReviews = [
            [
                'name' => 'Crystal McWilliams',
                'rating' => 5,
                'body' => "My experience at Studio Dentale was truly outstanding from start to finish. The entire team was incredibly welcoming, professional, and attentive to my needs. They took the time to listen to my concerns, explained every step of the treatment clearly, and ensured I felt comfortable and confident throughout the entire process. Their genuine care, attention to detail, and commitment to providing high-quality dental care made a lasting impression on me. I truly appreciated the kindness and professionalism shown by everyone at the clinic. Thank you, Studio Dentale, for making my visit such a positive experience. I would highly recommend Studio Dentale to anyone looking for exceptional dental care in a comfortable and caring environment.",
            ],
            [
                'name' => 'Diego Rao',
                'rating' => 5,
                'body' => "I recently had two dental implants done, and I'm extremely happy with the entire experience. From start to finish, I felt well cared for and treated with professionalism. The doctors and the entire team were friendly, knowledgeable, and attentive. The clinic is equipped with the latest technology, making the treatment smooth and I'm leaving with a confident new smile and highly recommend this clinic.",
            ],
            [
                'name' => 'Heidi Kaltur',
                'rating' => 5,
                'body' => "I can't say enough good things about Studio Dentale. What began as a dental emergency during my trip became one of the best healthcare experiences I've ever had. After complications from previous dental work, I needed a complex root canal and crown in Kathmandu following evacuation from the Everest Base Camp trail. The team handled everything with exceptional skill and care. Dr. Swechhya was meticulous and reassuring, Dr. Sanjay managed a very difficult root canal with great patience, the hygienists and front desk team were incredibly kind, supportive, and responsive throughout. They made sure everything was perfect before left and even provided full reports and X-rays for my dentist back home. Truly compassionate, world-class care. I'm very grateful to the entire team.",
            ],
            [
                'name' => 'Darren Casey',
                'rating' => 5,
                'body' => "My partner and I received excellent care and service from this highly professional, clean, and attentive dental team truly 5 stars in every aspect. Visiting Nepal from the UK, we arranged retainers in advance with clear guidance, and everything went exactly as scheduled. The clinic was impressively clean and well-equipped. Dr. Swechya was professional, spoke excellent English, and explained every step clearly. An X-ray revealed two fillings that could be replaced (with no pressure to proceed). As we had limited time, the team kindly adjusted their schedule to complete the restorations the same day, which we truly appreciated. The retainers were ready within 24 hours. We're very happy with the service and would highly recommend this clinic to anyone considering dental treatment in Nepal.",
            ],
            [
                'name' => 'Kamal Lamgade',
                'rating' => 5,
                'body' => "An exceptional experience, truly the #1 medical service provider I've visited in Nepal or abroad. The care and attention from every team member were outstanding. I had extractions, crowning, gum treatment, and more, and each procedure was handled with consistent excellence by skilled, caring dentists, nurses, and admin staff. They never rushed and maintained top-quality service throughout. The clinic's advanced, cutting-edge technology also set it apart from many others I've seen. I will definitely return on my next visit to Nepal. Thank you to the entire team for the exceptional care!",
            ],
            [
                'name' => 'Lalita Gurung',
                'rating' => 5,
                'body' => "I recently visited Studio Dentale for tooth cleaning, scaling, and a permanent retainer adjustment, and it was a genuinely great experience. Dr. Swechhya and Dr. Nikita were very patient and informative, explaining each step clearly and making sure I felt comfortable throughout the treatment. The entire team was courteous, organized, and respectful of my time, which made the visit feel effortless from start to finish. I also appreciated the thoughtful follow-up, they called before my appointment to confirm and again afterward to check on my healing and comfort. That level of care and professionalism truly sets Studio Dentale apart. Overall, a very satisfying experience, and I highly recommend them.",
            ],
        ];

        $textReviews = collect(array_map(fn($r) => (object)[
            'patient_name' => $r['name'],
            'rating' => $r['rating'],
            'content' => $r['body'],
        ], $defaultReviews));
    }

    if ($videoShorts->isEmpty()) {
        $defaultVideos = [
            [
                'name' => 'Bunu Limbu - Dental Implant Treatment Experience at Studio Dentale',
                'description' => 'Bunu Limbu shares her experience with her dental implant treatment at Studio Dentale.',
                'ytId' => '62HZ8UJhpD8',
            ],
            [
                'name' => 'Geeta Rai - Veneer Treatment Experience at Studio Dentale',
                'description' => 'Geeta Rai shares her experience with her veneer treatment at Studio Dentale and her journey towards a more confident smile.',
                'ytId' => 'eeDzhWF1zGc',
            ],
            [
                'name' => 'Dipak Basnet - Dental Care Experience at Studio Dentale',
                'description' => 'Dipak Basnet shares his experience at Studio Dentale and his journey with the dental care team.',
                'ytId' => 'PsOn4-5AvM8',
            ],
            [
                'name' => 'Prawjol Pudasaini - Dental Treatment Experience at Studio Dentale',
                'description' => 'Prawjol Pudasaini shares his thoughts on the quality of dental care and treatment he received at Studio Dentale.',
                'ytId' => 'qS5KAOcvvcw',
            ],
            [
                'name' => 'Evan Raj Tamrakar - Tooth Extraction Experience at Studio Dentale',
                'description' => 'Evan Raj Tamrakar shares his experience at Studio Dentale after his tooth extraction treatment.',
                'ytId' => 'kEbDgmSIKZA',
            ],
        ];

        $videoShorts = collect(array_map(fn($v) => (object)[
            'patient_name' => $v['name'],
            'content' => $v['description'],
            'youtube_id' => $v['ytId'],
            'created_at' => null,
            'treatment_name' => 'Dental Care',
        ], $defaultVideos));
    }
}

// -------------------------------------------------------------
// Format Reviews Schema
// -------------------------------------------------------------
$reviewsSchemaJson = null;
if ($textReviews->isNotEmpty()) {
    $formattedReviews = [];
    foreach ($textReviews as $item) {
        $formattedReviews[] = [
            '@type' => 'Review',
            'author' => [
                '@type' => 'Person',
                'name' => $item->patient_name ?? 'Studio Dentale Patient',
            ],
            'reviewRating' => [
                '@type' => 'Rating',
                'ratingValue' => (string)($item->rating ?? 5),
                'bestRating' => '5',
            ],
            'reviewBody' => strip_tags($item->content ?? ''),
        ];
    }

    $reviewsSchemaJson = [
        '@context' => 'https://schema.org',
        '@type' => 'Dentist',
        '@id' => 'https://studiodentale.org/#kathmandu',
        'name' => 'Studio Dentale',
        'url' => 'https://studiodentale.org/',
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '4.9',
            'reviewCount' => '622',
            'bestRating' => '5',
        ],
        'review' => $formattedReviews,
    ];
}

// -------------------------------------------------------------
// Format VideoObject Schema
// -------------------------------------------------------------
$videoSchemaJson = null;
if ($videoShorts->isNotEmpty()) {
    $formattedVideos = [];
    foreach ($videoShorts as $vid) {
        $ytId = $vid->youtube_id ?? (class_exists(Testimonial::class) ? Testimonial::extractYoutubeId($vid->video_url ?? null) : null);
        $title = $vid->patient_name ?? 'Patient Experience at Studio Dentale';
        if (!empty($vid->treatment_name) && !str_contains($title, 'Studio Dentale')) {
            $title .= " - {$vid->treatment_name} Experience at Studio Dentale";
        }
        $desc = strip_tags($vid->content ?? "Patient shares their experience at Studio Dentale.");

        $formattedVideos[] = [
            '@type' => 'VideoObject',
            'name' => $title,
            'description' => $desc,
            'thumbnailUrl' => $ytId ? "https://i.ytimg.com/vi/{$ytId}/hqdefault.jpg" : 'https://studiodentale.org/assets/images/logo.webp',
            'uploadDate' => !empty($vid->created_at) ? (is_object($vid->created_at) ? $vid->created_at->format('Y-m-d') : date('Y-m-d', strtotime($vid->created_at))) : '2026-09-01',
            'contentUrl' => $ytId ? "https://www.youtube.com/shorts/{$ytId}" : site_url($currentPathSlug),
            'embedUrl' => $ytId ? "https://www.youtube.com/embed/{$ytId}" : site_url($currentPathSlug),
            'publisher' => [
                '@id' => 'https://studiodentale.org/#organization',
            ],
        ];
    }

    $videoSchemaJson = [
        '@context' => 'https://schema.org',
        '@graph' => $formattedVideos,
    ];
}
?>

<?php if ($reviewsSchemaJson): ?>
<!-- Dynamic In-Body Reviews Schema (Matches exact reviews displayed on this page: <?= count($reviewsSchemaJson['review']) ?> reviews) -->
<script type="application/ld+json">
<?= json_encode($reviewsSchemaJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>
<?php endif; ?>

<?php if ($videoSchemaJson): ?>
<!-- Dynamic Video Schema (Matches all videos displayed on this page: <?= count($videoSchemaJson['@graph']) ?> videos) -->
<script type="application/ld+json">
<?= json_encode($videoSchemaJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>
<?php endif; ?>
