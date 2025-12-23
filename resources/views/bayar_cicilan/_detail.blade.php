<div>
  <h5 class="mb-3">Detail Pembayaran Cicilan</h5>

  <table class="table table-sm mb-3">
    <tr><th class="text-start">Kode Cicilan</th><td>{{ $item->Kode_cicilan }}</td></tr>
    <tr><th class="text-start">Kredit</th><td>{{ $item->Kode_kredit }}</td></tr>
    <tr><th class="text-start">Tanggal</th><td>{{ $item->Tgl_cicilan }}</td></tr>
    <tr><th class="text-start">Jumlah</th><td>Rp {{ number_format($item->Jumlah_cicilan ?? 0,0,',','.') }}</td></tr>
    <tr><th class="text-start">Cicilan Ke</th><td>{{ $item->Cicilan_ke ?? '-' }}</td></tr>
    <tr><th class="text-start">Sisa Ke</th><td>{{ $item->Cicilan_sisa_ke ?? '-' }}</td></tr>
    <tr><th class="text-start">Sisa Harga</th><td>Rp {{ number_format($item->Cicilan_sisa_harga ?? 0,0,',','.') }}</td></tr>
    <tr><th class="text-start">Total Hutang</th><td>Rp {{ number_format($totalHutang ?? 0,0,',','.') }}</td></tr>
    <tr><th class="text-start">Denda (terhitung)</th><td>Rp {{ number_format($computedDenda ?? 0,0,',','.') }} @if(isset($daysLate) && $daysLate > 0) <small class="text-muted">({{ $daysLate }} hari terlambat)</small> @endif</td></tr>
  </table>

  <h6 class="mt-4">Riwayat Pembayaran (Kredit: {{ $item->Kode_kredit }})</h6>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th class="text-end">Jumlah</th>
          <th class="text-center">Cicilan Ke</th>
          <th class="text-center">Sisa Harga</th>
        </tr>
      </thead>
      <tbody>
        @foreach($history as $hAri)
          <tr>
            <td>{{ $hAri->Tgl_cicilan ?? $hAri->created_at ?? '' }}</td>
            <td class="text-end">Rp {{ number_format($hAri->Jumlah_cicilan ?? 0,0,',','.') }}</td>
            <td class="text-center">{{ $hAri->Cicilan_ke ?? '' }}</td>
            <td class="text-center">Rp {{ number_format($hAri->Cicilan_sisa_harga ?? 0,0,',','.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
