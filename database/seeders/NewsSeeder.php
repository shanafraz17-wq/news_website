<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Models\BreakingNews;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first() ?? User::create([
            'name' => 'Admin',
            'email' => 'admin@sigaram.news',
            'password' => bcrypt('password'),
        ]);

        $categories = [
            ['name' => 'தமிழ்நாடு', 'order' => 1],
            ['name' => 'இந்தியா', 'order' => 2],
            ['name' => 'உலகம்', 'order' => 3],
            ['name' => 'அரசியல்', 'order' => 4],
            ['name' => 'சினிமா', 'order' => 5],
            ['name' => 'விளையாட்டு', 'order' => 6],
            ['name' => 'தொழில்நுட்பம்', 'order' => 7],
        ];

        foreach ($categories as $catData) {
            $category = Category::create([
                'name' => $catData['name'],
                'slug' => Str::slug($catData['name']),
                'order' => $catData['order'],
                'is_active' => true,
            ]);

            // Create 5 articles for each category
            for ($i = 1; $i <= 5; $i++) {
                Article::create([
                    'user_id' => $admin->id,
                    'category_id' => $category->id,
                    'title' => $category->name . ' செய்தி ' . $i . ': இன்றைய முக்கிய நிகழ்வுகள்',
                    'slug' => Str::slug($category->name . ' செய்தி ' . $i),
                    'summary' => 'இது ஒரு மாதிரி செய்தி சுருக்கம். ' . $category->name . ' பகுதியில் நடக்கும் முக்கிய நிகழ்வுகளை இங்கு காணலாம்.',
                    'content' => '<p>இது ஒரு மாதிரி செய்தி கட்டுரை. ' . $category->name . ' பகுதியில் நடக்கும் விரிவான செய்திகளை இங்கு படிக்கலாம். தமிழ் செய்திகள் உடனுக்குடன் உங்களுக்காக.</p><p>லாராவெல் கொண்டு உருவாக்கப்பட்ட இந்த இணையதளம் மிக வேகமாகவும், அழகாகவும் வடிவமைக்கப்பட்டுள்ளது.</p>',
                    'status' => 'published',
                    'is_breaking' => ($i == 1),
                    'is_trending' => ($i == 2),
                    'is_editor_pick' => ($i == 3),
                    'views' => rand(100, 5000),
                    'published_at' => now()->subHours(rand(1, 48)),
                ]);
            }
        }

        // Create some breaking news
        BreakingNews::create([
            'content' => 'தமிழகத்தில் அடுத்த 3 நாட்களுக்கு கனமழை பெய்ய வாய்ப்பு - வானிலை ஆய்வு மையம் தகவல்',
            'is_active' => true,
        ]);
        BreakingNews::create([
            'content' => 'தங்கம் விலை இன்று சவரனுக்கு ரூ.400 குறைந்தது - நகைப்பிரியர்கள் மகிழ்ச்சி',
            'is_active' => true,
        ]);
    }
}
