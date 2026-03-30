@php
$features = [
    [
        'title' => 'Keuangan',
        'items' => [
            'Manajemen pemasukan & pengeluaran',
            'Laporan keuangan otomatis',
            'Cash flow monitoring'
        ]
    ],
    [
        'title' => 'SDM',
        'items' => [
            'Data karyawan',
            'Absensi & kehadiran',
            'Manajemen jabatan'
        ]
    ],
    [
        'title' => 'Gudang',
        'items' => [
            'Manajemen stok',
            'Tracking barang masuk & keluar',
            'Notifikasi stok'
        ]
    ],
    [
        'title' => 'Penjualan',
        'items' => [
            'Transaksi penjualan',
            'Riwayat order',
            'Manajemen pelanggan'
        ]
    ],
    [
        'title' => 'Tracking',
        'items' => [
            'Status pesanan',
            'Monitoring proses',
            'Update real-time'
        ]
    ],
    [
        'title' => 'Laporan',
        'items' => [
            'Analitik bisnis',
            'Grafik data',
            'Export laporan'
        ]
    ],
];
@endphp

<section id="features" class="section-full-lg d-flex align-items-center py-5 bg-light">
  <div class="container text-center">

    <h2 class="fw-bold mb-5">Fitur Utama BizFlow ERP</h2>

    <div class="row g-4">

      @foreach ($features as $feature)
      <div class="col-md-4">

        <div class="p-4 border rounded h-100 shadow-sm feature-box">
          <h5 class="fw-bold mb-3">{{ $feature['title'] }}</h5>

          <ul class="list-unstyled text-start">
            @foreach ($feature['items'] as $item)
              <li>✔ {{ $item }}</li>
            @endforeach
          </ul>
        </div>

      </div>
      @endforeach

    </div>

  </div>
</section>