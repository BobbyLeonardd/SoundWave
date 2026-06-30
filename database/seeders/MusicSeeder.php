<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MusicSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin SoundWave',
            'email' => 'superadmin@soundwave.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin'
        ]);
        
        User::create([
            'name' => 'Admin Staff',
            'email' => 'admin@soundwave.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Pelanggan Setia',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer'
        ]);

        $catGitar = Category::create(['name' => 'Gitar & Bass', 'slug' => 'gitar-bass']);
        $catDrum = Category::create(['name' => 'Drum & Perkusi', 'slug' => 'drum-perkusi']);
        $catKey = Category::create(['name' => 'Keyboard & Piano', 'slug' => 'keyboard-piano']);

        Product::create([
            'category_id' => $catGitar->id,
            'name' => 'Fender Stratocaster Player Series',
            'slug' => Str::slug('Fender Stratocaster Player Series'),
            'description' => 'Gitar elektrik legendaris dengan suara clean yang jernih.',
            'price' => 12500000,
            'stock' => 5,
            'image' => 'gitar-fender.jpg'
        ]);

        Product::create([
            'category_id' => $catGitar->id,
            'name' => 'Yamaha C315 Klasik',
            'slug' => Str::slug('Yamaha C315 Klasik'),
            'description' => 'Gitar klasik nilon cocok untuk pemula.',
            'price' => 1200000,
            'stock' => 20,
            'image' => 'yamaha-c315.jpg'
        ]);

        Product::create([
            'category_id' => $catDrum->id,
            'name' => 'Pearl Export EXX Drum Kit',
            'slug' => Str::slug('Pearl Export EXX Drum Kit'),
            'description' => 'Drum kit terlaris di dunia, lengkap dengan hardware.',
            'price' => 15000000,
            'stock' => 3,
            'image' => 'pearl-drum.jpg'
        ]);
        
        Product::create([
            'category_id' => $catKey->id,
            'name' => 'Roland XPS-10 Synthesizer',
            'slug' => Str::slug('Roland XPS-10 Synthesizer'),
            'description' => 'Keyboard synthesizer performa tinggi yang ringan.',
            'price' => 8500000,
            'stock' => 8,
            'image' => 'roland-xps.jpg'
        ]);
    }
}