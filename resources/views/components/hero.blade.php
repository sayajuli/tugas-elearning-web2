@php
  $slides = [
    [
      'title' => 'BizFlow ERP',
      'desc' => 'Solusi terintegrasi untuk bisnis',
      'image' => 'img/slide1.jpg',
      'btn' => 'Mulai Sekarang'
    ],
    [
      'title' => 'Kelola Semua Modul',
      'desc' => 'Keuangan, SDM, Gudang dalam satu sistem',
      'image' => 'img/slide2.jpg',
      'btn' => 'Lihat Fitur',
      'link'  => '#features'
    ],
        [
      'title' => 'Efisiensi & Monitoring Real-Time',
      'desc' => 'Tingkatkan produktivitas bisnis dengan data akurat.',
      'image' => 'img/slide3.jpg',
      'btn' => 'Pelajari Lebih Lanjut',
      'link'  => '#benefits'
    ],
  ];
@endphp

<div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    @foreach ($slides as $index => $slide)

      <div class="carousel-item {{ $index == 0 ? 'active' : '' }} bg-cover"
        style="background-image: url('{{ asset($slide['image']) }}'); height: 100vh;">

        <div class="overlay"></div>

        <div class="carousel-caption d-flex flex-column justify-content-center h-100">
          <h1 class="fw-bold">{{ $slide['title'] }}</h1>
          <p>{{ $slide['desc'] }}</p>
          <a href={{ $slide['link'] ?? '#' }} class="btn btn-primary w-auto align-self-center">{{ $slide['btn'] }}</a>
        </div>
      </div>
    @endforeach
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>