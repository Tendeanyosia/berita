<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Super Admin
        User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@dispar.go.id',
            'password' => Hash::make('password'),
            'role'     => 'super_admin',
        ]);

        // Editor
        User::create([
            'name'     => 'Editor',
            'email'    => 'editor@dispar.go.id',
            'password' => Hash::make('password'),
            'role'     => 'editor',
        ]);

        // Kategori
        $categories = [
            ['name' => 'Event Pariwisata', 'color' => '#3B82F6'],
            ['name' => 'Wisata Alam',      'color' => '#10B981'],
            ['name' => 'Budaya',           'color' => '#F59E0B'],
            ['name' => 'Kuliner',          'color' => '#EF4444'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name'  => $cat['name'],
                'slug'  => Str::slug($cat['name']),
                'color' => $cat['color'],
            ]);
        }

        // Contoh berita
        Post::create([
            'user_id'      => 1,
            'category_id'  => 2,
            'title'        => 'Gunung Mahawu, Destinasi Wisata Alam Memukau di Tomohon',
            'slug'         => 'gunung-mahawu-destinasi-wisata-alam-memukau-di-tomohon',
            'content'      => '<p>Gunung Mahawu merupakan salah satu destinasi wisata alam yang sangat terkenal di Kota Tomohon, Sulawesi Utara. Gunung berapi aktif ini menawarkan pemandangan kawah yang spektakuler dan udara pegunungan yang sejuk.</p><p>Untuk mencapai puncak Gunung Mahawu, pengunjung hanya membutuhkan waktu sekitar 30 menit berjalan kaki dari pos pendakian. Jalur pendakian sudah cukup baik dan aman untuk wisatawan umum.</p>',
            'excerpt'      => 'Gunung Mahawu menawarkan pemandangan kawah yang spektakuler di Kota Tomohon.',
            'status'       => 'published',
            'published_at' => now(),
        ]);

        Post::create([
            'user_id'      => 1,
            'category_id'  => 3,
            'title'        => 'Mengenal Suku Minahasa, Budaya dan Tradisi yang Kaya',
            'slug'         => 'mengenal-suku-minahasa-budaya-dan-tradisi-yang-kaya',
            'content'      => '<p>Suku Minahasa adalah kelompok etnis yang mendiami wilayah Sulawesi Utara. Mereka memiliki budaya yang kaya, termasuk tarian tradisional, upacara adat, dan kerajinan tangan yang unik.</p>',
            'excerpt'      => 'Suku Minahasa memiliki budaya yang kaya dengan tradisi dan kesenian yang unik.',
            'status'       => 'published',
            'published_at' => now()->subDay(),
        ]);
    }
}