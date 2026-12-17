<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GtkSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $rows = [
            [
                'nik'             => '6471014501750001',
                'full_name'       => 'Hj. Dayang Suriani, M.Pd., M.MPd.',
                'gender'          => 'P',
                'gtk_type'        => 'Guru',
                'subject_or_role' => 'Kepala Sekolah / Biologi',
                'photo'           => 'assets/img/kepala-sekolah.svg',
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'nik'             => '6471021208820002',
                'full_name'       => 'Drs. Ahmad Fauzi, M.Pd.',
                'gender'          => 'L',
                'gtk_type'        => 'Guru',
                'subject_or_role' => 'Matematika',
                'photo'           => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'nik'             => '6471035403860003',
                'full_name'       => 'Nurul Hidayah, S.Pd., Gr.',
                'gender'          => 'P',
                'gtk_type'        => 'Guru',
                'subject_or_role' => 'Bahasa Indonesia',
                'photo'           => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'nik'             => '6471042107880004',
                'full_name'       => 'Rizky Pratama, S.Kom.',
                'gender'          => 'L',
                'gtk_type'        => 'Guru',
                'subject_or_role' => 'Informatika',
                'photo'           => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'nik'             => '6471056109840005',
                'full_name'       => 'Indah Cahyani, S.E.',
                'gender'          => 'P',
                'gtk_type'        => 'Tenaga Kependidikan',
                'subject_or_role' => 'Kepala Tata Usaha',
                'photo'           => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'nik'             => '6471061511900006',
                'full_name'       => 'Bagus Wijaya, S.I.Pust.',
                'gender'          => 'L',
                'gtk_type'        => 'Tenaga Kependidikan',
                'subject_or_role' => 'Pustakawan (Botanical Library)',
                'photo'           => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'nik'             => '6471072804920007',
                'full_name'       => 'Dwi Saputra, A.Md.',
                'gender'          => 'L',
                'gtk_type'        => 'Tenaga Kependidikan',
                'subject_or_role' => 'Operator Dapodik & IT',
                'photo'           => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];

        $this->db->table('gtk_directory')->ignore(true)->insertBatch($rows);
    }
}
