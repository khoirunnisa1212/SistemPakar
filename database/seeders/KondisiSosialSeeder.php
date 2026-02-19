<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KondisiSosial;

class KondisiSosialSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['kode'=>'K1','nama'=>'Penghasilan < Rp1.000.000/bulan'],
            ['kode'=>'K2','nama'=>'Tidak memiliki pekerjaan tetap'],
            ['kode'=>'K3','nama'=>'Jumlah tanggungan > 4 orang'],
            ['kode'=>'K4','nama'=>'Kondisi rumah tidak layak huni'],
            ['kode'=>'K5','nama'=>'Penghasilan Rp1.000.000 - Rp1.999.999'],
            ['kode'=>'K6','nama'=>'Pekerjaan buruh/serabutan'],
            ['kode'=>'K7','nama'=>'Rumah kontrakan/menumpang'],
            ['kode'=>'K8','nama'=>'Mengalami cacat fisik/sakit kronis'],
            ['kode'=>'K9','nama'=>'Penghasilan Rp2.000.000 - Rp2.999.999'],
            ['kode'=>'K10','nama'=>'Jumlah tanggungan 2–3 orang'],
            ['kode'=>'K11','nama'=>'Lansia/usia produktif tidak produktif'],
            ['kode'=>'K12','nama'=>'Menggunakan listrik subsidi (450–900 watt)'],
            ['kode'=>'K13','nama'=>'Pekerjaan tetap/pegawai/swasta mapan'],
            ['kode'=>'K14','nama'=>'Jumlah tanggungan 0–1 orang'],
            ['kode'=>'K15','nama'=>'Rumah milik pribadi layak huni'],
            ['kode'=>'K16','nama'=>'Tidak memiliki aset berharga'],
            ['kode'=>'K17','nama'=>'Memiliki aset sederhana'],
            ['kode'=>'K18','nama'=>'Tidak menerima bantuan sosial lain'],
            ['kode'=>'K19','nama'=>'Memiliki aset berharga/mobil/tanah luas'],
            ['kode'=>'K20','nama'=>'Menyalahgunakan bantuan sebelumnya'],
        ];

        foreach ($data as $item) {
            KondisiSosial::create($item);
        }
    }
}
