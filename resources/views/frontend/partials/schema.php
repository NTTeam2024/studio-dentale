<?php
use App\Models\Faq;
use App\Models\Post;

$currentPathSlug = trim(request()->path(), '/');
if (isset($post) && !empty($post->post_url)) {
    $currentPathSlug = $post->post_url;
}

$baseUrl = url('/');
$currentUrl = url()->current();

// -------------------------------------------------------------
// 1. GLOBAL / UNIVERSAL SCHEMAS (Always present on all pages)
// -------------------------------------------------------------
$globalGraph = [
    [
        '@type' => 'Organization',
        '@id' => 'https://studiodentale.org/#organization',
        'name' => 'Studio Dentale',
        'url' => 'https://studiodentale.org/',
        'logo' => [
            '@type' => 'ImageObject',
            'url' => 'https://studiodentale.org/assets/images/logo.webp',
        ],
        'description' => 'At Studio Dentale, we offer general to advanced dental treatments in Kathmandu and Lalitpur, Nepal like dental implants, smile makeovers, root canal treatment, orthodontics and comprehensive family dental care.',
        'sameAs' => [],
    ],
    [
        '@type' => 'MedicalBusiness',
        '@id' => 'https://studiodentale.org/#kathmandu',
        'name' => 'Studio Dentale - Kathmandu',
        'image' => 'https://studiodentale.org/assets/images/logo.webp',
        'url' => 'https://studiodentale.org/',
        'telephone' => ['+977-1-4532180', '+977-1-4532181'],
        'email' => 'info@studiodentale.org',
        'priceRange' => 'NPR 800 - NPR 11,00,000',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Bhagwati Marg 810',
            'addressLocality' => 'Kathmandu',
            'postalCode' => '44600',
            'addressCountry' => 'NP',
        ],
        'parentOrganization' => [
            '@id' => 'https://studiodentale.org/#organization',
        ],
    ],
    [
        '@type' => 'MedicalBusiness',
        '@id' => 'https://studiodentale.org/#lalitpur',
        'name' => 'Studio Dentale - Lalitpur',
        'image' => 'https://studiodentale.org/assets/images/logo.webp',
        'url' => 'https://studiodentale.org/',
        'telephone' => '+977-980-1119282',
        'email' => 'info@studiodentale.org',
        'priceRange' => 'NPR 800 - NPR 11,00,000',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => "Ashiyana Complex, 2nd Floor, Opposite the Army Chief's Residence Main Gate",
            'addressLocality' => 'Lalitpur',
            'addressCountry' => 'NP',
        ],
        'parentOrganization' => [
            '@id' => 'https://studiodentale.org/#organization',
        ],
    ],
    [
        '@type' => 'WebSite',
        '@id' => 'https://studiodentale.org/#website',
        'url' => 'https://studiodentale.org/',
        'name' => 'Studio Dentale',
        'publisher' => [
            '@id' => 'https://studiodentale.org/#organization',
        ],
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => 'https://studiodentale.org/blog?search={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ],
];

// -------------------------------------------------------------
// 2. DYNAMIC BREADCRUMB LIST SCHEMA
// -------------------------------------------------------------
if (isset($post) && $post->post_type === 'blogs') {
    $breadcrumbItems = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => site_url('/'),
        ],
        [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => 'Blog',
            'item' => site_url('blog'),
        ],
        [
            '@type' => 'ListItem',
            'position' => 3,
            'name' => $post->post_title,
            'item' => site_url($post->post_url),
        ],
    ];
} else {
    $breadcrumbItems = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => site_url('/'),
        ],
    ];

    if (!empty($currentPathSlug)) {
        $segments = explode('/', $currentPathSlug);
        $accumulated = '';
        $pos = 2;
        foreach ($segments as $seg) {
            $accumulated .= ($accumulated ? '/' : '') . $seg;
            $segTitle = ucwords(str_replace('-', ' ', $seg));
            if (isset($post) && $seg === $post->post_url && !empty($post->post_title)) {
                $segTitle = $post->post_title;
            }
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $segTitle,
                'item' => site_url($accumulated),
            ];
        }
    }
}

$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => $breadcrumbItems,
];

// -------------------------------------------------------------
// 3. PAGE-SPECIFIC PRIMARY ENTITY SCHEMA
// -------------------------------------------------------------
$pageEntitySchema = null;

