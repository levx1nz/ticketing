<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama
        \App\Models\User::create([
            'name' => 'Admin Amikom',
            'email' => 'admin@amikom.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Insert Kategori Event
        $category = \App\Models\Category::create([
            'name' => 'Seminar IT',
            'slug' => 'seminar-it',
        ]);

        $category2 = \App\Models\Category::firstOrCreate([
            'name' => 'Entertaiment',
            'slug' => 'entertaiment',
        ]);

        $category3 = \App\Models\Category::firstOrCreate([
            'name' => 'Esport',
            'slug' => 'esport',
        ]);

        $category4 = \App\Models\Category::firstOrCreate([
            'name' => 'Konser',
            'slug' => 'konser',
        ]);

        $category5 = \App\Models\Category::firstOrCreate([
            'name' => 'Game Dev',
            'slug' => 'game-dev',
        ]);

        // 3. Insert Sampel Events
        \App\Models\Event::create([
            'category_id' => $category2->id,
            'title' => 'Jazz Night 2025',
            'description' => 'Nikmati malam yang indah dengan alunan musik jazz
            yang merdu.',
            'date' => '2026-05-10 19:00:00',
            'location' => 'Amikom Baru',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/event-1.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category->id,
            'title' => 'Hackaton - Unleash Your Inner Developer',
            'description' => 'Ayo asah skill coding kamu dan ciptakan solusi
            inovatif untuk tantangan masa depan!',
            'date' => '2026-05-05 10:00:00',
            'location' => 'Inkubator Amikom',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/event-2.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category->id,
            'title' => 'AI & FUTURE TECH SUMMIT 2026',
            'description' => 'Jelajahi tren terkini dalam kecerdasan buatan dan
            teknologi masa depan bersama para ahli di bidangnya.',
            'date' => '2026-05-01 13:00:00',
            'location' => 'Cinema Unit 6',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/event-3.png',
        ]);
        
        \App\Models\Event::create([
            'category_id' => $category3->id,
            'title' => 'Valorant Nusantara Championship 2026',
            'description' => 'Saksikan pertarungan sengit tim-tim Valorant terbaik se-Indonesia memperebutkan gelar juara nasional dan total hadiah ratusan juta rupiah.',
            'date' => '2026-06-15 10:00:00',
            'location' => 'Universitas Amikom, Yogyakarta',
            'price' => 150000,
            'stock' => 5000,
            'poster_path' => 'posters/event-1.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category3->id,
            'title' => 'MLBB M8 World Championship Watch Party',
            'description' => 'Nonton bareng dan dukung tim perwakilan Indonesia di ajang kejuaraan dunia Mobile Legends bersama ribuan fans lainnya.',
            'date' => '2026-12-10 15:00:00',
            'location' => 'Universitas Amikom, Yogyakarta',
            'price' => 35000,
            'stock' => 500,
            'poster_path' => 'event-2.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category4->id,
            'title' => 'Sheila On 7 - Tunggu Aku di Yogyakarta',
            'description' => 'Konser reuni spesial dari band legendaris Indonesia, membawakan lagu-lagu hits nostalgia yang menemani masa muda kamu.',
            'date' => '2026-07-20 19:00:00',
            'location' => 'Universitas Amikom, Yogyakarta',
            'price' => 350000,
            'stock' => 10000,
            'poster_path' => 'event-1.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category4->id,
            'title' => 'Tulus - Intimate Tour 2026',
            'description' => 'Malam syahdu bersama Tulus dengan aransemen musik akustik yang intim dan menyentuh hati. Terbatas untuk 1000 penonton.',
            'date' => '2026-09-05 20:00:00',
            'location' => 'Universitas Amikom, Yogyakarta',
            'price' => 750000,
            'stock' => 1000,
            'poster_path' => 'event-2.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category5->id,
            'title' => 'Indie Game Developer Gathering 2026',
            'description' => 'Wadah bertemunya para developer game indie untuk networking, showcase karya, dan belajar dari pakar industri game internasional.',
            'date' => '2026-08-10 09:00:00',
            'location' => 'Universitas Amikom, Yogyakarta',
            'price' => 75000,
            'stock' => 300,
            'poster_path' => 'event-3.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category5->id,
            'title' => 'Global Game Jam - Jakarta Chapter',
            'description' => 'Tantang dirimu membuat game dalam 48 jam! Acara ini terbuka untuk programmer, artist, dan game designer dari semua level.',
            'date' => '2026-01-25 17:00:00',
            'location' => 'Universitas Amikom, Yogyakarta',
            'price' => 50000,
            'stock' => 150,
            'poster_path' => 'event-3.png',
        ]);

        $this->call([
            PartnerSeeder::class,
        ]);
    }
}