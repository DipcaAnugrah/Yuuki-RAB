<?php

namespace Database\Seeders;

use App\Models\BoqDivision;
use App\Models\BoqItem;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) return;

        $projects = [
            [
                'kode_proyek'     => 'PRJ-2025-0001',
                'nama_proyek'     => 'Expansion Factory II',
                'client'          => 'PT Astra Otoparts',
                'lokasi'          => 'Karawang Industrial Estate',
                'tipe_pekerjaan'  => 'Sipil & Struktur',
                'project_manager' => 'Roni Firmansyah',
                'nilai_kontrak'   => 12_000_000_000,
                'tanggal_mulai'   => '2025-02-01',
                'tanggal_selesai' => '2025-09-30',
                'status'          => 'running',
                'progress'        => 78,
                'retensi_pct'     => 5,
                'created_by'      => $admin->id,
            ],
            [
                'kode_proyek'     => 'PRJ-2025-0002',
                'nama_proyek'     => 'Interior Restaurant SCBD',
                'client'          => 'PT Sriboga Raturaya',
                'lokasi'          => 'SCBD, Jakarta Selatan',
                'tipe_pekerjaan'  => 'Interior',
                'project_manager' => 'Agus Pranoto',
                'nilai_kontrak'   => 9_700_000_000,
                'tanggal_mulai'   => '2025-04-01',
                'tanggal_selesai' => '2025-07-31',
                'status'          => 'running',
                'progress'        => 92,
                'retensi_pct'     => 5,
                'created_by'      => $admin->id,
            ],
            [
                'kode_proyek'     => 'PRJ-2025-0003',
                'nama_proyek'     => 'Gudang Logistik BSD',
                'client'          => 'PT Lazada Logistics',
                'lokasi'          => 'BSD, Tangerang Selatan',
                'tipe_pekerjaan'  => 'Bangunan Industri',
                'project_manager' => 'Roni Firmansyah',
                'nilai_kontrak'   => 7_800_000_000,
                'tanggal_mulai'   => '2025-03-01',
                'tanggal_selesai' => '2025-06-30',
                'status'          => 'planning',
                'progress'        => 30,
                'retensi_pct'     => 5,
                'created_by'      => $admin->id,
            ],
        ];

        foreach ($projects as $data) {
            $project = Project::create($data);
            $this->seedBoq($project);
        }
    }

    private function seedBoq(Project $project): void
    {
        $divData = [
            [
                'nama_divisi' => 'A. Pekerjaan Persiapan',
                'urutan' => 1,
                'items' => [
                    ['kode_item'=>'A.1','nama_item'=>'Mobilisasi & demobilisasi alat','volume'=>1,'satuan'=>'Ls','harga_satuan'=>85_000_000,'realisasi'=>82_000_000,'keterangan'=>'Termasuk crane & excavator'],
                    ['kode_item'=>'A.2','nama_item'=>'Pembersihan & pengukuran lahan','volume'=>2500,'satuan'=>'m²','harga_satuan'=>15_000,'realisasi'=>36_500_000,'keterangan'=>'Setting out & marking'],
                ],
            ],
            [
                'nama_divisi' => 'B. Pekerjaan Struktur',
                'urutan' => 2,
                'items' => [
                    ['kode_item'=>'B.1','nama_item'=>'Kolom beton bertulang K-350','volume'=>240,'satuan'=>'m³','harga_satuan'=>2_850_000,'realisasi'=>683_200_000,'keterangan'=>'40x40cm, tinggi 5m'],
                    ['kode_item'=>'B.2','nama_item'=>'Balok induk & anak K-300','volume'=>320,'satuan'=>'m³','harga_satuan'=>2_650_000,'realisasi'=>844_200_000,'keterangan'=>'30x60cm & 20x40cm'],
                    ['kode_item'=>'B.3','nama_item'=>'Pelat lantai K-300 t=12cm','volume'=>2800,'satuan'=>'m²','harga_satuan'=>485_000,'realisasi'=>1_359_800_000,'keterangan'=>'Termasuk wiremesh M8'],
                ],
            ],
        ];

        foreach ($divData as $dData) {
            $items = $dData['items'];
            unset($dData['items']);
            $div = BoqDivision::create(array_merge($dData, ['project_id' => $project->id]));

            foreach ($items as $idx => $iData) {
                BoqItem::create(array_merge($iData, [
                    'division_id' => $div->id,
                    'urutan'      => $idx + 1,
                ]));
            }
        }
    }
}
