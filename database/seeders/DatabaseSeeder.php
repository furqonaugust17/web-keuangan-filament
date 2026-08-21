<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory()->create([
        //     'name' => 'Admin',
        //     'email' => 'admin@mail.com',
        //     'password' => bcrypt('Admin1234!'),
        // ]);

        $categoriesData = [
            ['name' => 'Gaji', 'is_expense' => false, 'image' => 'https://ui-avatars.com/api/?name=Gaji&background=random'],
            ['name' => 'Bonus', 'is_expense' => false, 'image' => 'https://ui-avatars.com/api/?name=Bonus&background=random'],
            ['name' => 'Makan & Minum', 'is_expense' => true, 'image' => 'https://ui-avatars.com/api/?name=Makan+Minum&background=random'],
            ['name' => 'Transportasi', 'is_expense' => true, 'image' => 'https://ui-avatars.com/api/?name=Transportasi&background=random'],
            ['name' => 'Internet & Listrik', 'is_expense' => true, 'image' => 'https://ui-avatars.com/api/?name=Internet+Listrik&background=random'],
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[$data['name']] = Category::create($data);
        }

        $transactionsData = [
            [
                'name' => 'Gaji Bulan Ini',
                'category_id' => $categories['Gaji']->id,
                'date_transaction' => now()->subDays(5),
                'amount' => 5000000,
                'note' => 'Gaji bulanan dari perusahaan',
                'image' => 'https://ui-avatars.com/api/?name=Gaji+Bulan+Ini&background=random',
            ],
            [
                'name' => 'Makan Siang',
                'category_id' => $categories['Makan & Minum']->id,
                'date_transaction' => now()->subDays(2),
                'amount' => 35000,
                'note' => 'Makan siang di luar',
                'image' => 'https://ui-avatars.com/api/?name=Makan+Siang&background=random',
            ],
            [
                'name' => 'Isi Bensin Motor',
                'category_id' => $categories['Transportasi']->id,
                'date_transaction' => now()->subDays(1),
                'amount' => 50000,
                'note' => 'Pertamax',
                'image' => 'https://ui-avatars.com/api/?name=Bensin&background=random',
            ],
            [
                'name' => 'Bayar WiFi Rumah',
                'category_id' => $categories['Internet & Listrik']->id,
                'date_transaction' => now(),
                'amount' => 350000,
                'note' => 'Tagihan Indihome',
                'image' => 'https://ui-avatars.com/api/?name=WiFi&background=random',
            ],
        ];

        foreach ($transactionsData as $data) {
            Transaction::create($data);
        }
    }
}
