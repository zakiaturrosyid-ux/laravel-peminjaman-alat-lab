<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\DetailBuku;
use App\Models\Kategori;
use App\Models\Penulis;
use App\Models\User;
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
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password'],
        );

        $fiksi = Kategori::firstOrCreate(['nama' => 'Fiksi'], ['deskripsi' => 'Novel dan cerita fiksi']);
        $antologi = Kategori::firstOrCreate(['nama' => 'Antologi'], ['deskripsi' => 'Kumpulan karya dari beberapa penulis']);

        $laskarPelangi = Buku::firstOrCreate(['judul' => 'Laskar Pelangi'], ['kategori_id' => $fiksi->id, 'tahun_terbit' => 2005]);
        $bumi = Buku::firstOrCreate(['judul' => 'Bumi'], ['kategori_id' => $fiksi->id, 'tahun_terbit' => 2014]);
        $ceritaNusantara = Buku::firstOrCreate(['judul' => 'Antologi Cerita Nusantara'], ['kategori_id' => $antologi->id, 'tahun_terbit' => 2024]);

        DetailBuku::firstOrCreate(['buku_id' => $laskarPelangi->id], ['isbn' => '9789793062792', 'jumlah_halaman' => 529]);
        DetailBuku::firstOrCreate(['buku_id' => $bumi->id], ['isbn' => '9786020332956', 'jumlah_halaman' => 440]);
        DetailBuku::firstOrCreate(['buku_id' => $ceritaNusantara->id], ['isbn' => '9786230000001', 'jumlah_halaman' => 180]);

        $andreaHirata = Penulis::firstOrCreate(['nama' => 'Andrea Hirata']);
        $tereLiye = Penulis::firstOrCreate(['nama' => 'Tere Liye']);

        $laskarPelangi->penulis()->syncWithoutDetaching([$andreaHirata->id]);
        $bumi->penulis()->syncWithoutDetaching([$tereLiye->id]);
        $ceritaNusantara->penulis()->syncWithoutDetaching([$andreaHirata->id, $tereLiye->id]);
    }
}