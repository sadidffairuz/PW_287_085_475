<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Seed data awal program ExploreHub ke tabel `programs`.
     */
    public function run(): void
    {
        $programs = [
            [
                'nama' => 'Rafting Sungai Brantas Extreme',
                'deskripsi' => 'Taklukkan jeram berbatu Sungai Brantas dengan panorama tebing pegunungan dan perkebunan apel Kota Batu. Paket lengkap peralatan standar internasional dan makan siang prasmanan.',
            ],
            [
                'nama' => 'Sunrise Trekking & Lautan Pasir Bromo',
                'deskripsi' => 'Menyaksikan golden sunrise legendaris di Penanjakan 1, dilanjutkan petualangan melintasi Lautan Pasir Berbisik dan kawah aktif Bromo dengan Jeep 4x4 Hardtop.',
            ],
            [
                'nama' => 'Lava Tour Jeep Offroad Merapi',
                'deskripsi' => 'Menerobos trek berbatu bekas aliran lahar erupsi Merapi, manuver air basah di Sungai Kuning, serta singgah di Bunker Kaliadem dan Museum Sisa Hartaku.',
            ],
            [
                'nama' => 'Scuba Diving & Coral Safari Menjangan',
                'deskripsi' => 'Penyelaman terumbu karang vertikal spektakuler di Pulau Menjangan dengan visibilitas jernih hingga 30 meter dan keberagaman biota laut eksotis nusantara.',
            ],
            [
                'nama' => 'Camping & Milky Way Hunting Ranu Kumbolo',
                'deskripsi' => 'Bermalam di tepi danau kawah alami Ranu Kumbolo pada ketinggian 2.400 mdpl. Saksikan jutaan bintang Bima Sakti dan uap kabut fajar nan magis.',
            ],
            [
                'nama' => 'Eksplorasi Budaya & Rumah Adat Wae Rebo',
                'deskripsi' => 'Eksplorasi desa tradisional warisan UNESCO di atas awan berarsitektur ikonik Mbaru Niang. Nikmati kopi khas Manggarai dan upacara adat penerimaan Waelu.',
            ],
        ];

        foreach ($programs as $program) {
            Program::firstOrCreate(
                ['nama' => $program['nama']],
                ['deskripsi' => $program['deskripsi']]
            );
        }
    }
}
