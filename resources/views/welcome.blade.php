<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Imma Salon Studio</title>

    @vite(['resources/css/app.scss', 'resources/js/app.js'])

    <style>
        body {
            background: #fafafa;
        }

        .hero {
            background: linear-gradient(135deg, #ffe6f0, #ffffff);
            padding: 90px 0;
        }

        .brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .service-card {
            border: none;
            border-radius: 18px;
            transition: 0.3s;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .badge-soft {
            background: #ffe0ef;
            color: #c2185b;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .cta {
            background: #c2185b;
            color: white;
        }

        .cta:hover {
            background: #a3154b;
            color: white;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand brand text-danger" href="#">
            💄 Imma Salon
        </a>

        <div class="d-flex gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-dark">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-dark">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm cta">Booking</a>
            @endauth
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero text-center">
    <div class="container">
        <span class="badge-soft">✨ Premium Beauty & Hair Studio</span>

        <h1 class="display-5 fw-bold mt-3">
            Make Yourself Shine With Confidence
        </h1>

        <p class="text-muted mt-3">
            Salon modern untuk hair styling, treatment, nail art, dan beauty care profesional.
        </p>

        <div class="mt-4 d-flex justify-content-center gap-2">
            <a href="{{ route('register') }}" class="btn cta px-4">
                Book Appointment
            </a>
            <a href="#services" class="btn btn-outline-secondary px-4">
                Our Services
            </a>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section class="py-5" id="services">
    <div class="container">

        <h3 class="section-title text-center">Our Services</h3>
        <p class="text-center text-muted mb-4">Perawatan lengkap untuk kecantikan kamu</p>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card service-card p-3 text-center">
                    <h5>💇 Hair Styling</h5>
                    <p class="text-muted">Potong, coloring, smoothing profesional</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card p-3 text-center">
                    <h5>💅 Nail Art</h5>
                    <p class="text-muted">Desain kuku modern & elegan</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card p-3 text-center">
                    <h5>💆 Spa Treatment</h5>
                    <p class="text-muted">Relaksasi & perawatan kulit wajah</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- PRICING PREVIEW -->
<section class="py-5 bg-light">
    <div class="container text-center">

        <h3 class="section-title">Affordable Pricing</h3>
        <p class="text-muted">Harga terjangkau untuk semua layanan</p>

        <div class="row mt-4 g-3">

            <div class="col-md-4">
                <div class="card p-4 border-0 shadow-sm">
                    <h5>Basic</h5>
                    <h3 class="text-danger">Rp 50K</h3>
                    <p class="text-muted">Haircut simple</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 border-0 shadow-sm">
                    <h5>Premium</h5>
                    <h3 class="text-danger">Rp 120K</h3>
                    <p class="text-muted">Hair + treatment</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 border-0 shadow-sm">
                    <h5>Luxury</h5>
                    <h3 class="text-danger">Rp 250K</h3>
                    <p class="text-muted">Full beauty package</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- TESTIMONIAL -->
<section class="py-5">
    <div class="container text-center">

        <h3 class="section-title">Client Feedback</h3>

        <div class="row g-4 mt-3">

            <div class="col-md-4">
                <div class="p-3 border rounded">
                    "Pelayanannya bagus banget, hasil rambutku keren!"
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 border rounded">
                    "Tempatnya nyaman dan aesthetic banget."
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 border rounded">
                    "Worth it, harga sesuai hasil!"
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 text-center bg-dark text-light">
    <div class="container">
        <h3>Ready to Transform Your Look?</h3>
        <p class="text-secondary">Book your appointment now and get the best beauty experience.</p>
        <a href="{{ route('register') }}" class="btn btn-light px-4">Book Now</a>
    </div>
</section>

<!-- FOOTER -->
<footer class="py-3 text-center border-top">
    <small class="text-muted">
        © {{ date('Y') }} Imma Salon Studio. All rights reserved.
    </small>
</footer>

</body>
</html>