<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $dosens = [
        [
            'nidn' => '89456749567',
            'nama_dosen' => 'Bahlul',
            'alamat' => 'Keramat Jati',
            'hp' => '081234567890',
        ],
        [
            'nidn' => '89456749568',
            'nama_dosen' => 'Siti Aminah',
            'alamat' => 'Jl. Melati No. 10',
            'hp' => '081234567891',
        ],
        [
            'nidn' => '89456749569',
            'nama_dosen' => 'Ahmad Fauzi',
            'alamat' => 'Jl. Kenanga No. 20',
            'hp' => '081234567892',
        ],
        [
            'nidn' => '89456749570',
            'nama_dosen' => 'Dewi Sartika',
            'alamat' => 'Jl. Mawar No. 30',
            'hp' => '081234567893',
        ],
        [
            'nidn' => '89456749571',
            'nama_dosen' => 'Rizky Pratama',
            'alamat' => 'Jl. Anggrek No. 40',
            'hp' => '081234567894',
        ],
    ];

    foreach ($dosens as $dosen) {
        Dosen::create($dosen);
    }
}

}
