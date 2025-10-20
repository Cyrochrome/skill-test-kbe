<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ebook;

class EbookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ebooks = [
            [
                'title' => 'Assessment Siswa Kelas X',
                'description' => 'Comprehensive student assessment guide for grade X students',
                'file_path' => 'storage/ebooks/Soal Assesment Siswa Kelas X.pdf'
            ],
            [
                'title' => 'Assessment Siswa Kelas XI',
                'description' => 'Comprehensive student assessment guide for grade XI students',
                'file_path' => 'storage/ebooks/Soal Assessment Siswa Kelas XI.pdf'
            ],
            [
                'title' => 'Assessment Siswa Kelas XII',
                'description' => 'Comprehensive student assessment guide for grade XII students',
                'file_path' => 'storage/ebooks/Soal Assessment Siswa Kelas XII.pdf'
            ]
        ];

        foreach ($ebooks as $ebook) {
            Ebook::create($ebook);
        }
    }
}
