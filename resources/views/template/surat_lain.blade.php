@extends('layout')

@section('content')
<div class="judul-surat">
    {{ strtoupper($pengajuan->data_tambahan['judul_surat_keterangan'] ?? 'SURAT KETERANGAN') }}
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
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $pengajuan->user->dataWarga->alamat }}</td>
        </tr>
    </table>

    <p>Benar bahwa nama tersebut adalah penduduk Desa Kemakmuran, dan surat ini dibuat untuk menerangkan sebagai berikut:</p>

    <p style="text-indent: 0; padding-left: 2.5cm; font-style: italic;">
        "{{ $pengajuan->data_tambahan['isi_surat'] ?? 'Tidak ada keterangan tambahan.' }}"
    </p>
    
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