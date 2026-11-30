<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Laptop Lenovo ThinkPad X1 Carbon',
                'kategori'    => 'Elektronik',
                'stok'        => 12,
                'harga'       => 18500000,
                'deskripsi'   => 'Laptop operasional divisi IT dan manajemen, RAM 16GB SSD 512GB.',
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Monitor Dell UltraSharp 27 Inch',
                'kategori'    => 'Elektronik',
                'stok'        => 20,
                'harga'       => 5400000,
                'deskripsi'   => 'Monitor IPS 4K untuk workstation desain grafis.',
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Kursi Kerja Ergonomis Herman',
                'kategori'    => 'Furnitur',
                'stok'        => 15,
                'harga'       => 3250000,
                'deskripsi'   => 'Kursi kantor jaring dengan penyangga pinggang yang dapat diatur.',
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'Kertas HVS A4 80gsm (1 Rim)',
                'kategori'    => 'ATK',
                'stok'        => 85,
                'harga'       => 55000,
                'deskripsi'   => 'Kertas cetak standar kebutuhan administrasi harian.',
            ],
            [
                'kode_barang' => 'BRG-005',
                'nama_barang' => 'Router MikroTik RB4011iGS+',
                'kategori'    => 'Jaringan',
                'stok'        => 4,
                'harga'       => 3800000,
                'deskripsi'   => 'Router utama jaringan kantor lantai 1 dan lantai 2.',
            ],
        ];

        foreach ($items as $item) {
            Barang::updateOrCreate(['kode_barang' => $item['kode_barang']], $item);
        }
    }
}
