<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Smartphone X',
                'price' => 999.99,
                'description' => 'Smartphone com tela AMOLED e 128GB de armazenamento.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fone de Ouvido Bluetooth',
                'price' => 149.99,
                'description' => 'Fone sem fio com cancelamento de ruído.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Carregador Portátil',
                'price' => 49.99,
                'description' => 'Carregador portátil de 10000mAh.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}