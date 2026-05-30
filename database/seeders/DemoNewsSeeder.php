<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoNewsSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $categories = ['Teknologi', 'Pendidikan', 'Olahraga', 'Ekonomi', 'Hiburan'];
        foreach ($categories as $name) {
            Category::firstOrCreate([
                'slug' => Str::slug($name)
            ], [
                'name' => $name
            ]);
        }

        $tags = ['Laravel', 'AI', 'Mahasiswa', 'Digital', 'Nasional', 'Startup', 'Kampus'];
        foreach ($tags as $name) {
            Tag::firstOrCreate([
                'slug' => Str::slug($name)
            ], [
                'name' => $name
            ]);
        }

        $news = [
            ['Teknologi', 'Perkembangan Laravel 12 dalam Dunia Web Development'],
            ['Pendidikan', 'Mahasiswa Informatika Semakin Aktif Mengembangkan Project Digital'],
            ['Ekonomi', 'Peluang Bisnis Digital untuk Generasi Muda Indonesia'],
            ['Olahraga', 'Tim Kampus Raih Prestasi dalam Turnamen Futsal Antar Fakultas'],
            ['Hiburan', 'Festival Musik Lokal Menarik Perhatian Anak Muda'],
        ];

        foreach ($news as [$categoryName, $title]) {
            $category = Category::where('name', $categoryName)->first();

            $article = Article::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $title,
                'slug' => Str::slug($title) . '-' . time() . rand(10, 99),
                'content' => 'Berita ini dibuat sebagai data contoh untuk menguji fitur CRUD artikel, kategori, tag, upload gambar, dan relasi penulis pada aplikasi Web Berita Laravel. Isi berita ini dapat dikembangkan lagi sesuai kebutuhan tugas praktikum.',
                'image' => null,
            ]);

            $article->tags()->sync(Tag::inRandomOrder()->limit(3)->pluck('id')->toArray());
        }
    }
}
