<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MateriTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('materi')->delete();
        
        \DB::table('materi')->insert(array (
            0 => 
            array (
                'id_materi' => 1,
                'judul' => 'Transisi Komunikasi Efektif: Dari Memerintah Menuju Mendengarkan',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten' => 'artikel',
                'url_video' => NULL,
                'isi_artikel' => '## Mengapa Komunikasi Dua Arah Penting?

Pola asuh otoriter seringkali mengutamakan kepatuhan instan, namun riset menunjukkan bahwa dialog dua arah membangun kecerdasan emosional dan penalaran moral anak.

### Langkah Praktis:
1. **Gunakan \'I-Message\' alih-alih menyalahkan**: Contoh: \'Ayah khawatir kalau kamu memanjat itu\' alih-alih \'Jangan nakal!\'.
2. **Dengarkan sebelum menanggapi**: Beri jeda 5 detik saat anak berbicara sebelum memberikan arahan.
3. **Jelaskan konsekuensi logis**: Bantu anak memahami *mengapa* aturan itu ada.',
                'ringkasan' => 'Panduan praktis bagi orang tua untuk mengubah instruksi keras menjadi dialog dua arah yang hangat tanpa kehilangan otoritas positif.',
                'url_pdf' => NULL,
                'referensi' => NULL,
                'durasi_menit' => 7,
                'created_at' => '2026-12-18 08:05:45',
                'updated_at' => '2026-12-18 08:05:45',
            ),
            1 => 
            array (
                'id_materi' => 2,
            'judul' => 'Membangun Batasan yang Tegas dan Penuh Kasih (Loving Limits)',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten' => 'artikel',
                'url_video' => NULL,
                'isi_artikel' => '## Anak Membutuhkan Batasan untuk Merasa Aman

Menjadi orang tua yang penuh kasih bukan berarti mengizinkan segalanya. Batasan yang konsisten justru membuat anak merasa terlindungi dan belajar regulasi diri.',
                'ringkasan' => 'Cara menetapkan batasan yang konsisten pada anak tanpa merasa bersalah, menciptakan rasa aman bagi perkembangan emosi mereka.',
                'url_pdf' => NULL,
                'referensi' => NULL,
                'durasi_menit' => 5,
                'created_at' => '2026-12-18 08:05:45',
                'updated_at' => '2026-12-18 08:05:45',
            ),
            2 => 
            array (
                'id_materi' => 3,
            'judul' => 'Panduan Aktivitas Sosial-Emosional Anak (ASQ:SE)',
                'kategori_target' => 'umum',
                'tipe_konten' => 'artikel',
                'url_video' => NULL,
                'isi_artikel' => '## Aktivitas Sosial-Emosional Berbasis Usia

Setiap rentang usia memiliki kebutuhan stimulasi sosial-emosional yang berbeda. Jalankan misi harian secara konsisten bersama anak untuk membangun rasa aman, kemandirian, dan regulasi emosi.',
                'ringkasan' => 'Kumpulan aktivitas harian untuk menstimulasi perkembangan sosial-emosional anak usia 0 hingga 6 tahun.',
                'url_pdf' => NULL,
            'referensi' => 'ASQ:SE User’s Guide (Squires, Bricker, & Twombly)',
                'durasi_menit' => 5,
                'created_at' => '2026-12-18 08:05:45',
                'updated_at' => '2026-12-18 08:05:45',
            ),
        ));
        
        
    }
}