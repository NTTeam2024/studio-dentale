<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Template;
use App\Models\User;

class PageTemplateSeeder extends Seeder
{
    /**
     * Registers every Studio Dentale frontend template as a row in the
     * `templates` table, referenced by `template_url` (the Blade filename
     * under resources/views/frontend/, without .blade.php) — matching the
     * "Frontend page -> template mapping" table in SPEC.md.
     *
     * This seeder only creates the Template catalog entries so they're
     * selectable from the admin Page Management "Template" dropdown; the
     * actual resources/views/frontend/{template}.blade.php files and the
     * `posts` rows that use them are created separately (frontend Blade work
     * + the WordPress import command), not here.
     *
     * Uses updateOrCreate so it's safe to re-run.
     */
    public function run(): void
    {
        $uploaderId = User::orderBy('id', 'asc')->value('id') ?? 1;

        // template_url (blade filename, no .blade.php) => Template display name
        $templates = [
            'home' => 'Home',
            'about' => 'About Us',
            'team' => 'Our Team',
            'testimonials' => 'What Patients Say',
            'gallery' => 'Practice Gallery',
            'smile-gallery' => 'Smile Gallery',
            'treatment-category' => 'Treatment Category',
            'treatment-detail' => 'Treatment Detail',
            'doctor-profile' => 'Doctor Profile',
            'page' => 'Generic Page',
        ];

        foreach ($templates as $templateUrl => $templateName) {
            Template::updateOrCreate(
                ['template_url' => $templateUrl],
                [
                    'template_name' => $templateName,
                    'upload_by' => $uploaderId,
                    'edit_by' => $uploaderId,
                    'status' => 1,
                ]
            );
        }
    }
}
