@extends('layouts.public', ['title' => 'Home'])

@section('content')
<style>
    :root{
        --bg:#0b0c10;
        --panel:#111318;
        --muted:#a7b0ba;
        --text:#f5f7fa;
        --line:rgba(255,255,255,.12);
        --line2:rgba(255,255,255,.08);
        --white:#ffffff;
    }

    /* HERO */
    .hero {
        min-height: 520px;
        border-radius: 18px;
        overflow: hidden;
        background:
            linear-gradient(rgba(0,0,0,.70), rgba(0,0,0,.45)),
            url('https://images.pexels.com/photos/3331486/pexels-photo-3331486.jpeg') center/cover no-repeat;
        color: var(--text);
        border: 1px solid var(--line);
        box-shadow: 0 18px 46px rgba(0,0,0,.45);
    }

    .hero .btn-primary-custom {
        background: var(--white);
        border-color: var(--white);
        color: #0b0c10;
        border-radius: 999px;
        font-weight: 700;
    }
    .hero .btn-primary-custom:hover {
        background: #e8edf5;
        border-color: #e8edf5;
        color: #0b0c10;
    }

    .btn-outline-custom {
        border: 1px solid rgba(255,255,255,.35);
        color: var(--white);
        background: transparent;
        border-radius: 999px;
        font-weight: 700;
    }
    .btn-outline-custom:hover {
        border-color: rgba(255,255,255,.55);
        background: rgba(255,255,255,.08);
        color: var(--white);
    }

    .section-title {
        font-weight: 900;
        letter-spacing: .2px;
    }
    .section-title-2 {
        font-weight: 900;
        letter-spacing: .2px;
        color: black;
    }

    /* Dark cards (services cards) */
    .soft-card {
        background: var(--panel);
        border: 1px solid var(--line);
        border-radius: 16px;
        box-shadow: 0 12px 34px rgba(0,0,0,.35);
        color: var(--text);
    }

    /* Muted text helpers */
    .muted-on-dark { color: rgba(255,255,255,.72) !important; }
    .muted-on-light { color: rgba(0,0,0,.60) !important; }

    /* About image grid */
    .img-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .img-grid img {
        width: 100%;
        height: 170px;
        object-fit: cover;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,.06);
        box-shadow: 0 10px 26px rgba(0,0,0,.18);
        filter: none; /* ✅ COLOUR images */
        transition: transform .18s ease;
    }
    .img-grid img:hover{
        transform: translateY(-2px);
    }

    /* Stats */
    .stats-box {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
        margin-top: 18px;
    }
    .stat {
        min-width: 150px;
        padding: 14px 16px;
        border: 1px solid rgba(0,0,0,.10);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(0,0,0,.10);
    }
    .stat .num {
        font-size: 22px;
        font-weight: 900;
        letter-spacing: .2px;
        color: #0b0c10;
    }
    .stat .lbl {
        font-size: 12px;
        color: rgba(0,0,0,.60);
    }

    /* CTA (BLACK background + WHITE text) */
    .cta {
        border-radius: 18px;
        background: #0b0c10;
        border: 1px solid rgba(255,255,255,.12);
        color: #fff;
        box-shadow: 0 18px 46px rgba(0,0,0,.45);
    }
    .cta .section-title,
    .cta h2,
    .cta p { color: #fff !important; }
    .cta p { opacity: .75; }

    .cta .btn {
        background: #fff;
        border-color: #fff;
        color: #0b0c10;
        border-radius: 999px;
        font-weight: 800;
        padding: 10px 22px;
    }
    .cta .btn:hover {
        background: #e8edf5;
        border-color: #e8edf5;
        color: #0b0c10;
    }
</style>

<!-- HERO -->
<div class="hero d-flex align-items-center mb-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-12 col-lg-7">
                <h1 class="display-5 fw-bold mb-3">
                    Beauty & Elegance <br class="d-none d-md-block">
                    Redefined
                </h1>
                <p class="lead muted-on-dark mb-4">
                    Experience luxury hair and beauty services in a relaxing atmosphere.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('book') }}" class="btn btn-primary-custom btn-lg px-4">
                        Book Appointment →
                    </a>
                    <a href="{{ route('services') }}" class="btn btn-outline-custom btn-lg px-4">
                        View Services
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- OUR SERVICES -->
<div class="container mb-5">
    <div class="text-center mb-4">
        <h2 class="section-title-2">Our Services</h2>
        <p class="muted-on-light mb-0">
            Discover our range of professional beauty and wellness services
        </p>
    </div>

    <div class="row g-3 justify-content-center">
        <div class="col-12 col-md-4">
            <div class="soft-card p-4 h-100">
                <div class="fw-semibold mb-2">Hair Styling</div>
                <div class="small muted-on-dark">
                    Expert cuts, coloring, and styling for all hair types.
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="soft-card p-4 h-100">
                <div class="fw-semibold mb-2">Spa & Facial</div>
                <div class="small muted-on-dark">
                    Rejuvenating treatments for glowing, healthy skin.
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="soft-card p-4 h-100">
                <div class="fw-semibold mb-2">Makeup & Beauty</div>
                <div class="small muted-on-dark">
                    Professional makeup for any occasion.
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('services') }}" class="btn btn-outline-dark rounded-pill px-4">
            View All Services →
        </a>
    </div>
</div>

<!-- ABOUT / WELCOME -->
<div class="container mb-5">
    <div class="row g-4 align-items-center">
        <div class="col-12 col-lg-6">
            <h2 class="section-title-2">Welcome to Barbertime.nz</h2>
            <p class="muted-on-light">
                With over 15 years of experience, we are dedicated to providing exceptional beauty services
                in a warm and inviting atmosphere. Our team stays current with the latest trends and techniques
                to ensure you receive the best care possible.
            </p>

            <p class="muted-on-light mb-0">
                Whether you're looking for a fresh new look or just need some pampering,
                we're here to help you look and feel your best.
            </p>

            <div class="stats-box">
                <div class="stat">
                    <div class="num">15+</div>
                    <div class="lbl">Years Experience</div>
                </div>
                <div class="stat">
                    <div class="num">5000+</div>
                    <div class="lbl">Happy Clients</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="img-grid">
                <img src="https://images.pexels.com/photos/705255/pexels-photo-705255.jpeg" alt="Salon">
                <img src="https://images.pexels.com/photos/6663374/pexels-photo-6663374.jpeg" alt="Salon">
                <img src="https://images.pexels.com/photos/31840003/pexels-photo-31840003.jpeg" alt="Salon">
                <img src="https://images.pexels.com/photos/3992874/pexels-photo-3992874.jpeg" alt="Salon">
            </div>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="container mb-5">
    <div class="cta p-4 p-md-5 text-center">
        <h2 class="section-title mb-2">Ready for a New Look?</h2>
        <p class="mb-4">
            Book your appointment today and let our experts transform your style.
        </p>
        <a href="{{ route('book') }}" class="btn btn-lg px-4">
            Book Now →
        </a>
    </div>
</div>

@endsection
