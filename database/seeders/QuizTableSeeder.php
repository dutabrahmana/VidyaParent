<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class QuizTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('quiz')->delete();
        
        \DB::table('quiz')->insert(array (
            0 => 
            array (
                'id_quiz' => 1,
                'id_materi' => 1,
                'judul_quiz' => 'Kuis Evaluasi: Komunikasi Efektif Orang Tua',
                'deskripsi' => 'Uji pemahaman Anda tentang transisi gaya komunikasi instruktif ke dialogis.',
                'batas_waktu_menit' => 10,
                'min_skor_lulus' => '70.00',
                'created_at' => '2026-12-18 15:05:45',
                'updated_at' => '2026-12-18 15:05:45',
            ),
        ));
        
        
    }
}