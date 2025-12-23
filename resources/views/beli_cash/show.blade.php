@extends('layouts.app')

@section('content')
<div class="container py-6">
    <div class="card">
        <h1 class="text-2xl font-semibold mb-4">Detail Beli Cash</h1>

        <div class="grid grid-cols-1 gap-2">
            <div class="flex"><strong class="w-40">Kode</strong><span>{{ $item->Kode_cash }}</span></div>
            <div class="flex"><strong class="w-40">Pembeli</strong><span>{{ $item->KTP }} - {{ optional($item->pembeli)->Nama ?? '' }}</span></div>
            <div class="flex"><strong class="w-40">Mobil</strong><span>{{ $item->Kode_mobil }} - {{ optional($item->mobil)->Nama_mobil ?? '' }}</span></div>
            <div class="flex"><strong class="w-40">Tanggal</strong><span>{{ $item->Cash_tgl }}</span></div>
            <div class="flex"><strong class="w-40">Bayar</strong><span>{{ $item->Cash_bayar }}</span></div>
        </div>

        <div class="mt-4">
            <a href="{{ route('beli_cash.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
