@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
  <div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between">
      <div>
        <h5 class="mb-0">Tambah Pembayaran Cicilan</h5>
        <small class="text-muted">Form pembayaran cicilan</small>
      </div>
      <a href="{{ route('bayar_cicilan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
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

      @if(session('success'))
        <div class="alert alert-success">
          {{ session('success') }}
          @if(session('lunas'))
            <div class="mt-2 fw-bold text-success">Status: Lunas</div>
          @endif
        </div>
      @endif

      <form action="{{ route('bayar_cicilan.store') }}" method="POST">
        @csrf
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Kode Cicilan</label>
            <input readonly name="Kode_cicilan" value="{{ $kodecicilan }}" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Kredit</label>
            @php $preselect = session('selected_kode_kredit'); @endphp
            @if($preselect)
              @php $selectedObjAri = $kredits->firstWhere('Kode_kredit', $preselect); @endphp
              <input type="text" readonly class="form-control" value="{{ $selectedObjAri ? ($selectedObjAri->Kode_kredit . ' - ' . optional($selectedObjAri->pembeli)->Nama_pembeli) : $preselect }}">
              <input type="hidden" name="Kode_kredit" value="{{ $preselect }}">
              <small class="form-text text-muted">Kredit sudah terpilih (tidak dapat diubah).</small>
            @else
              <select required name="Kode_kredit" id="kredit_select" class="form-control">
                <option value="">-- Pilih Kredit --</option>
                @foreach($kredits as $kAri)
                  @php $isLunasAri = $kAri->is_lunas ?? false; @endphp
                  <option value="{{ $kAri->Kode_kredit }}" {{ $isLunasAri ? 'disabled' : '' }}>{{ $kAri->Kode_kredit }} - {{ optional($kAri->pembeli)->Nama_pembeli ?? '' }}{{ $isLunasAri ? ' (Lunas)' : '' }}</option>
                @endforeach
              </select>
            @endif
          </div>

          <div class="col-md-6">
            <label class="form-label">Tanggal</label>
            <input required type="date" id="Tgl_cicilan" name="Tgl_cicilan" class="form-control" value="{{ old('Tgl_cicilan', date('Y-m-d')) }}" readonly>
            <div id="due_warning" class="mt-2" style="display:none"></div>
          </div>

          <div class="col-md-6">
            <label class="form-label">Jumlah</label>
            <input type="text" id="Jumlah_display" class="form-control" readonly placeholder="-">
            <input type="hidden" id="Jumlah_cicilan" name="Jumlah_cicilan" value="{{ old('Jumlah_cicilan') }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Denda (Rp)</label>
            <input type="text" id="Denda_display" class="form-control" readonly placeholder="Tidak ada denda" value="{{ old('Denda') ? 'Rp ' . number_format(old('Denda'),0,',','.') : '' }}">
            <input type="hidden" id="Denda_input" name="Denda" value="{{ old('Denda', 0) }}">
            <small class="form-text text-muted">Tambahkan denda (jika ada). Denda tidak mengurangi sisa hutang pokok.</small>
          </div>

          <div class="col-md-6">
            <label class="form-label">Cicilan Ke</label>
            <input type="number" id="Cicilan_ke" name="Cicilan_ke" class="form-control" value="{{ old('Cicilan_ke') }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Sisa Ke</label>
            <input type="number" id="Cicilan_sisa_ke" name="Cicilan_sisa_ke" class="form-control" value="{{ old('Cicilan_sisa_ke') }}" readonly>
          </div>

          <div class="col-12">
            <label class="form-label">Sisa Harga</label>
            <input type="text" id="Cicilan_sisa_harga_display" class="form-control" readonly placeholder="-">
            <input type="hidden" id="Cicilan_sisa_harga" name="Cicilan_sisa_harga" value="{{ session('sisa_after', old('Cicilan_sisa_harga')) }}">
          </div>

          <div class="col-12 text-end">
            <a href="{{ route('bayar_cicilan.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
