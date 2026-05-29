<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SeederRecord extends Seeder
{
    public function run(): void
    {
        $titles = [
            'Wawacan Samaun',
            'Babad Cirebon',
            'Carita Parahyangan',
            'Serat Dewaruci',
            'Hikayat Banjar',
            'Layang Ambiya',
            'Babad Sumedang',
            'Serat Yusuf',
            'Wawacan Siliwangi',
            'Kitab Tajwid Sunda',
            'Primbon Sunda Wiwitan',
            'Naskah Rajah Pamunah',
            'Serat Kalatidha',
            'Babad Galuh',
            'Hikayat Kian Santang',
            'Wawacan Panji',
            'Kitab Fikih Pegon',
            'Lontar Tembang Sunda',
            'Babad Pajajaran',
            'Naskah Pengobatan Tradisional',
        ];

        $lembaga = [
            'Perpustakaan Nasional Republik Indonesia',
            'Museum Sri Baduga',
            'Keraton Kasepuhan Cirebon',
            'Universitas Indonesia',
            'Museum Sonobudoyo',
            'Yayasan Naskah Nusantara',
            'Pesantren Ciwaringin',
            'Museum Pustaka Jawa',
        ];

        $negaras = [
            'Indonesia',
            'Malaysia',
            'Brunei Darussalam',
        ];

        $bahasas = [
            'Sunda',
            'Jawa',
            'Melayu',
            'Arab Pegon',
            'Indonesia Kuno',
        ];

        $aksaras = [
            'Pegon',
            'Latin',
            'Cacarakan',
            'Arab',
            'Hanacaraka',
        ];

        $alasTulis = [
            'Kertas',
            'Daluwang',
            'Lontar',
            'Kulit Kayu',
        ];

        $riwayatNaskah = [
            'Akuisisi dari masyarakat adat setempat.',
            'Hibah dari kolektor pribadi tahun 1998.',
            'Disalin ulang oleh santri pesantren pada abad ke-19.',
            'Merupakan koleksi keluarga bangsawan Cirebon.',
            'Didapat dari hasil inventarisasi manuskrip daerah.',
            'Warisan turun temurun keluarga keraton.',
        ];

        $deskripsiFisik = [
            'Dimensi naskah 35 x 22 cm dengan kondisi cukup baik.',
            'Teks ditulis tinta hitam dan merah pada media daluwang.',
            'Sebagian halaman mengalami kerusakan di bagian tepi.',
            'Terdapat iluminasi sederhana pada halaman awal.',
            'Kertas mulai menguning namun tulisan masih terbaca jelas.',
            'Jilidan menggunakan benang tradisional.',
        ];

        $referensi = [
            'Ekadjati, E.S. Katalog Induk Naskah Nusantara.',
            'Gallop, A.T. Malay Manuscripts Collection.',
            'Behrend, T.E. Catalog of Javanese Manuscripts.',
            'Dreamsea Manuscript Archive.',
            'Inventaris Manuskrip Nusantara PNRI.',
        ];

        $aksesDigital = [
            'https://dreamsea.co',
            'https://khastara.perpusnas.go.id',
            'https://opac.perpusnas.go.id',
            'https://archive.org',
        ];

        $kategoriIds = DB::table('kategories_record')->pluck('id')->toArray();

        for ($i = 1; $i <= 60; $i++) {

            $title = $titles[array_rand($titles)] . ' ' . $i;

            $uuid = (string) Str::uuid();

            $naskahId = DB::table('records')->insertGetId([
                'title' => $title,
                'slug' => Str::slug($title),
                'uuid' => $uuid,

                'description' =>
                    collect($deskripsiFisik)->random() .
                    ' ' .
                    collect($riwayatNaskah)->random(),

                'lembaga_penyimpanan' => collect($lembaga)->random(),

                'negara' => collect($negaras)->random(),

                'kode_inventaris' =>
                    'DS ' .
                    rand(1000, 9999) .
                    '/' .
                    strtoupper(Str::random(3)) .
                    '/' .
                    rand(1900, 2025),

                'riwayat_naskah' => collect($riwayatNaskah)->random(),

                'aksara' => collect($aksaras)->random(),

                'bahasa' => collect($bahasas)->random(),

                'alat_tulis' => collect($alasTulis)->random(),

                'deskripsi_fisik' => collect($deskripsiFisik)->random(),

                'referensi_katalog' => collect($referensi)->random(),

                'akses_digital' => collect($aksesDigital)->random(),

                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // random kategori 1-3
            $randomKategori = collect($kategoriIds)
                ->random(rand(1, min(3, count($kategoriIds))))
                ->toArray();

            foreach ($randomKategori as $kategoriId) {
                DB::table('records_categories')->insert([
                    'records_id' => $naskahId,
                    'kategori_record_id' => $kategoriId,
                ]);
            }
        }
    }
}