@php
$benefits = [
    [
        'icon' => '⚡',
        'title' => 'Efisiensi Operasional',
        'desc' => 'Mengurangi pekerjaan manual dan mempercepat proses bisnis'
    ],
    [
        'icon' => '📊',
        'title' => 'Data Real-time',
        'desc' => 'Akses data secara langsung untuk pengambilan keputusan'
    ],
    [
        'icon' => '🔗',
        'title' => 'Sistem Terintegrasi',
        'desc' => 'Semua modul terhubung dalam satu platform'
    ],
    [
        'icon' => '🔒',
        'title' => 'Keamanan Data',
        'desc' => 'Data bisnis aman dan terproteksi'
    ],
    [
        'icon' => '📈',
        'title' => 'Meningkatkan Produktivitas',
        'desc' => 'Membantu tim bekerja lebih efektif'
    ],
    [
        'icon' => '⚙️',
        'title' => 'Mudah Digunakan',
        'desc' => 'Interface sederhana dan user-friendly'
    ],
];
@endphp

<section id="benefits" class="section-full-lg d-flex align-items-center py-5">
  <div class="container text-center">

    <h2 class="fw-bold mb-3">Kenapa Memilih BizFlow ERP?</h2>
    <p class="text-muted mb-5">Solusi terbaik untuk mengelola bisnis secara efisien</p>

    <div class="row g-4">

      @foreach ($benefits as $item)
      <div class="col-md-4">

        <div class="p-4 border rounded h-100 shadow-sm">
          <div class="fs-1 mb-3">{{ $item['icon'] }}</div>

          <h5 class="fw-bold">{{ $item['title'] }}</h5>
          <p class="text-muted">{{ $item['desc'] }}</p>
        </div>

      </div>
      @endforeach

    </div>

  </div>
</section>