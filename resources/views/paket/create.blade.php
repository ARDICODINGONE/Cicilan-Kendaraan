@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Tambah Paket Kredit</h5>
                <small class="text-muted">Buat paket kredit baru</small>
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

            <form action="{{ route('paket.store') }}" method="POST">
                @csrf
                <div class="row gx-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Paket</label>
                        <input name="Kode_paket" type="text" value="{{ $kodeBaru }}" readonly class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobil</label>
                        <select name="Kode_mobil" id="mobil" class="form-control" required>
                            <option value="">-- Pilih Mobil --</option>
                            @foreach ($mobils as $mAri)
                                <option value="{{ $mAri->Kode_mobil }}">{{ $mAri->Kode_mobil }} - {{ $mAri->Merk }} {{ $mAri->Tipe }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Mobil</label>
                        <input type="number" id="harga" name="Harga_paket" class="form-control" readonly required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Uang Muka</label>
                        <input type="number" name="Uang_muka" id="dp" class="form-control">
                        <div id="dp_help" class="form-text">Minimal 10% dari harga mobil.</div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jumlah Cicilan</label>
                        <input type="number" name="Paket_jumlah_cicilan" id="cicilan" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Bunga (%)</label>
                        <input type="number" name="Bunga" id="bunga" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nilai Cicilan</label>
                        <input type="number" name="Nilai_cicilan" id="nilai_cicilan" class="form-control" readonly>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('paket.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function(){
        const mobilSelect = document.getElementById('mobil');
        const hargaInput = document.getElementById('harga');
        const dpInput = document.getElementById('dp');
        const dpHelp = document.getElementById('dp_help');

        async function fillHargaAndDp(kode){
            if(!kode){
                hargaInput.value = '';
                dpInput.value = '';
                dpInput.min = '';
                dpHelp.textContent = 'Minimal 10% dari harga mobil.';
                hitungCicilan();
                return;
            }

            try{
                const res = await fetch('/mobil/harga/' + kode);
                const data = await res.json();
                const harga = parseFloat(data.harga) || 0;
                hargaInput.value = harga;

                const minDp = Math.ceil(harga * 0.10);
                dpInput.min = minDp;

                const currentDp = parseFloat(dpInput.value) || 0;
                if(!dpInput.value || currentDp < minDp){
                    dpInput.value = minDp;
                }

                dpHelp.textContent = 'Minimal 10% dari harga mobil: Rp ' + minDp.toLocaleString('id-ID');
                hitungCicilan();
            }catch(e){ hargaInput.value = ''; }
        }

        mobilSelect?.addEventListener('change', function(){ fillHargaAndDp(this.value); });
        if(mobilSelect && mobilSelect.value){ fillHargaAndDp(mobilSelect.value); }
    })();

    function hitungCicilan(){
        let harga = parseFloat(document.getElementById('harga').value) || 0;
        let dp = parseFloat(document.getElementById('dp').value) || 0;
        let bunga = parseFloat(document.getElementById('bunga').value) || 0;
        let cicilan = parseFloat(document.getElementById('cicilan').value) || 1;

        let pokok = harga - dp;
        let totalBunga = pokok * (bunga / 100);
        let totalBayar = pokok + totalBunga;
        let nilai = totalBayar / cicilan;

        document.getElementById('nilai_cicilan').value = Math.round(nilai);
    }

    ['dp','bunga','cicilan'].forEach(id => document.getElementById(id)?.addEventListener('input', hitungCicilan));
</script>

@endsection
