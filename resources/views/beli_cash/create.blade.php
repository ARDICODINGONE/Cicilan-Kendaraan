@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Tambah Beli Cash</h5>
                <small class="text-muted">Isi form untuk menambahkan pembelian cash.</small>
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

            <form action="{{ route('beli_cash.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Cash <span class="text-danger">*</span></label>
                        <input autofocus required type="text" name="Kode_cash" class="form-control" value="{{ $kodecashAri }}" readonly>
                        <div class="form-text">Gunakan kode unik (tanpa spasi).</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input required type="date" name="Cash_tgl" class="form-control" value="{{ old('Cash_tgl', date('Y-m-d')) }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pembeli (KTP) <span class="text-danger">*</span></label>
                        <select required name="KTP" class="form-control">
                            <option value="">-- Pilih Pembeli --</option>
                            @foreach($pembelis as $pAri)
                                <option value="{{ $pAri->KTP }}" {{ old('KTP') == $pAri->KTP ? 'selected' : '' }}>{{ $pAri->KTP }} - {{ $pAri->Nama_pembeli }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mobil <span class="text-danger">*</span></label>
                        <select required name="Kode_mobil" id="mobil_select" class="form-control">
                            <option value="">-- Pilih Mobil --</option>
                            @foreach($mobils as $mAri)
                                <option value="{{ $mAri->Kode_mobil }}" {{ old('Kode_mobil') == $mAri->Kode_mobil ? 'selected' : '' }}>{{ $mAri->Kode_mobil }} - {{ $mAri->Merk }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Bayar <span class="text-danger">*</span></label>
                        <input required type="number" id="harga" name="Cash_bayar" min="0" step="0.01" class="form-control" value="{{ old('Cash_bayar') }}" readonly>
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
        const mobilSelect = document.getElementById('mobil_select');
        const hargaInput = document.getElementById('harga');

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
                    hargaInput.value = '';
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
