<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@playport.test'],
            ['name' => 'Admin PlayPort', 'password' => 'Admin123!', 'role' => 'admin']
        );

        $user = User::updateOrCreate(
            ['email' => 'user@playport.test'],
            ['name' => 'User Uji', 'password' => 'User123!', 'role' => 'user']
        );

        $puzzle = Category::firstOrCreate(['slug' => 'puzzle'], ['name' => 'Puzzle']);
        $petualangan = Category::firstOrCreate(['slug' => 'petualangan'], ['name' => 'Petualangan']);

        // GANTI link itch.io dan GitHub dengan link gim kelompokmu yang asli
        // (atau ubah lewat menu Admin > Kelola Produk).
        $maze = Product::updateOrCreate(['slug' => 'maze-escape'], [
            'user_id' => $admin->id,
            'category_id' => $puzzle->id,
            'title' => 'Maze Escape',
            'description' => 'Gim 3D bertema labirin. Temukan jalan keluar, kumpulkan item, dan hindari rintangan sebelum waktu habis.',
            'itch_url' => 'https://USERNAME.itch.io/maze-escape',
            'github_url' => 'https://github.com/USERNAME/maze-escape',
            'status' => 'rilis',
            'controls' => 'W A S D = Bergerak, Spasi = Lompat, E = Interaksi, Esc = Jeda',
        ]);

        Product::updateOrCreate(['slug' => 'maze-escape-level-pack'], [
            'user_id' => $admin->id,
            'category_id' => $petualangan->id,
            'title' => 'Maze Escape: Level Pack',
            'description' => 'Paket level tambahan dengan labirin baru dan tantangan lebih sulit. Segera hadir.',
            'itch_url' => null,
            'github_url' => null,
            'status' => 'segera',
        ]);

        Review::updateOrCreate(
            ['user_id' => $user->id, 'product_id' => $maze->id],
            ['rating' => 5, 'comment' => 'Labirinnya seru dan menantang. Ditunggu level barunya!']
        );
    }
}