// flashed values from server
const flashedSisa = @json(session('sisa_after'));
const flashedSelected = @json(session('selected_kode_kredit'));
const flashedSisaBefore = @json(session('sisa_before'));
document.addEventListener('DOMContentLoaded', function () {
    const kreditSelect = document.getElementById('kredit_select');
    const cicilanKe = document.getElementById('Cicilan_ke');
    const cicilanSisaKe = document.getElementById('Cicilan_sisa_ke');
    const cicilanSisaHargaHidden = document.getElementById('Cicilan_sisa_harga');
    const cicilanSisaHargaDisplay = document.getElementById('Cicilan_sisa_harga_display');
    const jumlahHidden = document.getElementById('Jumlah_cicilan');
    const jumlahDisplay = document.getElementById('Jumlah_display');
    const dendaInput = document.getElementById('Denda_input');
    const dendaDisplay = document.getElementById('Denda_display');
    const tglInput = document.getElementById('Tgl_cicilan');
    let baseJumlah = 0; // per-installment amount
    let baseSisaHarga = 0; // sisa before payment
    let expectedDueDate = null;
    let perDayDenda = 0;


    function fetchAndPopulate(kode) {
      if (! kode) return;
      fetch('/kredit/next-cicilan/' + encodeURIComponent(kode))
        .then(function (res) { return res.json(); })
        .then(function (data) {
            // set cicilan ke controls: treat Cicilan_ke as number of installments to pay now
            if (data.sisa_ke !== undefined && cicilanSisaKe) {
              cicilanSisaKe.value = data.sisa_ke;
            }
            if (cicilanKe && data.sisa_ke !== undefined) {
              cicilanKe.min = 1;
              cicilanKe.max = Math.max(1, data.sisa_ke);
              cicilanKe.value = 1;
            }
            if (data.sisa_harga !== undefined) {
              baseSisaHarga = Number(data.sisa_harga) || 0;
              if (cicilanSisaHargaHidden) cicilanSisaHargaHidden.value = baseSisaHarga;
              if (cicilanSisaHargaDisplay) cicilanSisaHargaDisplay.value = 'Rp ' + baseSisaHarga.toLocaleString('id-ID');
            }
            if (data.jumlah !== undefined) {
              baseJumlah = Number(data.jumlah) || 0;
              // default 1 installment
              const initialCount = 1;
              if (jumlahHidden) jumlahHidden.value = baseJumlah * initialCount;
              // determine initial denda safely (prefer server value if numeric)
              let initialDenda = 0;
              if (data.denda !== undefined && isFinite(Number(data.denda))) {
                initialDenda = Number(data.denda);
              } else if (dendaInput && isFinite(Number(dendaInput.value))) {
                initialDenda = Number(dendaInput.value);
              }
              initialDenda = Math.max(0, Math.round(initialDenda));
              if (dendaInput) dendaInput.value = initialDenda;
              if (dendaDisplay) dendaDisplay.value = initialDenda ? ('Rp ' + Number(initialDenda).toLocaleString('id-ID')) : '';
              // store expected due date and per-day denda from server if provided
              if (data.expected_due_date) expectedDueDate = data.expected_due_date;
              if (data.per_day_denda) perDayDenda = Number(data.per_day_denda) || 0;
              // show due warning if expected due date is in the past (compared to today)
              if (data.expected_due_date) {
                try {
                  const due = new Date(data.expected_due_date + 'T00:00:00');
                  const today = new Date();
                  today.setHours(0,0,0,0);
                  if (today > due) {
                    showDueWarning(true, 'Telah jatuh tempo (jatuh tempo: ' + data.expected_due_date + ')');
                  } else {
                    showDueWarning(false);
                  }
                } catch (e) {
                  console.error('Failed to evaluate due date', e);
                }
              }
              if (jumlahDisplay) jumlahDisplay.value = 'Rp ' + Number(baseJumlah * initialCount + initialDenda).toLocaleString('id-ID');
              // update sisa display after paying initialCount
              if (cicilanSisaHargaHidden) cicilanSisaHargaHidden.value = Math.max(0, baseSisaHarga - (baseJumlah * initialCount));
              if (cicilanSisaHargaDisplay) cicilanSisaHargaDisplay.value = 'Rp ' + Math.max(0, baseSisaHarga - (baseJumlah * initialCount)).toLocaleString('id-ID');
            }
          })
        .catch(function (err) {
          console.error('Error fetching next cicilan:', err);
        });
    }

    // If there's a flashed selected kredit, fetch its details directly.
    if (flashedSelected) {
      fetchAndPopulate(flashedSelected);
      if (flashedSisa !== null) {
        if (cicilanSisaHargaHidden) cicilanSisaHargaHidden.value = flashedSisa;
        if (cicilanSisaHargaDisplay) cicilanSisaHargaDisplay.value = 'Rp ' + Number(flashedSisa).toLocaleString('id-ID');
      }
    } else if (kreditSelect && kreditSelect.value) {
      fetchAndPopulate(kreditSelect.value);
    }

    if (kreditSelect) {
      kreditSelect.addEventListener('change', function () {
        const kode = this.value;
        if (! kode) {
          if (cicilanKe) cicilanKe.value = '';
          if (cicilanSisaKe) cicilanSisaKe.value = '';
          if (cicilanSisaHargaHidden) cicilanSisaHargaHidden.value = '';
          if (cicilanSisaHargaDisplay) cicilanSisaHargaDisplay.value = '';
          if (jumlahHidden) jumlahHidden.value = '';
          if (jumlahDisplay) jumlahDisplay.value = '';
          baseJumlah = 0;
          baseSisaHarga = 0;
          return;
        }

        if (flashedSelected && flashedSelected === kode && flashedSisa !== null) {
          if (cicilanSisaHargaHidden) cicilanSisaHargaHidden.value = flashedSisa;
          if (cicilanSisaHargaDisplay) cicilanSisaHargaDisplay.value = 'Rp ' + Number(flashedSisa).toLocaleString('id-ID');
        }

        fetchAndPopulate(kode);
      });
    }

    // when user selects a payment date, auto-calc denda if date > expected due date
    if (tglInput) {
      tglInput.addEventListener('change', function () {
        const val = this.value;
        if (! val) return;
        if (! expectedDueDate || ! perDayDenda) return;
        try {
          const payDate = new Date(val + 'T00:00:00');
          const dueDate = new Date(expectedDueDate + 'T00:00:00');
          let daysLate = 0;
          if (payDate > dueDate) {
            const diffMs = payDate - dueDate;
            daysLate = Math.floor(diffMs / (1000 * 60 * 60 * 24));
          }
          const computedDenda = Math.max(0, Math.round(daysLate * perDayDenda));
          if (dendaInput) dendaInput.value = computedDenda;
          if (dendaDisplay) dendaDisplay.value = computedDenda ? ('Rp ' + Number(computedDenda).toLocaleString('id-ID')) : '';
          // update displayed total
          const numericJumlah = Number(jumlahHidden?.value || 0);
          if (jumlahDisplay) jumlahDisplay.value = 'Rp ' + Number(numericJumlah + computedDenda).toLocaleString('id-ID');
          // show/hide due-warning based on daysLate
          if (daysLate > 0) {
            showDueWarning(true, 'Telah jatuh tempo (terlambat ' + daysLate + ' hari)');
          } else {
            showDueWarning(false);
          }
        } catch (e) {
          console.error('Failed to compute denda from dates', e);
        }
      });
    }

    function showDueWarning(show, message) {
      const el = document.getElementById('due_warning');
      if (! el) return;
      if (show) {
        el.style.display = '';
        el.className = 'alert alert-danger';
        el.textContent = message || 'Telah jatuh tempo';
      } else {
        el.style.display = 'none';
        el.textContent = '';
        el.className = '';
      }
    }

    // when user changes how many installments to pay (Cicilan_ke), update Jumlah and Sisa Harga
    if (cicilanKe) {
      cicilanKe.addEventListener('input', function () {
        let count = parseInt(this.value) || 1;
        const max = parseInt(this.max) || 1;
        if (count < 1) count = 1;
        if (count > max) count = max;
        this.value = count;

        const newJumlah = Math.round((baseJumlah || 0) * count);
        let dendaNow = 0;
        if (dendaInput && isFinite(Number(dendaInput.value))) {
          dendaNow = Math.max(0, Math.round(Number(dendaInput.value)));
        }
        if (jumlahHidden) jumlahHidden.value = newJumlah;
        if (jumlahDisplay) jumlahDisplay.value = 'Rp ' + Number(newJumlah + dendaNow).toLocaleString('id-ID');

        const newSisa = Math.max(0, (baseSisaHarga || 0) - newJumlah);
        if (cicilanSisaHargaHidden) cicilanSisaHargaHidden.value = newSisa;
        if (cicilanSisaHargaDisplay) cicilanSisaHargaDisplay.value = 'Rp ' + Number(newSisa).toLocaleString('id-ID');
      });
    }

    // Denda is computed only by code (from server or date); not editable by user
  });
</script>
@endpush

@endsection
