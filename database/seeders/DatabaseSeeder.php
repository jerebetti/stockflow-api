<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $user = User::factory()->create([
            'name'     => 'Demo User',
            'email'    => 'demo@stockflow.com',
            'password' => Hash::make('password'),
        ]);

        $categories = ['Bebidas', 'Snacks', 'Limpieza', 'Lácteos'];
        foreach ($categories as $name) {
            $user->categories()->create(['name' => $name]);
        }

        Product::factory(20)->create(['user_id' => $user->id]);
    }
}
