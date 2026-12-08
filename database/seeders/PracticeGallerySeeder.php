<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PracticeGallery;

class PracticeGallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Treatment Room', 'category' => 'treatment-rooms', 'image' => 'assets/images/practice-clinic-1.jpg', 'priority' => 1],
            ['title' => 'Consultation in Progress', 'category' => 'treatment-rooms', 'image' => 'assets/images/practice-clinic-2.jpg', 'priority' => 2],
            ['title' => 'Treatment Room', 'category' => 'treatment-rooms', 'image' => 'assets/images/practice-clinic-4.jpg', 'priority' => 3],
            ['title' => 'Patient Care', 'category' => 'treatment-rooms', 'image' => 'assets/images/practice-clinic-5.jpg', 'priority' => 4],
            ['title' => 'Team Consultation', 'category' => 'treatment-rooms', 'image' => 'assets/images/practice-clinic-6.jpg', 'priority' => 5],
            ['title' => 'Treatment Room Setup', 'category' => 'treatment-rooms', 'image' => 'assets/images/practice-clinic-18.jpg', 'priority' => 6],
            ['title' => 'CBCT 3D Imaging', 'category' => 'imaging', 'image' => 'assets/images/practice-clinic-3.jpg', 'priority' => 7],
            ['title' => 'Digital Imaging', 'category' => 'imaging', 'image' => 'assets/images/practice-clinic-12.jpg', 'priority' => 8],
            ['title' => 'CBCT Scanner', 'category' => 'imaging', 'image' => 'assets/images/practice-clinic-13.jpg', 'priority' => 9],
            ['title' => 'Digital Treatment Planning', 'category' => 'imaging', 'image' => 'assets/images/practice-clinic-14.jpg', 'priority' => 10],
            ['title' => 'X-Ray Imaging Room', 'category' => 'imaging', 'image' => 'assets/images/practice-clinic-19.jpg', 'priority' => 11],
            ['title' => '3D Printing Station', 'category' => 'in-house-lab', 'image' => 'assets/images/practice-clinic-7.jpg', 'priority' => 12],
            ['title' => 'In-House 3D Printing', 'category' => 'in-house-lab', 'image' => 'assets/images/practice-clinic-8.jpg', 'priority' => 13],
            ['title' => 'Digital Scanning', 'category' => 'in-house-lab', 'image' => 'assets/images/practice-clinic-9.jpg', 'priority' => 14],
            ['title' => 'CAD/CAM Milling', 'category' => 'in-house-lab', 'image' => 'assets/images/practice-clinic-10.jpg', 'priority' => 15],
            ['title' => 'Precision Milling', 'category' => 'in-house-lab', 'image' => 'assets/images/practice-clinic-11.jpg', 'priority' => 16],
            ['title' => 'Dental Lab Workstation', 'category' => 'in-house-lab', 'image' => 'assets/images/practice-clinic-15.jpg', 'priority' => 17],
            ['title' => 'In-House Dental Lab', 'category' => 'in-house-lab', 'image' => 'assets/images/practice-clinic-16.jpg', 'priority' => 18],
            ['title' => 'Reception & Lounge', 'category' => 'reception-lounge', 'image' => 'assets/images/practice-clinic-17.jpg', 'priority' => 19],
        ];

        foreach ($items as $item) {
            PracticeGallery::updateOrCreate(
                ['image' => $item['image']],
                $item
            );
        }
    }
}
