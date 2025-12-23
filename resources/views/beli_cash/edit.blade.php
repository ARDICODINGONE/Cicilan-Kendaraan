@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Edit Beli Cash</h5>
                <small class="text-muted">Perbarui data pembelian cash</small>
            </div>
            <a href="{{ route('beli_cash.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $errAri)
                            <li>{{ $errAri }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('beli_cash.update', $item->Kode_cash) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Cash</label>
                        <input disabled type="text" class="form-control" value="{{ $item->Kode_cash }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal</label>
                        <input required type="date" name="Cash_tgl" class="form-control" value="{{ old('Cash_tgl', $item->Cash_tgl) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pembeli (KTP)</label>
                        <select required name="KTP" class="form-control">
                            @foreach($pembelis as $pAri)
                                    <option value="{{ $pAri->KTP }}" {{ $pAri->KTP == old('KTP', $item->KTP) ? 'selected' : '' }}>{{ $pAri->KTP }} - {{ $pAri->Nama_pembeli ?? $pAri->Nama }}</option>
                                @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mobil</label>
                        <select required name="Kode_mobil" id="mobil_select_edit" class="form-control">
                            @foreach($mobils as $mAri)
                                    <option value="{{ $mAri->Kode_mobil }}" {{ $mAri->Kode_mobil == old('Kode_mobil', $item->Kode_mobil) ? 'selected' : '' }}>{{ $mAri->Kode_mobil }} - {{ $mAri->Merk ?? $mAri->Nama_mobil }}</option>
                                @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Bayar</label>
                        <input required type="number" id="harga_edit" name="Cash_bayar" min="0" step="0.01" class="form-control" value="{{ old('Cash_bayar', $item->Cash_bayar) }}">
                    </div>

                    <div class="col-12 text-end mt-2">
                        <a href="{{ route('beli_cash.index') }}" class="btn btn-link">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function(){
        const mobilSelect = document.getElementById('mobil_select_edit');
        const hargaInput = document.getElementById('harga_edit');

        function setHarga(kode){
            if(!kode){
                hargaInput.value = '';
                return;
            }
            fetch('/mobil/harga/' + kode)
                .then(res => res.json())
                .then(data => {
                    if(data && data.harga !== undefined){
                        hargaInput.value = data.harga;
                    }
                }).catch(()=>{
                    // ignore
                });
        }

        mobilSelect?.addEventListener('change', function(){
            setHarga(this.value);
        });

        if(mobilSelect && mobilSelect.value){
            setHarga(mobilSelect.value);
        }
    })();
</script>

@endsection
