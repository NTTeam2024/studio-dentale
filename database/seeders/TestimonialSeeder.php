<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $textTestimonials = [
            [
                'type' => 'text',
                'patient_name' => 'Crystal McWilliams',
                'patient_location' => 'International Patient',
                'treatment_name' => 'General & Comprehensive Dental Care',
                'rating' => 5,
                'content' => "My experience at Studio Dentale was truly outstanding from start to finish. The entire team was incredibly welcoming, professional, and attentive to my needs. They took the time to listen to my concerns, explained every step of the treatment clearly, and ensured I felt comfortable and confident throughout the entire process. Their genuine care, attention to detail, and commitment to providing high-quality dental care made a lasting impression on me. I truly appreciated the kindness and professionalism shown by everyone at the clinic.\nThank you, Studio Dentale, for making my visit such a positive experience. I would highly recommend Studio Dentale to anyone looking for exceptional dental care in a comfortable and caring environment.",
                'priority' => 1,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Diego Rao',
                'patient_location' => 'Patient',
                'treatment_name' => 'Dental Implants',
                'rating' => 5,
                'content' => "I recently had two dental implants done, and I'm extremely happy with the entire experience. From start to finish, I felt well cared for and treated with professionalism.\nThe doctors and the entire team were friendly, knowledgeable, and attentive. The clinic is equipped with the latest technology, making the treatment smooth and I'm leaving with a confident new smile and highly recommend this clinic.",
                'priority' => 2,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Heidi Kaltur',
                'patient_location' => 'Everest Trekker / Tourist',
                'treatment_name' => 'Complex Root Canal & Crown',
                'rating' => 5,
                'content' => "I can't say enough good things about Studio Dentale. What began as a dental emergency during my trip became one of the best healthcare experiences I've ever had. After complications from previous dental work, I needed a complex root canal and crown in Kathmandu following evacuation from the Everest Base Camp trail. The team handled everything with exceptional skill and care. Dr. Swechhya was meticulous and reassuring, Dr. Sanjay managed a very difficult root canal with great patience, the hygienists and front desk team were incredibly kind, supportive, and responsive throughout. They made sure everything was perfect before left and even provided full reports and X-rays for my dentist back home.\nTruly compassionate, world-class care. I'm very grateful to the entire team.",
                'priority' => 3,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Darren Casey',
                'patient_location' => 'United Kingdom',
                'treatment_name' => 'Retainers & Tooth Fillings',
                'rating' => 5,
                'content' => "My partner and I received excellent care and service from this highly professional, clean, and attentive dental team truly 5 stars in every aspect. Visiting Nepal from the UK, we arranged retainers in advance with clear guidance, and everything went exactly as scheduled. The clinic was impressively clean and well-equipped. Dr. Swechya was professional, spoke excellent English, and explained every step clearly. An X-ray revealed two fillings that could be replaced (with no pressure to proceed). As we had limited time, the team kindly adjusted their schedule to complete the restorations the same day, which we truly appreciated.\nThe retainers were ready within 24 hours. We're very happy with the service and would highly recommend this clinic to anyone considering dental treatment in Nepal.",
                'priority' => 4,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Kamal Lamgade',
                'patient_location' => 'Nepal / Abroad',
                'treatment_name' => 'Extractions, Crowning & Gum Treatment',
                'rating' => 5,
                'content' => "An exceptional experience - truly the #1 medical service provider I've visited in Nepal or abroad. The care and attention from every team member were outstanding. I had extractions, crowning, gum treatment, and more, and each procedure was handled with consistent excellence by skilled, caring dentists, nurses, and admin staff. They never rushed and maintained top-quality service throughout. The clinic's advanced, cutting-edge technology also set it apart from many others I've seen.\nI will definitely return on my next visit to Nepal. Thank you to the entire team for the exceptional care!",
                'priority' => 5,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Lalita Gurung',
                'patient_location' => 'Patient',
                'treatment_name' => 'Cleaning, Scaling & Permanent Retainer Adjustment',
                'rating' => 5,
                'content' => "I recently visited Studio Dentale for tooth cleaning, scaling, and a permanent retainer adjustment, and it was a genuinely great experience. Dr. Swechhya and Dr. Nikita were very patient and informative, explaining each step clearly and making sure I felt comfortable throughout the treatment. The entire team was courteous, organized, and respectful of my time, which made the visit feel effortless from start to finish. I also appreciated the thoughtful follow-up-they called before my appointment to confirm and again afterward to check on my healing and comfort. That level of care and professionalism truly sets Studio Dentale apart.\nOverall, a very satisfying experience, and I highly recommend them.",
                'priority' => 6,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Nima Gyalmu',
                'patient_location' => 'Patient',
                'treatment_name' => 'Dental Implant Treatment',
                'rating' => 5,
                'content' => "I began my implant treatment at Studio Dentale with Dr. Nikita Agarwal and Dr. Aayushma, and it has been an excellent experience. The clinic is well-equipped, exceptionally hygienic, and the entire team-from the front desk to the doctors and nurses is caring, friendly, and professional. Their dedication and attention to detail made my treatment smooth and reassuring. I highly recommend Studio Dentale to anyone seeking the best dental care in Nepal.",
                'priority' => 7,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Monica Rossi',
                'patient_location' => 'Europe',
                'treatment_name' => 'Dental Bridge & Crowns',
                'rating' => 5,
                'content' => "I was looking for a place where I could get a bridge to replace a broken and extracted tooth, and even additional crowns to cover teeth that had been root canal treated in Europe. Somehow I felt Studio Dentale was the right place, and it was really over my intuitions and expectations! I'm so thankful for this wonderful staff! Everything was perfect, the skills and professionalism of the doctors and assistants, the high standard of hygiene, the advanced technology, the convenience of having x-ray laboratories, the punctuality of the appointments, the cheapest price compared to Europe! The kindness, the patience, the care. Even the entertainment, by seeing on the screen the most beautiful villages in Italy, and feeling at home!",
                'priority' => 8,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Bushra Habib',
                'patient_location' => 'Patient',
                'treatment_name' => 'Routine Cleaning & Comprehensive Dental Care',
                'rating' => 5,
                'content' => "Studio Dentale is truly the best dental clinic! From the moment you walk in, you're greeted with a warm and professional atmosphere. The staff is incredibly friendly, knowledgeable, and attentive to your needs. The clinic is equipped with state-of-the-art technology, ensuring top-quality care for every treatment. Dr. Swechchya and Dr. Nikita and the team are highly skilled, patient, and take the time to explain every step of the process, making you feel comfortable and informed. Whether it's a routine cleaning or a more complex procedure, you can trust Studio Dentale to deliver exceptional results. Highly recommend to anyone looking for outstanding dental care.",
                'priority' => 9,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Hannah Rai',
                'patient_location' => 'Flying Abroad',
                'treatment_name' => 'Teeth Fillings & Clear Aligners',
                'rating' => 5,
                'content' => "I've been to some of the best dental clinics in Nepal, but I'm truly delighted to say that Studio Dentale provided me with the most exceptional experience for both my teeth fillings and aligner treatment. Their service felt genuinely premium from start to finish.\nAs I was flying abroad soon, I had only a week to complete around seven fillings and start my aligner treatment. Dr. Rakshya handled all my fillings with great professionalism and efficiency, completing everything smoothly within just a couple of days. Soon after, Dr. Swechhya began my aligner treatment, thoughtfully coordinating each step around my tight schedule. She made sure I was completely comfortable throughout the process, especially during the PR procedure, and handled everything with exceptional care and professionalism.\nOverall, I had a truly wonderful experience at Studio Dentale. Dr. Nikita and her entire team were warm, friendly, and genuinely caring. I'm deeply grateful for their dedication and would highly recommend Studio Dentale to anyone seeking top-quality dental care in Nepal.",
                'priority' => 10,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Ramprasad Bhattarai',
                'patient_location' => 'Patient',
                'treatment_name' => 'Root Canal Treatment & Crown',
                'rating' => 5,
                'content' => "I had a great experience at Studio Dentale. I got my RCT done by Dr. Swechhya, and she is truly the best. She made the entire process smooth and painless with her expertise and friendly approach. I also got my crown done by Dr. Nikita who was very professional and thorough. She did an excellent job and made sure everything was perfect. Highly recommend this clinic for anyone looking for quality dental care. The doctors are skilled, caring, and make you feel completely at ease.\nThank you Studio Dentale.",
                'priority' => 11,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Sachin Karanjit',
                'patient_location' => 'Kathmandu',
                'treatment_name' => 'Dental Check-ups & Family Dentistry',
                'rating' => 5,
                'content' => "It is one of the most comprehensive dental clinics in Kathmandu for all your dental check-ups. The clinic is well-suited for both children and adults. The equipment is modern, the staff is incredibly helpful and courteous, and the medical team and doctors ensure that patients feel comfortable before, during, and after treatment. The clinic is equipped with state-of-the-art technology and, most importantly, upholds strong work ethics.",
                'priority' => 12,
                'status' => 1,
            ],
            [
                'type' => 'text',
                'patient_name' => 'Celina K',
                'patient_location' => 'Patient',
                'treatment_name' => 'Teeth Bonding & Retainers',
                'rating' => 5,
                'content' => "I had a wonderful experience at Studio Dentale. I went in for teeth bonding, and from the first consultation, Dr. Nikita listened to my concerns and recommended bonding over veneers to preserve my natural teeth. Dr. Swechhya did a beautiful, natural-looking job, and Dr. Aaditya fitted my retainers perfectly. The clinic is clean, modern, and calming, and the follow-up care was thoughtful. I truly appreciate their skill, honesty, and personal attention-highly recommended!",
                'priority' => 13,
                'status' => 1,
            ],
        ];

        $videoTestimonials = [
            [
                'type' => 'video',
                'patient_name' => 'Patient Smile Transformation Story #1',
                'treatment_name' => 'Smile Transformation',
                'video_url' => 'https://youtube.com/shorts/62HZ8WZhpD8?si=99X-QM64wsapkNCD',
                'youtube_id' => '62HZ8WZhpD8',
                'rating' => 5,
                'priority' => 1,
                'status' => 1,
            ],
            [
                'type' => 'video',
                'patient_name' => 'Patient Dental Experience Story #2',
                'treatment_name' => 'Cosmetic Dentistry',
                'video_url' => 'https://youtube.com/shorts/eeDzhWF1zGc?si=TzKL3K-sPRAmpJCY',
                'youtube_id' => 'eeDzhWF1zGc',
                'rating' => 5,
                'priority' => 2,
                'status' => 1,
            ],
            [
                'type' => 'video',
                'patient_name' => 'Patient Review & Experience #3',
                'treatment_name' => 'Dental Care',
                'video_url' => 'https://youtube.com/shorts/PsOn4-5AvM8?si=Db7CbkS-u81vymQB',
                'youtube_id' => 'PsOn4-5AvM8',
                'rating' => 5,
                'priority' => 3,
                'status' => 1,
            ],
            [
                'type' => 'video',
                'patient_name' => 'Patient Treatment Story #4',
                'treatment_name' => 'Smile Care',
                'video_url' => 'https://youtube.com/shorts/qS5KAOcvvcw?si=zBqOY6R9kay2SLUW',
                'youtube_id' => 'qS5KAOcvvcw',
                'rating' => 5,
                'priority' => 4,
                'status' => 1,
            ],
            [
                'type' => 'video',
                'patient_name' => 'Patient Journey & Feedback #5',
                'treatment_name' => 'Clear Aligners & Orthodontics',
                'video_url' => 'https://youtube.com/shorts/kEbDgmSIKZA?si=tHy9EhD-z1ZnMtNW',
                'youtube_id' => 'kEbDgmSIKZA',
                'rating' => 5,
                'priority' => 5,
                'status' => 1,
            ],
            [
                'type' => 'video',
                'patient_name' => 'Patient Clinic Experience #6',
                'treatment_name' => 'Teeth Whitening & Hygiene',
                'video_url' => 'https://youtube.com/shorts/i6bNzbF4j60?si=5U62CtZo-1AhyPn5',
                'youtube_id' => 'i6bNzbF4j60',
                'rating' => 5,
                'priority' => 6,
                'status' => 1,
            ],
            [
                'type' => 'video',
                'patient_name' => 'Patient Testimonial #7',
                'treatment_name' => 'Restorative Care',
                'video_url' => 'https://youtube.com/shorts/ifSFiwKh6YM?si=1cm5BartKqvGSbu8',
                'youtube_id' => 'ifSFiwKh6YM',
                'rating' => 5,
                'priority' => 7,
                'status' => 1,
            ],
            [
                'type' => 'video',
                'patient_name' => 'Patient Testimonial #8',
                'treatment_name' => 'Dental Implants & Crowns',
                'video_url' => 'https://youtube.com/shorts/H3YESb9_RI4?si=j29DB5jiLn8S3d8C',
                'youtube_id' => 'H3YESb9_RI4',
                'rating' => 5,
                'priority' => 8,
                'status' => 1,
            ],
            [
                'type' => 'video',
                'patient_name' => 'Patient Smile Story #9',
                'treatment_name' => 'Comprehensive Dental Care',
                'video_url' => 'https://youtube.com/shorts/8s8OfYHbZeo?si=ChrUeavbE62jx9gN',
                'youtube_id' => '8s8OfYHbZeo',
                'rating' => 5,
                'priority' => 9,
                'status' => 1,
            ],
        ];

        foreach (array_merge($textTestimonials, $videoTestimonials) as $item) {
            Testimonial::updateOrCreate(
                ['patient_name' => $item['patient_name'], 'type' => $item['type']],
                $item
            );
        }
    }
}
