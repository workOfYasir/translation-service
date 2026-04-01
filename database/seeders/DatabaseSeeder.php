<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a User for testing Sanctum auth
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // 2. Create target Languages
        $languages = [
            ['code' => 'en', 'name' => 'English'],
            ['code' => 'fr', 'name' => 'French'],
            ['code' => 'es', 'name' => 'Spanish'],
            ['code' => 'de', 'name' => 'German'],
        ];

        foreach ($languages as $lang) {
            Language::create($lang);
        }

        $languageIds = Language::pluck('id')->toArray();

        // 3. Create basic Tags
        $tags = [
            ['name' => 'mobile'],
            ['name' => 'desktop'],
            ['name' => 'web'],
            ['name' => 'frontend'],
            ['name' => 'backend'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
        $tagIds = Tag::pluck('id')->toArray();

        // 4. Seeding 100k records fast using Chunking / DB Insert
        $this->command->info('Seeding 100,000 translations... This may take a moment.');

        // Disable query log to prevent memory leaks during massive inserts
        DB::disableQueryLog();

        $totalRecords = 100000;
        $chunkSize = 2500;

        for ($i = 0; $i < $totalRecords; $i += $chunkSize) {
            $translations = [];
            for ($j = 0; $j < $chunkSize; $j++) {
                $translations[] = [
                    'language_id' => $languageIds[array_rand($languageIds)],
                    'key' => 'key_' . ($i + $j) . '_' . \Illuminate\Support\Str::random(5),
                    'value' => 'Translation value for testing ' . \Illuminate\Support\Str::random(10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('translations')->insert($translations);
            $this->command->info("Inserted " . ($i + $chunkSize) . " records.");
        }

        // 5. Attach random tags to some records to test relationships
        $this->command->info('Attaching tags to some translations...');
        $translationIds = DB::table('translations')->inRandomOrder()->limit(10000)->pluck('id');
        $tagTranslations = [];
        
        foreach ($translationIds as $tId) {
            // Assign 1 or 2 random tags
            $assignedTags = (array) array_rand(array_flip($tagIds), rand(1, 2));
            foreach ($assignedTags as $tagId) {
                $tagTranslations[] = [
                    'translation_id' => $tId,
                    'tag_id' => $tagId,
                ];
            }
        }

        // Avoid unique constraint violations on Many-to-Many by ignoring duplicates
        DB::table('tag_translation')->insertOrIgnore($tagTranslations);

        $this->command->info('Database seeding completed successfully!');
    }
}
