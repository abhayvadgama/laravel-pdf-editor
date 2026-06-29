<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'PDF Editing Guides', 'slug' => 'pdf-editing-guides', 'description' => 'Step-by-step guides for editing PDF files online'],
            ['name' => 'PDF Tools', 'slug' => 'pdf-tools', 'description' => 'Reviews and guides for PDF editing tools'],
            ['name' => 'PDF Tips & Tricks', 'slug' => 'pdf-tips', 'description' => 'Tips and tricks for working with PDF files'],
            ['name' => 'How-To Tutorials', 'slug' => 'how-to', 'description' => 'Detailed how-to tutorials for PDF tasks'],
        ];

        foreach ($categories as $cat) {
            BlogCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
