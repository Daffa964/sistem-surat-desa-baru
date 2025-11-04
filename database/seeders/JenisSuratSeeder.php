<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisSurat;

class JenisSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisSuratData = [
            [
                'nama_surat' => 'Surat Keterangan Usaha',
                'deskripsi' => 'Surat untuk menerangkan kepemilikan dan keabsahan suatu usaha.',
                'persyaratan' => 'Fotokopi KTP, Fotokopi KK, Surat Pengantar RT/RW',
                'template_path' => 'template.sku',
                'data_tambahan' => json_encode([
                    ['name' => 'nama_usaha', 'type' => 'text', 'label' => 'Nama Usaha'],
                    ['name' => 'jenis_usaha', 'type' => 'text', 'label' => 'Jenis Usaha'],
                    ['name' => 'alamat_usaha', 'type' => 'textarea', 'label' => 'Alamat Usaha'],
                ]),
            ],
            [
                'nama_surat' => 'Surat Keterangan Tidak Mampu',
                'deskripsi' => 'Surat untuk menyatakan bahwa seseorang tergolong keluarga tidak mampu.',
                'persyaratan' => 'Fotokopi KTP, Fotokopi KK, Surat Pengantar RT/RW, Bukti pendukung (jika ada)',
                'template_path' => 'template.sktm',
                'data_tambahan' => json_encode([
                    ['name' => 'keperluan', 'type' => 'text', 'label' => 'Keperluan'],
                ]),
            ],
            [
                'nama_surat' => 'Surat Keterangan Domisili',
                'deskripsi' => 'Surat untuk menerangkan tempat tinggal atau domisili seseorang.',
                'persyaratan' => 'Fotokopi KTP, Fotokopi KK, Surat Pengantar RT/RW',
                'template_path' => 'template.skd',
                'data_tambahan' => json_encode([
                    ['name' => 'keperluan', 'type' => 'text', 'label' => 'Keperluan'],
                ]),
            ],
            [
                'nama_surat' => 'Surat Pengantar SKCK',
                'deskripsi' => 'Surat pengantar untuk pembuatan Surat Keterangan Catatan Kepolisian.',
                'persyaratan' => 'Fotokopi KTP, Fotokopi KK, Pas Foto 4x6',
                'template_path' => 'template.skck',
                'data_tambahan' => json_encode([
                    ['name' => 'keperluan', 'type' => 'text', 'label' => 'Keperluan Pembuatan SKCK'],
                ]),
            ],
            [
                'nama_surat' => 'Surat Keterangan Lahir',
                'deskripsi' => 'Surat untuk menerangkan kelahiran seorang anak.',
                'persyaratan' => 'Fotokopi KTP orang tua, Fotokopi KK, Surat Keterangan dari bidan/rumah sakit',
                'template_path' => 'template.skl',
                'data_tambahan' => json_encode([
                    ['name' => 'nama_anak', 'type' => 'text', 'label' => 'Nama Anak'],
                    ['name' => 'tanggal_lahir_anak', 'type' => 'date', 'label' => 'Tanggal Lahir Anak'],
                    ['name' => 'tempat_lahir_anak', 'type' => 'text', 'label' => 'Tempat Lahir Anak'],
                    ['name' => 'nama_ayah', 'type' => 'text', 'label' => 'Nama Ayah'],
                    ['name' => 'nama_ibu', 'type' => 'text', 'label' => 'Nama Ibu'],
                ]),
            ],
            // ----- 4 SURAT BARU DIMULAI DARI SINI -----
            [
                'nama_surat' => 'Surat Keterangan Kematian',
                'deskripsi' => 'Surat untuk menerangkan kematian seseorang.',
                'persyaratan' => 'Fotokopi KTP Almarhum/Almarhumah, Fotokopi KTP Pelapor, Surat Pengantar RT/RW',
                'template_path' => 'template.surat_kematian',
                'data_tambahan' => json_encode([
                    ['name' => 'nama_almarhum', 'type' => 'text', 'label' => 'Nama Almarhum/Almarhumah'],
                    ['name' => 'nik_almarhum', 'type' => 'text', 'label' => 'NIK Almarhum/Almarhumah'],
                    ['name' => 'tanggal_kematian', 'type' => 'date', 'label' => 'Tanggal Kematian'],
                    ['name' => 'tempat_kematian', 'type' => 'text', 'label' => 'Tempat Kematian'],
                    ['name' => 'sebab_kematian', 'type' => 'text', 'label' => 'Sebab Kematian'],
                ]),
            ],
            [
                'nama_surat' => 'Surat Keterangan Nikah',
                'deskripsi' => 'Surat pengantar untuk keperluan administrasi pernikahan di KUA.',
                'persyaratan' => 'Fotokopi KTP, Fotokopi KK, Pas Foto 2x3, Surat Pengantar RT/RW',
                'template_path' => 'template.surat_nikah',
                'data_tambahan' => json_encode([
                    ['name' => 'nama_calon_pasangan', 'type' => 'text', 'label' => 'Nama Calon Pasangan'],
                    ['name' => 'nik_calon_pasangan', 'type' => 'text', 'label' => 'NIK Calon Pasangan'],
                    ['name' => 'tempat_lahir_pasangan', 'type' => 'text', 'label' => 'Tempat Lahir Pasangan'],
                    ['name' => 'tanggal_lahir_pasangan', 'type' => 'date', 'label' => 'Tanggal Lahir Pasangan'],
                    ['name' => 'alamat_pasangan', 'type' => 'textarea', 'label' => 'Alamat Pasangan'],
                ]),
            ],
            [
                'nama_surat' => 'Surat Pindah/Datang',
                'deskripsi' => 'Surat keterangan untuk warga yang akan pindah domisili atau baru datang.',
                'persyaratan' => 'Fotokopi KTP, Fotokopi KK, Surat Pengantar RT/RW',
                'template_path' => 'template.surat_pindah',
                'data_tambahan' => json_encode([
                    ['name' => 'jenis_kepindahan', 'type' => 'select', 'options' => ['Pindah', 'Datang'], 'label' => 'Jenis Kepindahan'],
                    ['name' => 'alamat_lama', 'type' => 'textarea', 'label' => 'Alamat Lama'],
                    ['name' => 'alamat_baru', 'type' => 'textarea', 'label' => 'Alamat Baru'],
                    ['name' => 'jumlah_keluarga', 'type' => 'number', 'label' => 'Jumlah Keluarga yang Pindah/Datang'],
                ]),
            ],
            [
                'nama_surat' => 'Surat Lain-lain',
                'deskripsi' => 'Surat keterangan untuk berbagai keperluan lain yang tidak tercantum.',
                'persyaratan' => 'Fotokopi KTP, Fotokopi KK, Surat Pengantar RT/RW',
                'template_path' => 'template.surat_lain',
                'data_tambahan' => json_encode([
                    ['name' => 'judul_surat_keterangan', 'type' => 'text', 'label' => 'Judul Surat Keterangan'],
                    ['name' => 'isi_surat', 'type' => 'textarea', 'label' => 'Isi Keterangan yang Ingin Disampaikan'],
                ]),
            ],
        ];

        foreach ($jenisSuratData as $data) {
            JenisSurat::updateOrCreate(['nama_surat' => $data['nama_surat']], $data);
        }
    }
}