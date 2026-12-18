<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id_user' => 1,
                'nama_lengkap' => 'Admin VidyaParent',
                'nama_panggilan' => 'Admin',
                'email' => 'admin@vidyaparent.test',
                'email_verified_at' => NULL,
                'password' => '$2y$12$Uu2HebRJsvn72DGe/rb5NeUL8gRcxYpiBaMlL3UffSkjqx3NZNgRu',
                'remember_token' => NULL,
                'nomor_hp' => NULL,
                'usia_orang_tua' => NULL,
                'foto_profil' => NULL,
                'role' => 'admin',
                'tanggal_daftar' => '2026-12-18 08:05:46',
                'updated_at' => '2026-12-18 08:05:46',
                'pengaturan_notifikasi' => NULL,
            ),
            1 => 
            array (
                'id_user' => 2,
                'nama_lengkap' => 'Rina Kartika',
                'nama_panggilan' => 'Bunda Rina',
                'email' => 'orangtua@vidyaparent.test',
                'email_verified_at' => NULL,
                'password' => '$2y$12$W3V16nUOs3ST3W/Hs0sb2uA.ONJCDAk5RV9fzR.PMXbpY9zR3dqcG',
                'remember_token' => NULL,
                'nomor_hp' => '081234567890',
                'usia_orang_tua' => 29,
                'foto_profil' => NULL,
                'role' => 'orang_tua',
                'tanggal_daftar' => '2026-12-18 08:05:46',
                'updated_at' => '2026-12-18 08:05:46',
                'pengaturan_notifikasi' => NULL,
            ),
            2 => 
            array (
                'id_user' => 3,
                'nama_lengkap' => 'Duta Brahmana nusantara',
                'nama_panggilan' => NULL,
                'email' => 'dutalinggau25@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$rRnMOirX0x3EDJ0C9Gi1p.LDg9WjqYieE6X2z9dozr3s/TDPdvPka',
                'remember_token' => NULL,
                'nomor_hp' => '088983558761',
                'usia_orang_tua' => NULL,
                'foto_profil' => NULL,
                'role' => 'orang_tua',
                'tanggal_daftar' => '2026-12-18 08:11:12',
                'updated_at' => '2026-12-18 08:11:12',
                'pengaturan_notifikasi' => NULL,
            ),
            3 => 
            array (
                'id_user' => 4,
                'nama_lengkap' => 'Duta Brahmana nusantara',
                'nama_panggilan' => 'Duta',
                'email' => 'nusantara210506@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$hj44KT.kgLgzOT.mRH3RauHrs3g9wglK9QdVy3/LCIH3HVn95OTiS',
                'remember_token' => NULL,
                'nomor_hp' => '088983558761',
                'usia_orang_tua' => 26,
                'foto_profil' => 'foto_profil/FpBQWs0PLLyD8cPJw0RL1s6r7eVJAfpdOLFdxd0H.jpg',
                'role' => 'orang_tua',
                'tanggal_daftar' => '2026-12-18 08:11:38',
                'updated_at' => '2026-12-18 08:58:10',
                'pengaturan_notifikasi' => NULL,
            ),
            4 => 
            array (
                'id_user' => 5,
                'nama_lengkap' => 'Admin Vidya Parent',
                'nama_panggilan' => NULL,
                'email' => 'brahmana210506@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$o27exS5YV1BSP3eyJVnR8.2SCcAw3RKNk4EyzM5sLUlo9zYXf1T6C',
                'remember_token' => NULL,
                'nomor_hp' => NULL,
                'usia_orang_tua' => NULL,
                'foto_profil' => NULL,
                'role' => 'admin',
                'tanggal_daftar' => '2026-12-18 10:03:03',
                'updated_at' => '2026-12-18 10:03:03',
                'pengaturan_notifikasi' => NULL,
            ),
        ));
        
        
    }
}