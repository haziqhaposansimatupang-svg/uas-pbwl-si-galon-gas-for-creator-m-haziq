<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@galongas.test'],
            [
                'name' => 'Admin Depot',
                'password' => Hash::make('password123'),
            ]
        );

        $pelanggans = [
            ['kode_pelanggan' => 'PLG-001', 'nama' => 'Budi Santoso', 'no_hp' => '081234567801', 'alamat' => 'Jl. Melati No. 12, Medan', 'status_langganan' => 'aktif'],
            ['kode_pelanggan' => 'PLG-002', 'nama' => 'Siti Aminah', 'no_hp' => '081234567802', 'alamat' => 'Jl. Mawar No. 5, Medan', 'status_langganan' => 'aktif'],
            ['kode_pelanggan' => 'PLG-003', 'nama' => 'Rudi Hartono', 'no_hp' => '081234567803', 'alamat' => 'Jl. Kenanga No. 21, Medan', 'status_langganan' => 'aktif'],
            ['kode_pelanggan' => 'PLG-004', 'nama' => 'Dewi Lestari', 'no_hp' => '081234567804', 'alamat' => 'Jl. Anggrek Blok B3, Medan', 'status_langganan' => 'nonaktif'],
        ];
        foreach ($pelanggans as $data) {
            Pelanggan::firstOrCreate(['kode_pelanggan' => $data['kode_pelanggan']], $data);
        }

        $produks = [
            ['kode_produk' => 'PRD-001', 'nama_produk' => 'Galon Aqua 19L', 'kategori' => 'Galon', 'harga' => 22000, 'stok' => 45],
            ['kode_produk' => 'PRD-002', 'nama_produk' => 'Galon Isi Ulang RO 19L', 'kategori' => 'Galon', 'harga' => 7000, 'stok' => 80],
            ['kode_produk' => 'PRD-003', 'nama_produk' => 'Gas LPG 3 Kg (Melon)', 'kategori' => 'Gas LPG', 'harga' => 20000, 'stok' => 25],
            ['kode_produk' => 'PRD-004', 'nama_produk' => 'Gas LPG 12 Kg (Bright Gas)', 'kategori' => 'Gas LPG', 'harga' => 210000, 'stok' => 8],
        ];
        foreach ($produks as $data) {
            Produk::firstOrCreate(['kode_produk' => $data['kode_produk']], $data);
        }

        $p1 = Pelanggan::where('kode_pelanggan', 'PLG-001')->first();
        $p2 = Pelanggan::where('kode_pelanggan', 'PLG-002')->first();
        $p3 = Pelanggan::where('kode_pelanggan', 'PLG-003')->first();
        $aqua = Produk::where('kode_produk', 'PRD-001')->first();
        $ro = Produk::where('kode_produk', 'PRD-002')->first();
        $lpg3 = Produk::where('kode_produk', 'PRD-003')->first();

        $pesanans = [
            [
                'kode_pesanan' => 'PSN-20261220-001',
                'pelanggan_id' => $p1->id,
                'produk_id' => $aqua->id,
                'user_id' => $admin->id,
                'tanggal_pesan' => now()->toDateString(),
                'jumlah' => 2,
                'total_harga' => $aqua->harga * 2,
                'status_antar' => 'selesai',
                'catatan' => 'Titip di teras rumah',
            ],
            [
                'kode_pesanan' => 'PSN-20261220-002',
                'pelanggan_id' => $p2->id,
                'produk_id' => $lpg3->id,
                'user_id' => $admin->id,
                'tanggal_pesan' => now()->toDateString(),
                'jumlah' => 1,
                'total_harga' => $lpg3->harga,
                'status_antar' => 'diantar',
                'catatan' => 'Tukar tabung kosong',
            ],
            [
                'kode_pesanan' => 'PSN-20261220-003',
                'pelanggan_id' => $p3->id,
                'produk_id' => $ro->id,
                'user_id' => $admin->id,
                'tanggal_pesan' => now()->toDateString(),
                'jumlah' => 3,
                'total_harga' => $ro->harga * 3,
                'status_antar' => 'menunggu',
                'catatan' => 'Antar sore jam 16.00',
            ],
        ];

        foreach ($pesanans as $data) {
            Pesanan::firstOrCreate(['kode_pesanan' => $data['kode_pesanan']], $data);
        }
    }
}
