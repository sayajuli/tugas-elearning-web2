@php
  $menus = [
    ['name' => 'Home', 'link' => '#'],
    ['name' => 'About', 'link' => '#about'],
    ['name' => 'Features', 'link' => '#features'],
    ['name' => 'Benefits', 'link' => '#benefits'],
    ['name' => 'Contact', 'link' => '#contact'],
  ];
@endphp

<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
  <div class="container">

    <a class="navbar-brand" href="#">
      <img src="{{ asset('img/fix-logo.png') }}" height="40">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="offcanvas offcanvas-end" id="offcanvasNavbar">
      <div class="offcanvas-header">
        <img src="{{ asset('img/fix-logo.png') }}" height="40">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
      </div>

      <div class="offcanvas-body">
        <ul class="navbar-nav ms-auto gap-1 gap-lg-2">

          @foreach ($menus as $menu)
            <li class="nav-item">
              <a class="nav-link" href="{{ $menu['link'] }}">
                {{ $menu['name'] }}
              </a>
            </li>
          @endforeach

        </ul>
      </div>
    </div>

  </div>
</nav>