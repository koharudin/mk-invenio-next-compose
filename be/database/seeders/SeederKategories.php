<?php

namespace Database\Seeders;

use App\Models\Kategories;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SeederKategories extends Seeder
{
    public function run(): void
    {
        $data = [

            [
                "id" => 1,
                "title" => "LEMBAGA",
                "parent_id" => null,
            ],
            [
                "id" => 2,
                "title" => "Bodleian Library",
                "parent_id" => 1,
            ],
            [
                "id" => 3,
                "title" => "EFEO Jakarta",
                "parent_id" => 1,
            ],
            [
                "id" => 4,
                "title" => "Museum Sribaduga",
                "parent_id" => 1,
            ],
            [
                "id" => 5,
                "title" => "Perangan",
                "parent_id" => 1,
            ],
            [
                "id" => 6,
                "title" => "Perpustakaan Nasional",
                "parent_id" => 1,
            ],
            [
                "id" => 7,
                "title" => "Perpustakaan Universitas",
                "parent_id" => 1,
            ],
            [
                "id" => 8,
                "title" => "Pusat Penelitian Kebudayaan",
                "parent_id" => 1,
            ],

            [
                "id" => 9,
                "title" => "ALAS TULIS",
                "parent_id" => null,
            ],
            [
                "id" => 10,
                "title" => "Daluang",
                "parent_id" => 9,
            ],
            [
                "id" => 11,
                "title" => "Gebang",
                "parent_id" => 9,
            ],
            [
                "id" => 12,
                "title" => "Kertas",
                "parent_id" => 9,
            ],
            [
                "id" => 13,
                "title" => "Kertas Eropa",
                "parent_id" => 9,
            ],
            [
                "id" => 14,
                "title" => "Kertas folio bergaris",
                "parent_id" => 9,
            ],
            [
                "id" => 15,
                "title" => "Lontar",
                "parent_id" => 9,
            ],

            [
                "id" => 16,
                "title" => "AKSARA",
                "parent_id" => null,
            ],
            [
                "id" => 17,
                "title" => "Arab",
                "parent_id" => 16,
            ],
            [
                "id" => 18,
                "title" => "Cacarakan",
                "parent_id" => 16,
            ],
            [
                "id" => 19,
                "title" => "Kawi",
                "parent_id" => 16,
            ],
            [
                "id" => 20,
                "title" => "Latin",
                "parent_id" => 16,
            ],
            [
                "id" => 21,
                "title" => "Pegon",
                "parent_id" => 16,
            ],
            [
                "id" => 22,
                "title" => "Sunda Kuna",
                "parent_id" => 16,
            ],

            [
                "id" => 23,
                "title" => "BAHASA",
                "parent_id" => null,
            ],
            [
                "id" => 24,
                "title" => "Arab",
                "parent_id" => 23,
            ],
            [
                "id" => 25,
                "title" => "Jawa",
                "parent_id" => 23,
            ],
            [
                "id" => 26,
                "title" => "Jawa Cirebon",
                "parent_id" => 23,
            ],
            [
                "id" => 27,
                "title" => "Jawa Kuno",
                "parent_id" => 23,
            ],
            [
                "id" => 28,
                "title" => "Sunda",
                "parent_id" => 23,
            ],
            [
                "id" => 29,
                "title" => "Sunda Kuna",
                "parent_id" => 23,
            ],

        ];


        foreach ($data as $item) {

            $record = new Kategories();
            $record->name =  $item['title'];
            $record->parent_id = $record->id;
            $record->save();
        }
    }
}
