<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SmileTransformation;
use App\Models\Post;

class SmileTransformationSeeder extends Seeder
{
    public function run(): void
    {
        $teethWhitening = Post::where('post_url', 'teeth-whitening')->first();
        $veneers = Post::where('post_url', 'porcelain-veneers')->first();
        $smileMakeover = Post::where('post_url', 'smile-makeover')->first();
        $orthodontics = Post::where('post_url', 'orthodontics')->first();
        $implants = Post::where('post_url', 'dental-implants')->first();
        $restorative = Post::where('post_url', 'general-dentistry')->first();

        $items = [
            ['post_id' => $smileMakeover?->id, 'category_name' => 'Smile Makeover', 'image' => 'assets/images/ba-grid-1.jpg', 'before_image' => 'assets/images/ba-grid-1.jpg', 'after_image' => 'assets/images/ba-grid-1.jpg', 'priority' => 1],
            ['post_id' => $veneers?->id, 'category_name' => 'Veneers', 'image' => 'assets/images/ba-grid-2.jpg', 'before_image' => 'assets/images/ba-grid-2.jpg', 'after_image' => 'assets/images/ba-grid-2.jpg', 'priority' => 2],
            ['post_id' => $teethWhitening?->id, 'category_name' => 'Teeth Whitening', 'image' => 'assets/images/ba-grid-3.jpg', 'before_image' => 'assets/images/ba-grid-3.jpg', 'after_image' => 'assets/images/ba-grid-3.jpg', 'priority' => 3],
            ['post_id' => $orthodontics?->id, 'category_name' => 'Orthodontics', 'image' => 'assets/images/ba-grid-4.jpg', 'before_image' => 'assets/images/ba-grid-4.jpg', 'after_image' => 'assets/images/ba-grid-4.jpg', 'priority' => 4],
            ['post_id' => $implants?->id, 'category_name' => 'Dental Implants', 'image' => 'assets/images/ba-grid-5.jpg', 'before_image' => 'assets/images/ba-grid-5.jpg', 'after_image' => 'assets/images/ba-grid-5.jpg', 'priority' => 5],
            ['post_id' => $restorative?->id, 'category_name' => 'Restorative Dentistry', 'image' => 'assets/images/ba-grid-6.jpg', 'before_image' => 'assets/images/ba-grid-6.jpg', 'after_image' => 'assets/images/ba-grid-6.jpg', 'priority' => 6],
            ['post_id' => $teethWhitening?->id, 'category_name' => 'Teeth Whitening', 'image' => 'assets/images/ba-grid-7.jpg', 'before_image' => 'assets/images/ba-grid-7.jpg', 'after_image' => 'assets/images/ba-grid-7.jpg', 'priority' => 7],
            ['post_id' => $smileMakeover?->id, 'category_name' => 'Smile Makeover', 'image' => 'assets/images/ba-grid-8.jpg', 'before_image' => 'assets/images/ba-grid-8.jpg', 'after_image' => 'assets/images/ba-grid-8.jpg', 'priority' => 8],
        ];

        foreach ($items as $item) {
            SmileTransformation::create(array_merge($item, ['status' => 1]));
        }
    }
}
