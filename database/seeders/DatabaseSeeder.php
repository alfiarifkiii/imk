<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

         User::create([
            'name'     => 'Alfi Arifki',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Kasir 1',
            'username' => 'kasir',
            'password' => Hash::make('kasir123'),
            'role'     => 'kasir',
        ]);

        $menus = [
            ['name' => 'Bakso Daging',      'category' => 'Makanan',  'price' => 18000,'image' => 'images/menu/basodaging.jpg'],
            ['name' => 'Bakso Urat',         'category' => 'Makanan',  'price' => 18000,'image' => 'images/menu/basourat.jpg'],
            ['name' => 'Bakso Tulang Rusuk', 'category' => 'Makanan',  'price' => 20000,'image' => 'images/menu/tulangrusuk.jpg'],
            ['name' => 'Mie Ayam Baso',          'category' => 'Makanan',  'price' => 17000,'image' => 'images/menu/miebaso.jpg'],
            ['name' => 'Mie Ayam',           'category' => 'Makanan',  'price' => 16000,'image' => 'images/menu/mieayam.jpg'],
            ['name' => 'Mie Ayam Ceker',        'category' => 'Makanan',  'price' => 20000,'image' => 'images/menu/Mieayamceker.jpg'],
            ['name' => 'Es Teh',             'category' => 'Minuman',  'price' => 8000,'image' => 'images/menu/esteh.jpg'],
            ['name' => 'Es Teler',           'category' => 'Minuman',  'price' => 15000,'image' => 'images/menu/es-teler.jpg'],
            ['name' => 'Sop Buah',           'category' => 'Minuman',  'price' => 15000,'image' => 'images/menu/Es-buah.jpg'],
            ['name' => 'Jus Jeruk',          'category' => 'Minuman',  'price' => 12000,'image' => 'images/menu/esjerukk.jpg'],
            ['name' => 'Es Campur',          'category' => 'Minuman',  'price' => 14000,'image' => 'images/menu/escampurr.jpg'],
            ['name' => 'Air Mineral',        'category' => 'Minuman',  'price' => 5000,'image' => 'images/menu/alfimineral.jpg'],
        ];

        foreach ($menus as $menu) {
            MenuItem::create($menu);
        }

        
    }
}
