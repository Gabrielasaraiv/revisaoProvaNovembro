<?php

namespace Database\Seeders;

use App\Models\Produtos;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('123456')
        ]);

        User::factory()->create([
            'name' => 'Test User2',
            'email' => 'test2@example.com',
            'password' => Hash::make('123456')
        ]);

        User::factory()->create([
            'name' => 'Test User3',
            'email' => 'test3@example.com',
            'password' => Hash::make('123456')
        ]);

        Produtos::create([
            'nome'=> 'Produto',
            'quantidade'=> '3',
            'preco'=> '10.00'
        ]);

        Produtos::create([
            'nome'=> 'Produto1',
            'quantidade'=> '4',
            'preco'=> '17.00'
        ]);

        Produtos::create([
            'nome'=> 'Produto3',
            'quantidade'=> '9',
            'preco'=> '20.00'
        ]);
    }
}
