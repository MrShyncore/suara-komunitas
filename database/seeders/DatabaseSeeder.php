<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin Demo', 'password' => Hash::make('password')]
        );
        $admin->forceFill(['role' => 'admin'])->save();

        $writer = User::firstOrCreate(
            ['email' => 'penulis@example.com'],
            ['name' => 'Penulis Demo', 'password' => Hash::make('password')]
        );

        $categories = collect(['Kegiatan', 'Pengumuman', 'Opini', 'Tutorial', 'Prestasi'])
            ->map(fn ($name) => Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            ));

        $tags = collect(['Penting', 'Terbaru', 'Komunitas', 'Tips', 'Event', 'Info'])
            ->map(fn ($name) => Tag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            ));

        foreach (range(1, 12) as $i) {
            $article = Article::firstOrCreate(
                ['slug' => "artikel-demo-{$i}"],
                [
                    'user_id' => $i % 2 === 0 ? $admin->id : $writer->id,
                    'category_id' => $categories->random()->id,
                    'title' => "Artikel Demo {$i}",
                    'content' => "Ini adalah isi contoh untuk artikel demo nomor {$i}. "
                        . "Artikel ini dibuat otomatis oleh seeder agar aplikasi tidak kosong saat diperiksa.",
                    'status' => $i <= 10 ? 'published' : 'draft',
                    'published_at' => $i <= 10 ? now()->subDays($i) : null,
                ]
            );

            $article->tags()->syncWithoutDetaching($tags->random(2)->pluck('id')->all());
        }
    }
}