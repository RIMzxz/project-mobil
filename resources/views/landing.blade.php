<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Showroom Mobil - Temukan Mobil Impian Anda</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            padding-top: 56px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            text-align: center;
        }

        .card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            font-size: 3rem;
            color: #007bff;
            margin-bottom: 20px;
        }

        .btn-custom {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-custom:hover {
            background: linear-gradient(45deg, #0056b3, #003d82);
            color: white;
            transform: translateY(-2px);
        }

        .footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }

        .car-image {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-car me-2"></i>Showroom Mobil
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cars">Mobil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light ms-2" href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i> Daftar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Temukan Mobil Impian Anda</h1>
            <p class="lead mb-4">Koleksi mobil terbaik dengan harga kompetitif dan kualitas terjamin. Lebih dari 100+
                mobil siap untuk Anda miliki.</p>
            <div class="mt-5">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-custom btn-lg">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-custom btn-lg me-3">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Mengapa Memilih Kami?</h2>
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="p-4">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Garansi Terjamin</h4>
                        <p>Semua mobil mendapatkan garansi resmi dari dealer untuk ketenangan Anda.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="p-4">
                        <div class="feature-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4>Pemeriksaan Ketat</h4>
                        <p>Setiap mobil melalui 150+ poin pemeriksaan sebelum dijual kepada Anda.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="p-4">
                        <div class="feature-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4>Proses Mudah</h4>
                        <p>Proses pembelian yang cepat dan mudah dengan dukungan finansial.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cars Section -->
    <section id="cars" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Mobil Terbaru</h2>
            <div class="row">
                @php
                    // Contoh data mobil statis untuk landing page
                    $sampleCars = [
                        ['merk' => 'Toyota', 'model' => 'Avanza', 'tahun' => 2022, 'warna' => 'Putih', 'harga' => 250000000, 'bahan_bakar' => 'Bensin'],
                        ['merk' => 'Honda', 'model' => 'Civic', 'tahun' => 2021, 'warna' => 'Hitam', 'harga' => 450000000, 'bahan_bakar' => 'Bensin'],
                        ['merk' => 'Mitsubishi', 'model' => 'Pajero Sport', 'tahun' => 2020, 'warna' => 'Silver', 'harga' => 650000000, 'bahan_bakar' => 'Solar'],
                        ['merk' => 'Toyota', 'model' => 'Fortuner', 'tahun' => 2023, 'warna' => 'Hitam', 'harga' => 750000000, 'bahan_bakar' => 'Solar'],
                    ];
                @endphp

                @foreach($sampleCars as $car)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100">
                            <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                                class="card-img-top car-image" alt="{{ $car['merk'] }} {{ $car['model'] }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $car['merk'] }} {{ $car['model'] }}</h5>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> {{ $car['tahun'] }}<br>
                                        <i class="fas fa-palette"></i> {{ $car['warna'] }}<br>
                                        <i class="fas fa-gas-pump"></i> {{ $car['bahan_bakar'] }}
                                    </small>
                                </p>
                                <p class="card-text fw-bold text-primary">
                                    Rp {{ number_format($car['harga'], 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="card-footer bg-transparent">
                                @auth
                                    <a href="{{ route('mobils.create') }}" class="btn btn-primary btn-sm w-100">
                                        <i class="fas fa-info-circle"></i> Detail
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm w-100">
                                        <i class="fas fa-lock"></i> Lihat Detail
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2>Kontak Kami</h2>
                    <p class="lead">Hubungi kami untuk informasi lebih lanjut tentang mobil yang tersedia.</p>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Alamat:</strong> Jl. Contoh No. 123, Jakarta Pusat
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-2"></i>
                            <strong>Telepon:</strong> (021) 1234-5678
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope me-2"></i>
                            <strong>Email:</strong> info@showroommobil.com
                        </li>
                        <li>
                            <i class="fas fa-clock me-2"></i>
                            <strong>Jam Operasional:</strong> Senin - Sabtu, 08:00 - 17:00
                        </li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h2>Lokasi Kami</h2>
                    <div class="ratio ratio-16x9">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8195613506864!3d-6.194741395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390917b759%3A0x6b45e67356080477!2sJakarta%2C%20Indonesia!5e0!3m2!1sen!2sus!4v1641623456789!5m2!1sen!2sus"
                            style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-car"></i> Showroom Mobil</h5>
                    <p>Platform terbaik untuk menemukan mobil impian Anda dengan harga terbaik dan kualitas terjamin.
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="text-light">Home</a></li>
                        <li><a href="#features" class="text-light">Fitur</a></li>
                        <li><a href="#cars" class="text-light">Mobil</a></li>
                        <li><a href="#contact" class="text-light">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Ikuti Kami</h5>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram fa-2x"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter fa-2x"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-youtube fa-2x"></i></a>
                    </div>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Showroom Mobil. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling untuk anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>