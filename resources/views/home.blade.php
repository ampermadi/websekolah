<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Beranda</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    crossorigin="anonymous"
  />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
  />
  <style>
    .card-img-top.icon-small {
      height: 150px;
      object-fit: contain;
      padding: 20px;
      background: #f8f9fa;
    }
    .card-img-top {
      height: 150px;
      object-fit: cover;
    }
    .carousel-caption {
      background: rgba(0, 0, 0, 0.5);
      border-radius: 0.5rem;
      padding: 1rem;
    }
    .navbar-brand img {
      margin-right: 10px;
    }
    #offcanvasToggle {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 1050;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="/">
        <img src="img/logosmk4.png" alt="Logo SMK" width="50" height="50" />
        SMK N 4 Tasikmalaya
      </a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNavDropdown"
        aria-controls="navbarNavDropdown"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <div
        class="collapse navbar-collapse justify-content-end"
        id="navbarNavDropdown"
      >
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="/">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/profil">Profil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/ekskul">Ekstrakulikuler</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/jurusan">Jurusan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/galeri">Galeri</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div
    id="carouselExampleCaptions"
    class="carousel slide my-4"
    data-bs-ride="carousel"
  >
    <div class="carousel-indicators">
      <button
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide-to="0"
        class="active"
        aria-current="true"
        aria-label="Slide 1"
      ></button>
      <button
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide-to="1"
        aria-label="Slide 2"
      ></button>
      <button
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide-to="2"
        aria-label="Slide 3"
      ></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="img/smkn4.jpg" class="d-block w-100" alt="SMKN4" />
        <div class="carousel-caption d-none d-md-block">
          <h5>First slide label</h5>
          <p>Some representative placeholder content for the first slide.</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="img/tp1.jpg" class="d-block w-100" alt="TP1" />
        <div class="carousel-caption d-none d-md-block">
          <h5>Second slide label</h5>
          <p>Some representative placeholder content for the second slide.</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="img/hariguru.jpg" class="d-block w-100" alt="Hari Guru" />
        <div class="carousel-caption d-none d-md-block">
          <h5>Third slide label</h5>
          <p>Some representative placeholder content for the third slide.</p>
        </div>
      </div>
    </div>
    <button
      class="carousel-control-prev"
      type="button"
      data-bs-target="#carouselExampleCaptions"
      data-bs-slide="prev"
    >
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button
      class="carousel-control-next"
      type="button"
      data-bs-target="#carouselExampleCaptions"
      data-bs-slide="next"
    >
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <div class="container my-5 text-center">
    <h1>Ini adalah Halaman Web Sekolah</h1>
    <p>
      Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae
      voluptatem rem tenetur officia voluptate eos quo omnis repellendus sequi
      quas. Nostrum alias esse possimus tenetur quae atque vel odit commodi!
    </p>
  </div>

  <!-- Card Statistik Jumlah dengan Icon -->
  <div class="container my-5">
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col">
        <div class="card text-center border-primary h-100">
          <div class="card-body">
            <i class="bi bi-person-badge display-1 text-primary"></i>
            <h5 class="card-title mt-3">Jumlah Guru</h5>
            <p class="display-4 text-primary">100</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center border-success h-100">
          <div class="card-body">
            <i class="bi bi-people-fill display-1 text-success"></i>
            <h5 class="card-title mt-3">Jumlah Tenaga Kependidikan</h5>
            <p class="display-4 text-success">50</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center border-warning h-100">
          <div class="card-body">
            <i class="bi bi-mortarboard display-1 text-warning"></i>
            <h5 class="card-title mt-3">Jumlah Siswa</h5>
            <p class="display-4 text-warning">1200</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div
    class="offcanvas offcanvas-start"
    tabindex="-1"
    id="offcanvas"
    aria-labelledby="offcanvasLabel"
  >
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="offcanvasLabel">Jumlah Guru</h5>
      <button
        type="button"
        class="btn-close text-reset"
        data-bs-dismiss="offcanvas"
        aria-label="Close"
      ></button>
    </div>
    <div class="offcanvas-body">
      <h1>100</h1>
    </div>
  </div>

  <div class="container my-5">
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
      <div class="col">
        <div class="card h-100">
          <img src="img/kalender.png" class="card-img-top icon-small" alt="Kalender"/>
          <div class="card-body">
            <h5 class="card-title">Kalender Akademik</h5>
            <p class="card-text">
              Informasi kalender akademik untuk tahun ajaran ini.
            </p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100">
          <img src="img/map.png" class="card-img-top icon-small" alt="Lokasi Sekolah" />
          <div class="card-body">
            <h5 class="card-title">Lokasi Sekolah</h5>
            <p class="card-text">
              Peta lokasi SMK N 4 Tasikmalaya untuk memudahkan akses.
            </p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100">
          <img src="img/mesjid.png" class="card-img-top icon-small" alt="Masjid Sekolah" />
          <div class="card-body">
            <h5 class="card-title">Fasilitas Masjid</h5>
            <p class="card-text">
              Masjid sebagai tempat ibadah bagi seluruh civitas sekolah.
            </p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100">
          <img src="img/mesjid.png" class="card-img-top icon-small" alt="Masjid Sekolah" />
          <div class="card-body">
            <h5 class="card-title">Kegiatan Keagamaan</h5>
            <p class="card-text">
              Kegiatan keagamaan yang rutin diadakan di sekolah.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    crossorigin="anonymous"
  ></script>
</body>
</html>
