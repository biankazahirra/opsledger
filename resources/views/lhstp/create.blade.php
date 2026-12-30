@extends('layouts.app')

@section('title', 'Buat LHSTP')

@section('content')
    @isset($source)
        <x-page-header :back="route('lhstp.show', $source)" title="Buat LHSTP Periode Baru"
                       :description="'Dari '.$source->lhstp_number.' · '.$source->currentVersion->work_period.' → '.$prefill['work_period']" />
        <p class="text-sm text-muted">
            Isi nomor LHSTP baru dan periksa tanggal serta dokumen referensi.
            @if ($source->currentVersion->termin)
                Pilih termin yang masih tersedia.
            @endif
            @if ($source->currentVersion->document_text)
                Suntingan Isi Dokumen LHSTP ikut disalin. Periksa kembali nomor, referensi, tanggal, dan nominal yang ditulis manual.
            @endif
        </p>
    @else
        <x-page-header :back="route('lhstp.index')" title="Buat LHSTP"
                   description="Pilih kontrak lebih dulu. Data kontrak diisi otomatis dan tetap dapat disesuaikan sebelum disimpan." />

    @endisset

    <x-session-alerts />

    @include('lhstp._form', [
        'action' => route('lhstp.store'),
        'method' => 'POST',
    ])
@endsection
