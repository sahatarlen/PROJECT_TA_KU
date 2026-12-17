<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswas = [
            [
                'nim' => '220001',
                'nama_mahasiswa' => 'Andi Saputra',
                'alamat' => 'Jl. Melati No. 1',
                'hp' => '081234111111',
            ],
            [
                'nim' => '220002',
                'nama_mahasiswa' => 'Budi Santoso',
                'alamat' => 'Jl. Kenanga No. 2',
                'hp' => '081234222222',
            ],
            [
                'nim' => '220003',
                'nama_mahasiswa' => 'Citra Dewi',
                'alamat' => 'Jl. Mawar No. 3',
                'hp' => '081234333333',
            ],
            [
                'nim' => '220004',
                'nama_mahasiswa' => 'Dewi Lestari',
                'alamat' => 'Jl. Anggrek No. 4',
                'hp' => '081234444444',
            ],
            [
                'nim' => '220005',
                'nama_mahasiswa' => 'Eko Prasetyo',
                'alamat' => 'Jl. Dahlia No. 5',
                'hp' => '081234555555',
            ],
        ];

        foreach ($mahasiswas as $mahasiswa) {
            Mahasiswa::create($mahasiswa);
        }
    }
}
