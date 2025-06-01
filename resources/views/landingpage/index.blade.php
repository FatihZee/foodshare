<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Foodshare</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  {{-- <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon"> --}}

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('css/main.css') }}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Dewi
  * Template URL: https://bootstrapmade.com/dewi-free-multi-purpose-html-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1 class="sitename">FOODSHARE</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero">Home</a></li>
          <li><a href="#donasi">List Donasi</a></li>
          <li><a href="#article">Article</a></li>
          <li><a href="#rating">Rating</a></li>
          @if (Auth::check())
          <li class="dropdown"><a href="#"><span>{{ Auth::user()->name }}</span> <i
                class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              @if (Auth::user()->role === 'admin')
              <li><a href="{{ route('dashboard.admin') }}">Dashboard</a></li>
              @endif
              @if (Auth::user()->role === 'donatur')
              <li><a href="{{ route('dashboard.donatur') }}">Dashboard</a></li>
              @endif
              <li><a href="{{ route('donasi.create') }}">Donasi Makanan</a></li>
              <li><a href="{{ route('claims.create') }}">Claim Makanan</a></li>
              <li><a href="{{ route('wishlist.list') }}">Wishlist</a></li>
              <li><a href="{{ route('article.index') }}">Artikel</a></li>
              <li><a href="{{ route('logout') }}"
                  onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
              </li>
            </ul>
          </li>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
          </form>
          @else
          <li><a href="{{ route('login') }}" class="icon-link icon-link-hover"
              style="--bs-link-hover-color-rgb: 25, 135, 84;">Login</a></li>
          <li><a href="{{ route('sign-up') }}" class="icon-link icon-link-hover"
              style="--bs-link-hover-color-rgb: 25, 135, 84;">Sign-Up</a></li>
          @endif
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>

  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="{{ asset('img/Landinggpage2.jpg') }}" alt="" data-aos="fade-in">

      <div class="container d-flex flex-column align-items-center">
        <h2 data-aos="fade-up" data-aos-delay="100">Makanan
          Ini Tentang Kebaikan!</h2>
        <p data-aos="fade-up" data-aos-delay="200">Ubah makanan berlebih jadi kebaikan!
          Temukan atau bagikan makanan di kampus dengan mudah.</p>
        <!<div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
          <a href="#donasi" class="btn-get-started">Cari Makanan</a>
      </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
      <div class="container" id="donasi" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
            <h3>List Donasi</h3>

            <div class="row">
              @foreach ($donasi as $donation)
              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{ $donation->food_name }}</h6>
                  </div>
                  <div class="card-body">
                    <p><strong>Donatur:</strong> {{ $donation->donor_name }}</p>
                    <p><strong>Jumlah:</strong> {{ $donation->quantity }}</p>

                    @php
                    $kategoriMakanan = $kategori->where('id', $donation->category_id)->first();
                    @endphp

                    @if ($kategoriMakanan)
                    <p><strong>Jenis:</strong> {{ $kategoriMakanan->name ?? 'N/A' }}</p>
                    @endif

                    <p><strong>Lokasi:</strong> {{ $donation->location }}</p>
                    <p><strong>Kadaluwarsa:</strong> {{ $donation->expiration }}</p>

                    @auth
                    <!-- Jika user login -->
                    <form action="{{ route('claims.store') }}" method="POST">
                      @csrf
                      <input type="hidden" name="donation_id" value="{{ $donation->id }}">
                      <input type="hidden" name="status" value="pending">
                      <input type="hidden" name="claim_time" value="{{ now() }}">
                      <button type="submit" class="btn btn-success btn-block">Klaim Makanan</button>
                    </form>
                    @endauth

                    @guest
                    <!-- Jika guest (tidak login) -->
                    <a href="{{ route('claims.guest.form', $donation->id) }}" class="btn btn-warning btn-block">Klaim
                      Sebagai
                      Tamu</a>
                    @endguest
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section light-background">

      <main class="main">

        <!-- Stats Section -->
        <section id="stats" class="stats section light-background">

          <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

              <div class="col-lg-3 col-md-6">
                <div class="stats-item d-flex align-items-center w-100 h-100">
                  <i class="bi bi-emoji-smile color-blue flex-shrink-0"></i>
                  <div>
                    <span data-purecounter-start="0" data-purecounter-end="{{ $JumlahDonasi }}"
                      data-purecounter-duration="1" class="purecounter"></span>
                    <p>Jumlah donasi</p>
                  </div>
                </div>
              </div><!-- End Stats Item -->

              <div class="col-lg-3 col-md-6">
                <div class="stats-item d-flex align-items-center w-100 h-100">
                  <i class="bi bi-journal-richtext color-orange flex-shrink-0"></i>
                  <div>
                    <span data-purecounter-start="0" data-purecounter-end="{{ $Makanan }}" data-purecounter-duration="1"
                      class="purecounter"></span>
                    <p>Maknan Tersedia</p>
                  </div>
                </div>
              </div><!-- End Stats Item -->

              <div class="col-lg-3 col-md-6">
                <div class="stats-item d-flex align-items-center w-100 h-100">
                  <i class="bi bi-headset color-green flex-shrink-0"></i>
                  <div>
                    <span data-purecounter-start="0" data-purecounter-end="{{ $claim }}" data-purecounter-duration="1"
                      class="purecounter"></span>
                    <p>Penemrima Makanan</p>
                  </div>
                </div>
              </div><!-- End Stats Item -->

              <div class="col-lg-3 col-md-6">
                <div class="stats-item d-flex align-items-center w-100 h-100">
                  <i class="bi bi-people color-pink flex-shrink-0"></i>
                  <div>
                    <span data-purecounter-start="0" data-purecounter-end="{{ $kategorii }}"
                      data-purecounter-duration="1" class="purecounter"></span>
                    <p>Jenis Makanan</p>
                  </div>
                </div>
              </div><!-- End Stats Item -->

            </div>
          </div>

        </section><!-- /Stats Section -->

        <!-- Services Section -->

        <section id="article" class="services section">

          <!-- Section Title -->
          <div class="container section-title" data-aos="fade-up">
            <p>Article<br></p>
            <!-- Daftar Artikel -->
            <div class="row">
              @forelse ($articles as $article)
              <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                  <div class="card-wrapper">
                    <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" alt="Image">
                    <div class="card-body d-flex flex-column">
                      <h5 class="card-title">{{ $article->title }}</h5>
                    </div>
                  </div>
                </div>
              </div>
              @empty
              <div class="col-12 text-center py-4">
                <p class="text-muted">No articles available.</p>
              </div>
              @endforelse
              <h2></h2>
            </div><!-- End Section Title -->

        </section>

        <!-- Contact Section -->
        <section id="rating" class="contact section">

          <!-- Section Title -->
          <div class="container section-title" data-aos="fade-up">
            <p>Reviews</p>
          </div><!-- End Section Title -->

          <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
              <div class="col-lg-6">
                {{-- Rating Cards --}}
                @foreach ($ratings as $rating)
                <div class="card mb-3">
                  <div class="card-body">
                    <h5 class="card-title">{{ $rating->user->name ?? 'Anonymous' }}</h5>
                    <span class="card-text">{{ $rating->comment }}</span>
                    <div class="stars">
                      @for ($i = 0; $i < $rating->rating; $i++)
                        <i class="bi bi-star-fill star-orange"></i>
                        @endfor
                        @for ($i = $rating->rating; $i < 5; $i++) <i class="bi bi-star star-grey"></i>
                          @endfor
                    </div>
                  </div>
                </div>
                @endforeach
                {{-- End Rating Cards --}}
              </div>

              <div class="col-lg-6">
                <form class="user" action="{{ route(name: 'app_rating.store') }}" method="POST" class="php-email-form"
                  data-aos="fade-up" data-aos-delay="500">
                  @csrf

                  <div class="row gy-4">
                    <div class="col-md-12">
                      <textarea dusk= "comment" id="comment" class="form-control" name="comment" rows="4" placeholder="Your Comment"
                        required></textarea>
                    </div>

                    <div class="col-md-12">
                      <select dusk= "rating" id="rating" name="rating" class="form-control" required>
                        <option value="">Select Rating</option>
                        <option value="5">★★★★★</option>
                        <option value="4">★★★★</option>
                        <option value="3">★★★</option>
                        <option value="2">★★</option>
                        <option value="1">★</option>
                      </select>
                    </div>
                  </div>
                  <button class="btn btn-primary btn-user"
                    style="margin-top: 1rem; width: 100%; background-color: #ff4a17" type="submit">Send
                    Message</button>
                </form>
              </div>
            </div>
          </div>

          <!-- End Contact Form -->

          </div>

          </div>

        </section><!-- /Contact Section -->

      </main>

      <footer id="footer" class="footer dark-background">

        <div class="container footer-top">
          <div class="row gy-4">
            <div class="col-lg-4 col-md-6 footer-about">
              <a href="index.html" class="logo d-flex align-items-center">
                <span class="sitename">FOODSHARE</span>
              </a>
              <div class="footer-contact pt-3">
                <p>KELOMPOK 362</p>
                <p>Bojongsoang, Bandung</p>
                <p><strong>Email:</strong> <span>klp362@gmail.com</span></p>
              </div>
              <div class="social-links d-flex mt-4">
                <a href=""><i class="bi bi-twitter-x"></i></a>
                <a href=""><i class="bi bi-facebook"></i></a>
                <a href=""><i class="bi bi-instagram"></i></a>
                <a href=""><i class="bi bi-linkedin"></i></a>
              </div>
            </div>

            <div class="container copyright text-center mt-4">
              <p>© <span>Copyright</span></p>
              <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you've purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed by <a
                  href=“https://themewagon.com>ThemeWagon </div> </div> </footer> <!-- Scroll Top -->
                  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
                      class="bi bi-arrow-up-short"></i></a>

                  <!-- Preloader -->
                  <div id="preloader"></div>

                  <!-- Vendor JS Files -->
                  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
                  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>
                  <script src="{{ asset('vendor/aos/aos.js') }}"></script>
                  <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>
                  <script src="{{ asset('vendor/purecounter/purecounter_vanilla.js') }}"></script>
                  <script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>
                  <script src="{{ asset('vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
                  <script src="{{ asset('vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>

                  <!-- Main JS File -->
                  <script src="{{ asset('js/main.js') }}"></script>

</body>

</html>