// A. Doctor Profile Page
if ($currentPathSlug === 'dr-nikita-agarwal' || str_contains($currentPathSlug, 'nikita-agarwal')) {
    $pageEntitySchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        '@id' => 'https://studiodentale.org/dr-nikita-agarwal/#person',
        'name' => 'Dr. Nikita Agarwal',
        'jobTitle' => 'Founder, CEO & Senior Dentist',
        'worksFor' => [
            '@id' => 'https://studiodentale.org/#organization',
        ],
        'medicalSpecialty' => ['Dentistry', 'Periodontics', 'Implantology', 'Cosmetic Dentistry', 'Laser Dentistry'],
        'alumniOf' => [
            '@type' => 'EducationalOrganization',
            'name' => 'B.P. Koirala Institute of Health Sciences',
        ],
        'image' => 'https://studiodentale.org/assets/images/dr-nikita.webp',
        'url' => 'https://studiodentale.org/dr-nikita-agarwal',
        'description' => 'Dr. Nikita Agarwal is the Founder and CEO of Studio Dentale, an accomplished Periodontist and Implantologist dedicated to modern, patient-first dentistry in Nepal.',
    ];
}
// B. Blog Post
elseif (isset($post) && $post->post_type === 'blogs') {
    $metaDesc = trim((string) ($post->details->meta_description ?? $meta_description ?? ''));
    $overviewDesc = trim((string) ($post->overview ?? ''));

    if (!empty($metaDesc)) {
        $blogDescription = strip_tags($metaDesc);
    } elseif (!empty($overviewDesc)) {
        $blogDescription = strip_tags($overviewDesc);
    } else {
        $blogDescription = strip_tags($post->post_heading ?? $post->post_title);
    }

    $featureImg = !empty($post->feature_image) ? asset(ltrim($post->feature_image, '/')) : 'https://studiodentale.org/assets/images/logo.webp';
    $postCanonicalUrl = site_url($post->post_url);

    $pageEntitySchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        '@id' => $postCanonicalUrl . '#blogpost',
        'headline' => $post->post_title,
        'description' => $blogDescription,
        'image' => $featureImg,
        'datePublished' => $post->published_at ? $post->published_at->toIso8601String() : ($post->created_at ? $post->created_at->toIso8601String() : date('c')),
        'dateModified' => $post->updated_at ? $post->updated_at->toIso8601String() : date('c'),
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $postCanonicalUrl,
        ],
        'author' => [
            '@type' => 'Person',
            'name' => 'Dr. Nikita Agarwal',
            'url' => site_url('dr-nikita-agarwal'),
        ],
        'publisher' => [
            '@id' => 'https://studiodentale.org/#organization',
        ],
    ];
}
// C. Category Pages
elseif (in_array($currentPathSlug, ['preventive-treatments', 'cosmetic-dentistry', 'general-dentistry', 'pediatric-dentistry', 'laser-treatments', 'orthodontics'])) {
    $categoryNames = [
        'preventive-treatments' => 'Preventive Dental Treatments in Kathmandu & Lalitpur',
        'cosmetic-dentistry' => 'Cosmetic Dentistry in Kathmandu & Lalitpur',
        'general-dentistry' => 'General Dentistry Services in Kathmandu & Lalitpur',
        'pediatric-dentistry' => 'Pediatric Dentistry & Children Dental Care in Kathmandu & Lalitpur',
        'laser-treatments' => 'Advanced Laser Dental Treatments in Kathmandu & Lalitpur',
        'orthodontics' => 'Orthodontic Treatments, Braces & Aligners in Kathmandu & Lalitpur',
    ];
    $categoryName = $categoryNames[$currentPathSlug] ?? ucwords(str_replace('-', ' ', $currentPathSlug));

    $pageEntitySchema = [
        '@context' => 'https://schema.org',
        '@type' => 'MedicalWebPage',
        '@id' => $currentUrl . '#webpage',
        'name' => $categoryName,
        'url' => $currentUrl,
        'description' => 'Comprehensive ' . strtolower($categoryName) . ' provided by expert dentists at Studio Dentale.',
        'provider' => [
            '@id' => 'https://studiodentale.org/#kathmandu',
        ],
    ];
}

// -------------------------------------------------------------
// 4. DYNAMIC FAQ SCHEMA (Page-Based)
// -------------------------------------------------------------
$rawFaqs = [];

// 4.1 Check DB FAQs first
if (isset($post) && method_exists($post, 'faqs')) {
    $dbFaqs = $post->faqs()->where('status', 1)->orderBy('priority')->get();
    if ($dbFaqs->count() > 0) {
        foreach ($dbFaqs as $df) {
            if (!empty($df->question) && !empty($df->answer)) {
                $rawFaqs[] = [
                    'q' => trim($df->question),
                    'a' => trim(strip_tags($df->answer)),
                ];
            }
        }
    }
}

