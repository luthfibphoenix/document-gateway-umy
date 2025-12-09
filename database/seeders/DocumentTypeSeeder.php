<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('document_types')->insert([
            [
                'name' => 'Surat Aktif Kuliah',
                'slug' => 'aktif_kuliah',
                'requires_prodi' => false,
                'requires_fakultas' => true,
            ],
            [
                'name' => 'Surat Izin Penelitian',
                'slug' => 'izin_penelitian',
                'requires_prodi' => true,
                'requires_fakultas' => false,
            ],
        ]);
    }
}
