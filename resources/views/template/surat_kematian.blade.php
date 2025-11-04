@extends('layout')

@section('content')
<div class="judul-surat">
    SURAT KETERANGAN KEMATIAN
</div>
<div class="nomor-surat">
    Nomor: {{ $nomor_surat }}
</div>

<div class="content">
    <p class="no-indent">Yang bertanda tangan di bawah ini Kepala Desa Kemakmuran, Kecamatan Maju Jaya, Kabupaten Sejahtera, dengan ini menerangkan dengan sebenarnya bahwa:</p>
    
    <table class="data-table">
        <tr>
            <td style="width: 30%;">Nama</td>
            <td style="width: 5%;">:</td>
            <td style="width: 65%;">{{ $pengajuan->data_tambahan['nama_almarhum'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $pengajuan->data_tambahan['nik_almarhum'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Kematian</td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::parse($pengajuan->data_tambahan['tanggal_kematian'])->isoFormat('D MMMM Y') }}</td>
        </tr>
         <tr>
            <td>Tempat Kematian</td>
            <td>:</td>
            <td>{{ $pengajuan->data_tambahan['tempat_kematian'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Sebab Kematian</td>
            <td>:</td>
            <td>{{ $pengajuan->data_tambahan['sebab_kematian'] ?? '-' }}</td>
        </tr>
    </table>

    <p>Berdasarkan keterangan dari pihak keluarga, nama tersebut di atas benar telah meninggal dunia dan merupakan penduduk Desa Kemakmuran.</p>
    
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