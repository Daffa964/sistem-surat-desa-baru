@extends('layout')

@section('content')
<div class="judul-surat">
    SURAT KETERANGAN PINDAH / DATANG
</div>
<div class="nomor-surat">
    Nomor: {{ $nomor_surat }}
</div>

<div class="content">
    <p class="no-indent">Yang bertanda tangan di bawah ini Kepala Desa Kemakmuran, Kecamatan Maju Jaya, Kabupaten Sejahtera, dengan ini menerangkan bahwa:</p>
    
    <table class="data-table">
        <tr>
            <td style="width: 30%;">Nama</td>
            <td style="width: 5%;">:</td>
            <td style="width: 65%;">{{ $pengajuan->user->name }}</td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $pengajuan->user->dataWarga->nik }}</td>
        </tr>
        <tr>
            <td>No. KK</td>
            <td>:</td>
            <td>{{ $pengajuan->user->dataWarga->no_kk }}</td>
        </tr>
    </table>

    <p>Benar nama tersebut adalah penduduk Desa Kemakmuran yang bermaksud untuk mengurus administrasi kependudukan dengan rincian sebagai berikut:</p>

     <table class="data-table">
        <tr>
            <td style="width: 30%;">Jenis Kepindahan</td>
            <td style="width: 5%;">:</td>
            <td style="width: 65%;">{{ $pengajuan->data_tambahan['jenis_kepindahan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat Lama</td>
            <td>:</td>
            <td>{{ $pengajuan->data_tambahan['alamat_lama'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat Baru</td>
            <td>:</td>
            <td>{{ $pengajuan->data_tambahan['alamat_baru'] ?? '-' }}</td>
        </tr>
         <tr>
            <td>Jumlah Keluarga</td>
            <td>:</td>
            <td>{{ $pengajuan->data_tambahan['jumlah_keluarga'] ?? '-' }} Orang</td>
        </tr>
    </table>
    
    <p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
</div>

<div class="tanda-tangan">
    <p>Kemakmuran, {{ now()->isoFormat('D MMMM Y') }}</p>
    <p class="jabatan">Kepala Desa Kemakmuran</p>
    
    <div class="qr-code">
        <img src="{{ $qrCode }}" alt="QR Code Verifikasi" style="width: 80px; height: 80px;">
    </div>
    
    <p class="nama">BUDI SANTOSO</p>
    <p>NIP. 19750101 200001 1 001</p>
</div>
@endsection