// 4.2 If no DB FAQs, check template fallback FAQ dictionary
if (empty($rawFaqs)) {
    $fallbackFaqMap = [
        '' => [
            ['q' => 'Do you provide emergency care?', 'a' => 'Yes — call either clinic during opening hours and our team will fit you in as soon as possible for urgent dental pain or trauma.'],
        ],
        'dental-implants' => [
            ['q' => 'Is dental implant treatment painful?', 'a' => "Local anaesthesia keeps the treatment area numb throughout, so you shouldn't feel pain — only pressure or vibration. Soft foods are usually advised for a few days after."],
            ['q' => 'What is the total duration of treatment?', 'a' => 'Treatment is customised for each patient, but typically ranges from 8-10 weeks from implant placement to the final crown, occasionally longer for complex cases.'],
            ['q' => 'How long do dental implants last?', 'a' => 'With the right care and maintenance, a dental implant should last a lifetime, with annual x-ray reviews recommended alongside your regular check-ups.'],
            ['q' => 'What is the right age for dental implant treatment?', 'a' => 'Dental implants are suitable for any age except individuals below 18, as the jaw is still developing.'],
        ],
        'teeth-whitening' => [
            ['q' => 'Why do teeth stain?', 'a' => 'In spite of good hygiene practices, your teeth undergo changes and are going to get darker as you age. Coffee, tea, wine, and similar food items can leave stains on your teeth.'],
            ['q' => 'How Long will your teeth whitening last?', 'a' => 'The effects of teeth whitening can last from 6 months up to 2 years, depending on your dietary habits and oral hygiene routine.'],
            ['q' => 'Is teeth whitening the right choice for me?', 'a' => 'Teeth whitening is ideal for anyone with stained or discoloured teeth who wants a brighter, more confident smile. A consultation will confirm your suitability.'],
            ['q' => 'Can whitening cause enamel damage and make teeth brittle?', 'a' => 'No, professional teeth whitening is completely safe for enamel when done under dental supervision.'],
        ],
        'laser-assisted-teeth-whitening' => [
            ['q' => 'Is laser teeth whitening painful?', 'a' => 'Most patients feel little to no pain. Some may experience temporary mild sensitivity, which usually resolves within 24 to 48 hours.'],
            ['q' => 'How long does the procedure take?', 'a' => 'A typical in-office laser whitening session takes about 45 to 60 minutes, delivering noticeable results in a single visit.'],
            ['q' => 'Is sedation required?', 'a' => 'No, laser whitening is a non-invasive, chairside procedure that does not require sedation or local anaesthesia.'],
            ['q' => 'Are there side effects?', 'a' => 'Mild, transient tooth sensitivity or slight gum irritation may occur, both of which fade quickly after treatment.'],
        ],
        'porcelain-veneers' => [
            ['q' => 'How long does a porcelain veneer last?', 'a' => 'Recent studies show porcelain veneers can last at least 10 years, sometimes even 20, with regular check-ups and proper daily care.'],
            ['q' => 'What type of veneers are available?', 'a' => 'The most common are Composite Veneers (made chairside from tooth-coloured composite) and Porcelain Veneers (made in the lab from a customised impression).'],
            ['q' => 'When are dental veneers needed?', 'a' => 'For discoloured, worn-down, chipped, minor gapped, or irregularly shaped front teeth.'],
            ['q' => 'What are the advantages of veneers?', 'a' => 'Minimum tooth preparation, improved appearance, treating multiple aesthetic issues in less time, healthy gum response, and stain resistance.'],
        ],
        'smile-makeover' => [
            ['q' => 'What is a Smile Makeover?', 'a' => 'A comprehensive cosmetic treatment plan combining multiple procedures (such as veneers, whitening, aligners, and crowns) to enhance the overall aesthetic of your smile.'],
            ['q' => 'How long does a smile makeover take?', 'a' => 'It depends on the procedures chosen. Some makeovers take 1-2 visits (2-3 weeks), while those involving aligners or implants may take several months.'],
            ['q' => 'Am I a candidate for a smile makeover?', 'a' => 'Anyone unhappy with the appearance of their teeth, alignment, or smile proportions can be a candidate following a full dental evaluation.'],
            ['q' => 'How long do results last?', 'a' => 'With good oral hygiene and regular dental checkups, results can last 10 to 15+ years.'],
        ],
        'clear-aligners' => [
            ['q' => 'How do clear aligners work?', 'a' => 'Clear aligners apply gentle, controlled pressure through a series of custom-molded transparent trays that gradually move teeth into optimal alignment.'],
            ['q' => 'How many hours a day should I wear clear aligners?', 'a' => 'You should wear them 20 to 22 hours per day, removing them only for eating, drinking anything other than water, and brushing.'],
            ['q' => 'How long does clear aligner treatment take?', 'a' => 'Most treatments take between 6 to 18 months, depending on the complexity of tooth movement needed.'],
            ['q' => 'Are clear aligners noticeable?', 'a' => 'Clear aligners are virtually invisible when worn, making them a discreet orthodontic choice for adults and teens.'],
        ],
        'metallic-braces' => [
            ['q' => 'What are metallic braces?', 'a' => 'Metallic braces use high-grade stainless steel brackets and archwires to correct tooth misalignment, overcrowding, and bite issues with maximum precision.'],
            ['q' => 'How long will I need to wear metal braces?', 'a' => 'Treatment duration typically ranges from 12 to 24 months, depending on individual dental and skeletal alignment needs.'],
            ['q' => 'Are metal braces uncomfortable?', 'a' => 'You may experience slight soreness for a few days after placement and adjustments, which easily subsides.'],
            ['q' => 'What foods should I avoid with metal braces?', 'a' => 'Sticky, hard, and chewy foods (like hard nuts, sticky candy, and chewing gum) should be avoided to prevent bracket damage.'],
        ],
        'ceramic-braces' => [
            ['q' => 'What is the difference between ceramic and metal braces?', 'a' => 'Ceramic braces use tooth-colored or translucent brackets that blend with your natural teeth, offering a more aesthetic appearance than traditional metal braces.'],
            ['q' => 'Do ceramic braces stain?', 'a' => 'Modern ceramic brackets do not stain, though clear elastic bands around them can discolor with coffee or curry and are replaced at every adjustment.'],
            ['q' => 'Are ceramic braces as effective as metal braces?', 'a' => 'Yes, ceramic braces deliver the same reliable, high-precision results for complex orthodontic cases.'],
            ['q' => 'How long does treatment take?', 'a' => 'Treatment usually lasts between 12 to 24 months, comparable to metal braces.'],
        ],
        'white-fillings' => [
            ['q' => 'Why are white fillings better?', 'a' => 'White fillings bond directly to the tooth, preserve more natural tooth structure, and blend seamlessly with your smile.'],
            ['q' => 'Is it worth replacing my amalgam fillings with white ones?', 'a' => 'Yes, if you want improved aesthetics or if your old silver fillings have micro-leakage or cracks.'],
            ['q' => 'What are white fillings made of?', 'a' => 'They are composed of a biocompatible resin matrix filled with micro-fine glass particles for strength and aesthetics.'],
            ['q' => 'What are the alternatives to fillings?', 'a' => 'For extensive damage, ceramic inlays, onlays, or dental crowns offer superior strength and coverage.'],
        ],
        'tooth-colored-fillings' => [
            ['q' => 'Why are tooth-colored fillings better?', 'a' => 'They match your natural enamel shade, bond securely, and prevent temperature sensitivity.'],
            ['q' => 'How long do tooth-colored fillings last?', 'a' => 'With good oral hygiene, they last 7 to 10+ years.'],
            ['q' => 'Are composite fillings safe?', 'a' => 'Yes, they are 100% mercury-free and fully biocompatible.'],
        ],
        'tooth-decay-treatment' => [
            ['q' => 'Why are white fillings better?', 'a' => 'White fillings bond directly to the tooth, preserve natural tooth structure, and look completely natural.'],
            ['q' => 'Is it worth replacing my amalgam fillings with white ones?', 'a' => 'Yes, replacing aging amalgam fillings improves aesthetics and eliminates margin discoloration.'],
            ['q' => 'What are white fillings made of?', 'a' => 'They are made of tooth-colored resin composite material.'],
            ['q' => 'What are the alternatives to fillings?', 'a' => 'Inlays, onlays, and crowns depending on the extent of tooth decay.'],
        ],
        'extraction' => [
            ['q' => 'Is tooth extraction painful?', 'a' => 'No, local anaesthesia completely numbs the area during the procedure so you feel only pressure, not pain.'],
            ['q' => 'How long is the recovery after an extraction?', 'a' => 'Initial healing takes 3 to 7 days, with full bone and tissue recovery over a few weeks.'],
            ['q' => 'What should I do after a tooth extraction?', 'a' => 'Bite gently on the gauze pad, avoid spitting or using a straw for 24 hours, eat soft foods, and follow post-op care instructions.'],
            ['q' => 'When can I replace an extracted tooth?', 'a' => 'Replacement options like dental implants or bridges can often be planned immediately or after initial healing.'],
        ],
        'dentures' => [
            ['q' => 'How long does it take to get used to dentures?', 'a' => 'Most patients adapt within 2 to 4 weeks as facial muscles and tongue adjust to the new prosthesis.'],
            ['q' => 'How long do dentures last?', 'a' => 'With good care, dentures generally last 5 to 8 years before requiring relining or replacement.'],
            ['q' => 'Are there alternatives to dentures?', 'a' => 'Yes, dental implants and implant-supported fixed bridges offer permanent, non-removable alternatives.'],
            ['q' => 'Will dentures change my appearance?', 'a' => 'Well-crafted dentures restore natural facial contour and give you a youthful, confident smile.'],
        ],
        'root-canal-treatment' => [
            ['q' => 'What exactly is root canal treatment?', 'a' => 'It is a procedure to remove infected or inflamed pulp tissue from inside the tooth, followed by cleaning, disinfecting, and sealing the root canals.'],
            ['q' => 'Is root canal treatment painful?', 'a' => 'Modern root canal therapy is virtually painless thanks to effective local anaesthesia and rotary instruments.'],
            ['q' => 'How long does treatment take?', 'a' => 'Most root canal treatments are completed in 1 to 2 visits of about 45 to 60 minutes each.'],
            ['q' => 'Do I need a crown after a root canal?', 'a' => 'Yes, a dental crown is usually recommended to protect and strengthen the treated tooth against fractures.'],
        ],
        'dental-crowns' => [
            ['q' => 'When is a dental crown necessary?', 'a' => 'A crown is needed to protect a weakened or cracked tooth, restore a broken tooth, support a large filling, or complete a root canal treatment.'],
            ['q' => 'How long do dental crowns last?', 'a' => 'High-quality ceramic and zirconia crowns last 10 to 15+ years with regular oral hygiene and checkups.'],
            ['q' => 'Does getting a crown hurt?', 'a' => 'The tooth is fully numbed during preparation, making the procedure comfortable and pain-free.'],
            ['q' => 'How do I care for my dental crown?', 'a' => 'Brush and floss daily just like natural teeth, and visit your dentist for routine cleanings and check-ups.'],
        ],
        'bridges' => [
            ['q' => 'What is a dental bridge?', 'a' => 'A dental bridge replaces one or more missing teeth by anchoring artificial teeth (pontics) to neighboring natural teeth or dental implants.'],
            ['q' => 'How long does a dental bridge last?', 'a' => 'Dental bridges typically last 7 to 15 years or longer with proper oral hygiene and regular dental check-ups.'],
            ['q' => 'Can I eat normally with a dental bridge?', 'a' => 'Yes, once adjusted you can chew comfortably and speak naturally with your bridge in place.'],
            ['q' => 'Is bridge placement painful?', 'a' => 'Local anaesthesia ensures you remain completely comfortable throughout the tooth preparation and fitting.'],
        ],
        'ceramic-crowns' => [
            ['q' => 'When is a ceramic crown recommended?', 'a' => 'Ceramic crowns are ideal for front teeth and visible smile zones because they replicate the exact translucency and color of natural enamel.'],
            ['q' => 'How durable are all-ceramic crowns?', 'a' => 'Made from advanced lithium disilicate (E-max) or layered porcelain, ceramic crowns offer high fracture resistance and longevity.'],
            ['q' => 'Will the crown margin show a dark line?', 'a' => 'No, all-ceramic crowns contain zero metal, so no dark line will ever appear at your gumline.'],
        ],
        'zirconia-crowns' => [
            ['q' => 'What makes zirconia crowns special?', 'a' => 'Zirconia is virtually indestructible, highly biocompatible, and provides exceptional strength for molars and heavy bite forces.'],
            ['q' => 'How long do zirconia crowns last?', 'a' => 'With proper care, zirconia crowns can easily last 15 to 20+ years.'],
            ['q' => 'Are zirconia crowns safe for gums?', 'a' => 'Yes, zirconia is extremely tissue-friendly and promotes healthy gum attachment around the restoration.'],
        ],
        'childrens-dental-checkups' => [
            ['q' => 'When should my child first visit the dentist?', 'a' => 'By age 1 or when the first tooth appears.'],
            ['q' => 'How often should children have checkups?', 'a' => 'Every 6 months for preventive cleaning and monitoring jaw growth.'],
            ['q' => 'How do you make visits comfortable for kids?', 'a' => 'Our pediatric approach is gentle, friendly, and uses positive reinforcement to build lifelong dental confidence.'],
        ],
        'early-orthodontic-assessment' => [
            ['q' => 'Why is age 7 recommended for an orthodontic check?', 'a' => 'At age 7, the first adult molars and incisors have erupted, allowing early detection of jaw crowding or crossbites.'],
            ['q' => 'Does an early assessment mean immediate braces?', 'a' => 'Not necessarily. Often we simply monitor growth or use gentle interceptive appliances to guide proper jaw development.'],
        ],
        'gum-disease' => [
            ['q' => 'Is gingivitis reversible?', 'a' => 'Yes, gingivitis is fully reversible with professional cleaning and diligent brushing and flossing.'],
            ['q' => 'What are the signs of gingivitis?', 'a' => 'Red, puffy gums that bleed when brushing or flossing.'],
            ['q' => 'What are the signs of periodontitis?', 'a' => 'Persistent bad breath, receding gums, loose teeth, and pocket formation between teeth and gums.'],
            ['q' => 'How can gingivitis be prevented?', 'a' => 'Brush twice daily, floss daily, and schedule regular dental cleanings every 6 months.'],
        ],
        'gum-contouring' => [
            ['q' => 'What is gum contouring?', 'a' => 'A cosmetic procedure using precision lasers to reshape uneven or excess gum tissue for a balanced smile.'],
            ['q' => 'Is laser gum contouring painful?', 'a' => 'Local anaesthetic is used so you feel comfortable, and laser technology ensures minimal bleeding and rapid healing.'],
        ],
        'laser-assisted-gum-treatment' => [
            ['q' => 'Is laser gum surgery painful?', 'a' => 'Laser gum treatment is gentle, virtually painless, and eliminates the need for scalpels or sutures.'],
            ['q' => 'How long does recovery take?', 'a' => 'Most patients recover within 24 to 48 hours and resume normal activities immediately.'],
            ['q' => 'Can lasers correct a gummy smile?', 'a' => 'Yes, laser crown lengthening precisely recontours the gumline to reveal more natural tooth surface.'],
            ['q' => 'What conditions can laser gum surgery treat?', 'a' => 'Periodontal pockets, gum inflammation, gummy smiles, and frenum attachments.'],
        ],
        'laser-assisted-gum-surgeries' => [
            ['q' => 'What are the advantages of laser gum surgery?', 'a' => 'Minimally invasive, pinpoint precision, less swelling, minimal bleeding, and faster tissue regeneration.'],
            ['q' => 'How does dental laser work on gums?', 'a' => 'The laser specifically targets diseased tissue and bacteria while preserving healthy gum and bone.'],
        ],
        'laser-assisted-tmj-treatment' => [
            ['q' => 'What causes TMJ pain?', 'a' => 'Jaw clenching, teeth grinding (bruxism), arthritis, stress, or jaw misalignment.'],
            ['q' => 'What are the symptoms of TMJ problems?', 'a' => 'Jaw clicking, facial muscle pain, headaches, earaches, and difficulty chewing.'],
            ['q' => 'How long does a laser TMJ session take?', 'a' => 'Each laser therapy session takes about 10 to 15 minutes.'],
            ['q' => 'How many sessions will I need?', 'a' => 'Most patients experience significant pain relief within 3 to 6 sessions.'],
        ],
        'malocclusion' => [
            ['q' => 'What is malocclusion?', 'a' => 'Malocclusion refers to misaligned teeth, incorrect bite relationships (such as overbite, underbite, or crossbite), or crowding.'],
            ['q' => 'Can malocclusion cause headaches?', 'a' => 'Yes, improper bite distribution puts excessive strain on jaw joints and facial muscles, causing chronic tension headaches.'],
            ['q' => 'How is malocclusion treated?', 'a' => 'With clear aligners, ceramic or metal braces, or interceptive orthodontic appliances.'],
        ],
        'oral-prophylaxis' => [
            ['q' => 'What is oral prophylaxis?', 'a' => 'A comprehensive medical cleaning including ultrasonic scaling, stain removal, subgingival debridement, and enamel polishing.'],
            ['q' => 'How often should I get oral prophylaxis?', 'a' => 'Every 6 months for standard oral health, or every 3 to 4 months for patients prone to tartar buildup.'],
        ],
        'pediatric-dentistry' => [
            ['q' => 'When should my child visit the dentist?', 'a' => 'By their first birthday or when their first tooth appears.'],
            ['q' => 'Are baby teeth really important?', 'a' => 'Yes, baby teeth are essential for proper chewing, speech, facial development, and guiding adult teeth into position.'],
        ],
        'pediatric-fillings' => [
            ['q' => 'Why treat cavities in baby teeth if they fall out anyway?', 'a' => 'Untreated decay can cause severe pain, infections, and premature tooth loss that leads to severe adult tooth crowding.'],
            ['q' => 'Are pediatric fillings safe?', 'a' => 'Yes, we use safe, mercury-free composite materials that blend naturally with primary teeth.'],
        ],
        'preventive-dental-sealants' => [
            ['q' => 'How do sealants work?', 'a' => 'Sealants flow into the deep pits and fissures of back teeth, creating a smooth barrier that blocks food and bacteria from causing decay.'],
            ['q' => 'How long do dental sealants last?', 'a' => 'Sealants can protect teeth for up to 5 to 10 years and can be easily touched up during regular checkups.'],
        ],
        'preventive-fluoride-treatment' => [
            ['q' => 'How often do I need fluoride treatment?', 'a' => 'Professional fluoride varnish is recommended every 6 months alongside your routine cleaning.'],
            ['q' => 'Can fluoride treatment be done for both adults and children?', 'a' => 'Yes, fluoride strengthens enamel, prevents new decay, and remineralizes early tooth sensitivity in patients of all ages.'],
            ['q' => 'Is fluoride application painful?', 'a' => 'No, fluoride varnish is quickly and painlessly painted directly onto teeth.'],
            ['q' => 'Is fluoride varnish safe?', 'a' => 'Yes, professional fluoride varnish is completely safe and sets instantly on contact with saliva.'],
        ],
        'routine-dental-check-ups' => [
            ['q' => 'What happens during a routine check-up?', 'a' => 'We perform a visual exam, periodontal screening, digital X-rays (if indicated), oral cancer screening, and preventive scaling.'],
            ['q' => 'How often should I have a check-up?', 'a' => 'Every 6 months is recommended for maintaining healthy teeth and gums.'],
        ],
        'teething' => [
            ['q' => 'When does teething start?', 'a' => 'Teething typically starts around 6 to 9 months of age.'],
            ['q' => 'What are the signs of teething?', 'a' => 'Normal signs include irritability, fussiness, sore gums, mild temperature, and increased drooling.'],
            ['q' => 'How can I help my baby during teething?', 'a' => 'Gently rub the sore gums with wet, cold cotton, give a safe teether to chew on, clean gums after every feeding, and discontinue bottle feeding.'],
        ],
        'preventive-treatments' => [
            ['q' => 'How often should I visit the dentist?', 'a' => 'Every 6 months for a routine check-up and cleaning.'],
            ['q' => 'Are dental sealants only for children?', 'a' => 'While most common in children, adults with deep grooved teeth can also benefit from sealants.'],
            ['q' => 'Do white fillings look natural?', 'a' => 'Yes, white composite fillings match the exact shade and translucency of your natural teeth.'],
            ['q' => 'What happens during a routine check-up?', 'a' => 'Comprehensive examination of teeth and gums, digital imaging, and professional ultrasonic cleaning.'],
        ],
        'cosmetic-dentistry' => [
            ['q' => 'What cosmetic dentistry treatments are available?', 'a' => 'Teeth whitening, porcelain and composite veneers, smile design, cosmetic bonding, and clear aligners.'],
            ['q' => 'How do I know which cosmetic treatment is right for me?', 'a' => 'A comprehensive smile consultation with digital photos and 3D scans allows us to create a customized smile design plan for you.'],
            ['q' => 'Are cosmetic dental procedures painful?', 'a' => 'Most cosmetic procedures are minimally invasive and performed with utmost comfort and gentle anaesthesia.'],
            ['q' => 'How long do cosmetic dental results last?', 'a' => 'With good oral hygiene, treatments like veneers and crowns last 10 to 20 years.'],
        ],
        'orthodontics' => [
            ['q' => 'What is the best age to see an orthodontist?', 'a' => 'Age 7 is recommended for an initial assessment, but orthodontic treatments can be done at any age for adults and teens.'],
            ['q' => 'Which is better: clear aligners or braces?', 'a' => 'Both deliver great results; aligners offer discreetness and removability, while braces are ideal for complex bite corrections.'],
            ['q' => 'How long does orthodontic treatment take?', 'a' => 'Average treatment ranges from 12 to 24 months depending on individual misalignment.'],
            ['q' => 'Will I need to wear a retainer after treatment?', 'a' => 'Yes, retainers are essential to keep your teeth in their new positions permanently.'],
        ],
        'gallery' => [
            ['q' => 'What sterilization standards does Studio Dentale follow?', 'a' => 'Every instrument is sterilized following medical-grade protocols between patients, and treatment areas are disinfected after every visit.'],
            ['q' => 'Can I book a clinic tour before my first visit?', 'a' => 'Yes — just mention it when booking your consultation and our team will be happy to show you around.'],
            ['q' => 'What technology is used for diagnosis and treatment?', 'a' => 'We use CBCT 3D imaging, digital smile design, an in-house CAD/CAM lab, and laser-assisted dentistry.'],
        ],
        'practice-gallery' => [
            ['q' => 'What sterilization standards does Studio Dentale follow?', 'a' => 'Every instrument is sterilized following medical-grade protocols between patients, and treatment areas are disinfected after every visit.'],
            ['q' => 'Can I book a clinic tour before my first visit?', 'a' => 'Yes — just mention it when booking your consultation and our team will be happy to show you around.'],
            ['q' => 'What technology is used for diagnosis and treatment?', 'a' => 'We use CBCT 3D imaging, digital smile design, an in-house CAD/CAM lab, and laser-assisted dentistry.'],
        ],
        'smile-gallery' => [
            ['q' => 'Are the before and after photos real Studio Dentale patients?', 'a' => 'Yes, all smile gallery photos feature real patients treated at our Kathmandu and Lalitpur clinics.'],
            ['q' => 'How long do smile transformation results last?', 'a' => 'With regular checkups and proper oral hygiene, smile makeover and veneer results last 10 to 20 years.'],
        ],
        'dr-nikita-agarwal' => [
            ['q' => "What are Dr. Nikita Agarwal's dental specializations?", 'a' => 'Dr. Nikita specializes in Periodontics, Dental Implants, Laser Dentistry, and Cosmetic Smile Transformations.'],
            ['q' => 'Where did Dr. Nikita complete her dental education?', 'a' => 'She earned her BDS and MDS degrees with high honors and advanced clinical training in Periodontics and Implantology.'],
            ['q' => 'How do I book a consultation with Dr. Nikita Agarwal?', 'a' => 'You can book online through our website appointment form or call our Kathmandu and Lalitpur clinics directly.'],
        ],
    ];

    if (isset($fallbackFaqMap[$currentPathSlug])) {
        $rawFaqs = $fallbackFaqMap[$currentPathSlug];
    }
}

