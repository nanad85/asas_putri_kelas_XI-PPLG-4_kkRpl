<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Guru::truncate(); // Menghapus data tes sebelumnya agar rapi

        Guru::insert([
            [
                'nip'     => '198204152009021001',
                'nama'    => 'Taufik Hidayat, S.Kom., M.T.',
                'mapel'   => 'Pemrograman Web & Perangkat Bergerak',
                'telepon' => '081223456701',
            ],
            [
                'nip'     => '198509122010011002',
                'nama'    => 'Arip Hidayatulloh, S.Kom.',
                'mapel'   => 'Pemrograman Berorientasi Objek (PBO)',
                'telepon' => '081223456702',
            ],
            [
                'nip'     => '198803212011012003',
                'nama'    => 'Rina Agustina, S.T.',
                'mapel'   => 'Basis Data & Pemodelan Perangkat Lunak',
                'telepon' => '081223456703',
            ],
            [
                'nip'     => '199007142014021004',
                'nama'    => 'Zul Hilmi, S.Kom.',
                'mapel'   => 'Dasar-Dasar PPLG & Algoritma',
                'telepon' => '081223456704',
            ],
            [
                'nip'     => '199211082019031005',
                'nama'    => 'Adi Iasan, S.Kom.',
                'mapel'   => 'Pengembangan Gim & Desain UI/UX',
                'telepon' => '081223456705',
            ],
            [
                'nip'     => '199405192020122006',
                'nama'    => 'Siti Rahmawati, S.Pd.',
                'mapel'   => 'Projek Kreatif dan Kewirausahaan (PKK)',
                'telepon' => '081223456706',
            ],
        ]);
    }
}
