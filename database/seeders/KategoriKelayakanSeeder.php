<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriKelayakan;

class KategoriKelayakanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode' => 'A1',
                'nama' => 'Sangat Layak',
                'deskripsi' => 'Penghasilan sangat rendah, tidak bekerja, rumah tidak layak, banyak tanggungan.',
                'bantuan' => '100%'
            ],
            [
                'kode' => 'A2',
                'nama' => 'Layak',
                'deskripsi' => 'Penghasilan rendah, pekerjaan tidak tetap, tanggungan banyak.',
                'bantuan' => '80%'
            ],
            [
                'kode' => 'A3',
                'nama' => 'Cukup Layak',
                'deskripsi' => 'Penghasilan menengah bawah, pekerjaan sederhana.',
                'bantuan' => '60%'
            ],
            [
                'kode' => 'A4',
                'nama' => 'Kurang Layak',
                'deskripsi' => 'Penghasilan menengah, rumah milik pribadi.',
                'bantuan' => '40%'
            ],
            [
                'kode' => 'A5',
                'nama' => 'Hampir Tidak Layak',
                'deskripsi' => 'Penghasilan cukup, pekerjaan tetap.',
                'bantuan' => '20%'
            ],
            [
                'kode' => 'A6',
                'nama' => 'Tidak Layak',
                'deskripsi' => 'Kondisi ekonomi mencukupi atau melanggar ketentuan.',
                'bantuan' => '0%'
            ],
        ];

        foreach ($data as $item) {
            KategoriKelayakan::create($item);
        }
    }
}
