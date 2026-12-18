<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AnakTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('anak')->delete();
        
        \DB::table('anak')->insert(array (
            0 => 
            array (
                'id_anak' => 1,
                'id_user' => 2,
                'nama' => 'Arka Pratama',
                'tanggal_lahir' => '2026-02-18',
                'jenis_kelamin' => 'L',
                'foto' => NULL,
                'catatan' => 'Dummy data anak usia bayi untuk demo screening BPSC.',
                'created_at' => '2026-12-18 08:05:46',
                'updated_at' => '2026-12-18 08:05:46',
            ),
            1 => 
            array (
                'id_anak' => 2,
                'id_user' => 2,
                'nama' => 'Nadia Putri',
                'tanggal_lahir' => '2024-06-18',
                'jenis_kelamin' => 'P',
                'foto' => NULL,
                'catatan' => 'Dummy data anak usia prasekolah untuk demo screening PPSC.',
                'created_at' => '2026-12-18 08:05:46',
                'updated_at' => '2026-12-18 08:05:46',
            ),
            2 => 
            array (
                'id_anak' => 3,
                'id_user' => 4,
                'nama' => 'bubi',
                'tanggal_lahir' => '2025-10-17',
                'jenis_kelamin' => 'L',
                'foto' => NULL,
                'catatan' => NULL,
                'created_at' => '2026-12-18 08:12:07',
                'updated_at' => '2026-12-18 08:12:07',
            ),
            3 => 
            array (
                'id_anak' => 4,
                'id_user' => 4,
                'nama' => 'aisa',
                'tanggal_lahir' => '2025-05-01',
                'jenis_kelamin' => 'P',
                'foto' => NULL,
                'catatan' => NULL,
                'created_at' => '2026-12-18 09:01:48',
                'updated_at' => '2026-12-18 09:01:48',
            ),
        ));
        
        
    }
}