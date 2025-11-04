@extends('layout')

@section('content')
<div class="judul-surat">
    SURAT KETERANGAN NIKAH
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
            <td>Tempat/Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $pengajuan->user->dataWarga->tempat_lahir }}, {{ \Carbon\Carbon::parse($pengajuan->user->dataWarga->tanggal_lahir)->isoFormat('D MMMM Y') }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $pengajuan->user->dataWarga->alamat }}</td>
        </tr>
    </table>

    <p>Adalah benar penduduk Desa Kemakmuran dan saat ini akan mengurus administrasi pernikahan dengan calon pasangan:</p>

    <table class="data-table">
        <tr>
            <td style="width: 30%;">Nama Calon Pasangan</td>
            <td style="width: 5%;">:</td>
            <td style="width: 65%;">{{ $pengajuan->data_tambahan['nama_calon_pasangan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIK Calon Pasangan</td>
            <td>:</td>
            <td>{{ $pengajuan->data_tambahan['nik_calon_pasangan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tempat/Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $pengajuan->data_tambahan['tempat_lahir_pasangan'] ?? '-' }}, {{ \Carbon\Carbon::parse($pengajuan->data_tambahan['tanggal_lahir_pasangan'])->isoFormat('D MMMM Y') }}</td>
        </tr>
         <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $pengajuan->data_tambahan['alamat_pasangan'] ?? '-' }}</td>
        </tr>
    </table>
    
    <p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagai pengantar ke Kantor Urusan Agama (KUA).</p>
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