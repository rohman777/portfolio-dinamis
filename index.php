<?php 
session_start();
require_once 'config/database.php';

// Mengambil data proyek dari database
$query = mysqli_query($conn, "SELECT * FROM projects");
?>

<!DOCTYPE html>
<html lang="en">
  <!-- Struktur HEAD -->
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />

    <!-- Link AOS untuk animasi -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- My CSS -->
    <link rel="stylesheet" href="assets/css/style.css" />

    <title>My Portfolio | Sofai Rohman</title>
  </head>

  <!-- Struktur BODY -->
  <body id="home">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow fixed-top">
      <div class="container">
        <a class="navbar-brand" href="#">SOFAI ROHMAN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <!-- Navigasi -->
          <div class="navbar-nav ms-auto">
            <a class="nav-link active" aria-current="page" href="#home">Home</a>
            <a class="nav-link" href="#about">About</a>
            <a class="nav-link" href="#project">Project</a>
            <a class="nav-link" href="#contact">Contact</a>

              <?php 
              // Cek apakah yang sedang melihat adalah ADMIN yang sudah login
              if (isset($_SESSION['login'])) : 
              ?>
                  <a href="admin/dashboard_admin.php" class="btn btn-warning ms-2">Dashboard Admin</a>

              <?php 
              // Cek apakah yang sedang melihat adalah USER biasa yang sudah login
              elseif (isset($_SESSION['user_login'])) : 
              ?>
                  <span class="nav-link text-white fw-bold">Halo, <?= $_SESSION['user_nama']; ?></span>
                  <a href="users/logout_users.php" class="btn btn-outline-light ms-2">Logout</a>

              <?php else : ?>
                  <a href="pilih_login.php" class="btn btn-light ms-2">Login</a>
              <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
    <!-- Akhir Navbar -->

    <!-- Header -->
    <section class="header text-center text-white">
      <img src="assets/img/Foto.jpeg" alt="Sofai Rohman" width="200" class="rounded-circle img-thumbnail" />
      <h1 class="">Sofai Rohman</h1>
      <p class="lead">Mahasiswa | Teknik Informatika</p>
      <!-- Untuk Gelombang -->
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
        <path
          fill="#ffffff"
          fill-opacity="1"
          d="M0,96L48,117.3C96,139,192,181,288,181.3C384,181,480,139,576,117.3C672,96,768,96,864,117.3C960,139,1056,181,1152,181.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"
        ></path>
      </svg>
    </section>
    <!-- Akhir Header -->

    <!-- About -->
    <section id="about">
      <div class="container">
        <!-- row sebagai baris -->
        <div class="row text-center mb-3">
          <!-- col sebagai kolom -->
          <div class="col">
            <h2>About Me</h2>
          </div>
        </div>

        <!-- row sebagai baris -->
        <div class="row justify-content-center fs-5 text-center">
          <!-- col sebagai kolom -->
          <div class="col-md-4" data-aos="fade-right" >
            <p>
              Saya adalah seorang mahasiswa Teknik Informatika yang memiliki antusiasme besar terhadap cara teknologi dapat memecahkan masalah di dunia nyata.
              Bagi saya, coding bukan hanya sekadar menulis baris perintah, tetapi merupakan seni dalam merancang sistem yang logis dan efisien. 
              Saya memiliki ketertarikan mendalam pada proses problem-solving, mulai dari menganalisis kebutuhan hingga mengimplementasikan 
              solusi perangkat lunak yang fungsional dan scalable.
            </p>
          </div>
          <div class="col-md-4" data-aos="fade-left" data-aos-delay="400">
            <p>
              Saat ini, saya sedang aktif memperdalam pemahaman saya dalam Pengembangan Web. 
              Di luar jam kuliah, saya senang mengasah keterampilan saya. 
              Saya adalah seorang pembelajar yang selalu mencari tantangan baru untuk bertumbuh dan mempersiapkan diri untuk berkontribusi di industri teknologi.
            </p>
          </div>
        </div>
      </div>
      <!-- Untuk Gelombang -->
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" class="gemobang">
        <path
          fill="#10367D"
          fill-opacity="1"
          d="M0,96L48,117.3C96,139,192,181,288,181.3C384,181,480,139,576,117.3C672,96,768,96,864,117.3C960,139,1056,181,1152,181.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"
        ></path>
      </svg>
    </section>
    <!-- Akhir About -->

    <!-- Project -->
   <section id="project">
  <div class="container">
    <div class="row text-center mb-3">
      <div class="col text-white">
        <h2>My Project</h2>
      </div>
    </div>

    <div class="row justify-content-center"> 
      <?php
      $query = mysqli_query($conn, "SELECT * FROM projects");
      while ($row = mysqli_fetch_assoc($query)) {
      ?>
    <div class="col-md-4 mb-3">
          <div class="card" data-aos="flip-up">
              <img src="assets/img/Project/<?php echo $row['gambar']; ?>" class="card-img-top" alt="Project">
             <div class="card-body text-center">
                <h5 class="card-title"><?php echo $row['judul']; ?></h5>
                <p class="card-text"><?php echo substr($row['deskripsi'], 0, 50); ?>...</p>
                
                <?php 
                // Tombol ini HANYA muncul jika yang login BUKAN Admin
                if (!isset($_SESSION['login'])) : 
                ?>
                    <a href="detail_project.php?id=<?= $row['id']; ?>" class="btn btn-primary w-100 mt-2">Selengkapnya</a>
                <?php endif; ?>
            </div>
          </div>
        </div>
      <?php 
      } 
      ?>
    </div> 
  </div>
  <!-- Untuk Gelombang -->
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
        <path
          fill="#ffffff"
          fill-opacity="1"
          d="M0,96L48,117.3C96,139,192,181,288,181.3C384,181,480,139,576,117.3C672,96,768,96,864,117.3C960,139,1056,181,1152,181.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"
        ></path>
      </svg>