$faqPageSchema = null;
if (!empty($rawFaqs)) {
    $mainEntities = [];
    foreach ($rawFaqs as $f) {
        $mainEntities[] = [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $f['a'],
            ],
        ];
    }
    $faqPageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntities,
    ];
}
?>

<!-- 1. Universal / Global Organization & MedicalBusiness Graph -->
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@graph' => $globalGraph,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>

<!-- 2. Dynamic BreadcrumbList Schema -->
<script type="application/ld+json">
<?= json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>

<?php if ($pageEntitySchema): ?>
<!-- 3. Dynamic Page-Specific Entity Schema (Doctor / MedicalProcedure / MedicalWebPage / BlogPosting) -->
<script type="application/ld+json">
<?= json_encode($pageEntitySchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>
<?php endif; ?>

<?php if ($faqPageSchema): ?>
<!-- 4. Dynamic Page-Specific FAQ Schema (All FAQs on this page) -->
<script type="application/ld+json">
<?= json_encode($faqPageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>
<?php endif; ?>

<?php
$customSchemaContent = null;
if (isset($post) && isset($post->details) && !empty($post->details->custom_schema)) {
    $customSchemaContent = trim($post->details->custom_schema);
} elseif (isset($category) && !empty($category->custom_schema)) {
    $customSchemaContent = trim($category->custom_schema);
}
?>

<?php if (!empty($customSchemaContent)): ?>
<!-- 5. Custom Schema / Structured Data (Entered via Admin Module for this Page) -->
<?php if (str_starts_with($customSchemaContent, '<script')): ?>
<?= $customSchemaContent . "\n" ?>
<?php else: ?>
<script type="application/ld+json">
<?= $customSchemaContent . "\n" ?>
</script>
<?php endif; ?>
<?php endif; ?>
