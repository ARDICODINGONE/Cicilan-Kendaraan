@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Edit Paket Kredit</h5>
                <small class="text-muted">Perbarui paket kredit</small>
            </div>
            <a href="{{ route('paket.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('paket.update', $paket) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Paket</label>
                    {{-- Ubah DISABLED menjadi READONLY agar nilainya tetap terkirim ke backend --}}
                    <input class="form-control" value="{{ $paket->Kode_paket }}" readonly> 
                </div>

                <div class="mb-3">
                        <label class="form-label">Mobil</label>
                        <select name="Kode_mobil" id="mobil" class="form-control" required>
                            <option value="">-- Pilih Mobil --</option>
                            @foreach ($mobils as $mAri)
                                <option value="{{ $mAri->Kode_mobil }}" {{ ($mAri->Kode_mobil == $paket->Kode_mobil) ? 'selected' : '' }}>{{ $mAri->Kode_mobil }} - {{ $mAri->Merk }} {{ $mAri->Tipe }}</option>
                            @endforeach
                        </select>
                    </div>

                <div class="mb-3">
                    <label class="form-label">Harga Paket</label>
                    <input name="Harga_paket" id="harga" class="form-control" 
                           value="{{ old('Harga_paket', $paket->Harga_paket ?? $paket->mobil->Harga_mobil ?? 0) }}" 
                           required min="0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Uang Muka</label>
                    {{-- Tambahkan required dan min="0" --}}
                    <input name="Uang_muka" id="dp" class="form-control" 
                           value="{{ old('Uang_muka', $paket->Uang_muka ?? 0) }}" required min="0">
                    <div id="dp_help" class="form-text">Minimal 10% dari harga mobil.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Cicilan</label>
                    {{-- Tambahkan required dan min="1" --}}
                    <input id="jumlah_cicilan" name="Paket_jumlah_cicilan" class="form-control" 
                           value="{{ old('Paket_jumlah_cicilan', $paket->Paket_jumlah_cicilan ?? 1) }}" required min="1">
                </div>

                <div class="mb-3">
                    <label class="form-label">Bunga</label>
                    {{-- Tambahkan required dan min="0" --}}
                    <input name="Bunga" id="bunga" class="form-control" 
                           value="{{ old('Bunga', $paket->Bunga ?? 0) }}" required min="0" step="any">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai Cicilan</label>
                    <input name="Nilai_cicilan" id="nilai_cicilan" class="form-control" 
                           value="{{ old('Nilai_cicilan', $paket->Nilai_cicilan ?? 0) }}" readonly>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('paket.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // ... (Kode JavaScript Anda yang sudah diperbaiki sebelumnya, biarkan sama) ...
    (function(){
        const mobilSelect = document.getElementById('mobil');
        const hargaInput = document.getElementById('harga');
        const dpInput = document.getElementById('dp');
        const dpHelp = document.getElementById('dp_help');
        const bungaInput = document.getElementById('bunga');
        const jumlahInput = document.getElementById('jumlah_cicilan');
        const nilaiCicilanInput = document.getElementById('nilai_cicilan');

        async function fillHargaAndDp(kode){
            if(!kode){
                hargaInput.value = 0; 
                dpInput.value = 0;
                dpHelp.textContent = 'Minimal 10% dari harga mobil.';
                hitungCicilan();
                return;
            }

            try{
                const res = await fetch(`/mobil/harga/${kode}`);
                if(!res.ok) throw new Error('Network error');
                const data = await res.json();
                
                const harga = parseFloat(data.harga) || 0; 
                hargaInput.value = harga;

                const minDp = Math.ceil(harga * 0.10);

                const currentDp = parseFloat(dpInput.value) || 0;
                if(currentDp < minDp){
                    dpInput.value = minDp;
                }

                dpHelp.textContent = 'Minimal 10% dari harga mobil: Rp ' + minDp.toLocaleString('id-ID');
                hitungCicilan();
            }catch(e){ 
                console.error("Error fetching data:", e);
                hargaInput.value = 0; 
            }
        }

        mobilSelect?.addEventListener('change', function(){ fillHargaAndDp(this.value); });
        hargaInput?.addEventListener('input', hitungCicilan);
        dpInput?.addEventListener('input', hitungCicilan);
        bungaInput?.addEventListener('input', hitungCicilan);
        jumlahInput?.addEventListener('input', hitungCicilan);

        document.addEventListener('DOMContentLoaded', () => {
             if(mobilSelect && mobilSelect.value){ 
                fillHargaAndDp(mobilSelect.value); 
            } else {
                hitungCicilan();
            }
        });
       
    })();

    function hitungCicilan(){
        let harga = parseFloat(document.getElementById('harga').value) || 0;
        let dp = parseFloat(document.getElementById('dp').value) || 0;
        let bunga = parseFloat(document.getElementById('bunga').value) || 0;
        let cicilan = parseFloat(document.getElementById('jumlah_cicilan').value) || 1;

        let pokok = harga - dp;
        let totalBunga = pokok * (bunga / 100);
        let totalBayar = pokok + totalBunga;
        let nilai = cicilan > 0 ? totalBayar / cicilan : 0;

        const targetInput = document.getElementById('nilai_cicilan') || document.getElementById('cicilan');
        if (targetInput) {
            targetInput.value = Math.round(nilai);
        }
    }
</script>
@endsection