</section>
 <!-- Akhir Project -->

    <!-- Contact -->
    <section id="contact">
      <div class="container">
        <div class="row text-center mb-3">
          <div class="col">
            <h2>Contact Me</h2>
          </div>
        </div>
        <div class="row justify-content-center">
          <div class="col-md-6 text-center">
            
            <?php if (isset($_SESSION['user_login'])) : ?>
                <div class="alert alert-success alert-dismissible fade show d-none my-alert" role="alert">
                  <strong>TERIMAKASIH!</strong> Pesan Anda sudah terkirim.
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                <form name="portfolio-contact-form" method="POST">
                  <div class="mb-3 text-start">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="nama" value="<?= $_SESSION['user_nama']; ?>" readonly />
                  </div>

                  <div class="mb-3 text-start">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= $_SESSION['user_email'] ?? ''; ?>" readonly />
                  </div>

                  <div class="mb-3 text-start">
                    <label for="pesan" class="form-label">Pesan</label>
                    <textarea class="form-control" id="pesan" rows="3" name="pesan" required></textarea>
                  </div>
                  
                  <button type="submit" class="btn btn-success btn-kirim">Kirim</button>
                  <button class="btn btn-success btn-loading d-none" type="button" disabled>
                    <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                    Loading...
                  </button>
                </form>

            <?php elseif (isset($_SESSION['login'])) : ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Anda sedang login sebagai <strong>Admin</strong>. 
                    Halaman kontak disembunyikan untuk mode administrasi.
                </div>

            <?php else : ?>
                <div class="alert alert-warning">
                    Silakan <a href="pilih_login.php" class="btn btn-sm btn-primary">Login</a> untuk mengirimkan pesan kepada saya.
                </div>
            <?php endif; ?>

          </div>
        </div>
      </div>

      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320 ">
        <path
          fill="#0d6efd"
          fill-opacity="1"
          d="M0,160L48,149.3C96,139,192,117,288,128C384,139,480,181,576,213.3C672,245,768,267,864,256C960,245,1056,203,1152,186.7C1248,171,1344,181,1392,186.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"
        ></path>
      </svg>
    </section>
    <!-- Akhir Contact -->

    <!-- Footer -->
    <footer class="bg-primary text-white text-center pb-5">
      <p>Created with <i class="bi bi-heart-fill text-danger"></i> by <a href="https://www.instagram.com/mbah_man45/" target="_blank" class="text-white fw-bold">Sofai Rohman</a></p>
    </footer>
    <!-- Akhir Footer -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
   <!-- JavaScript untuk animasinya -->
   <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
   <script>
     AOS.init({
       once: true, //agar animasi berjalan 1x saja pada awal
       duration: 2000, //untuk durasi default
     });
   </script>
   
   <!-- JavaScript untuk Form Contact -->
   <script src="assets/js/script.js"></script>
  </body>
</html>
