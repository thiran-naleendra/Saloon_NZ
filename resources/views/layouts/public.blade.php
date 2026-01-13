<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #ffffff;
            --card: #111318;
            --muted: #9aa3ad;
            --text: #f5f7fa;
            /* ✅ FIX: text must be white */
            --line: rgba(255, 255, 255, .10);
            --accent: #ffffff;
        }

        body {
            background: #ffffff;
            color: var(--text);
        }

        .bw-wrap {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* NAVBAR */
        .bw-nav {
            background: rgba(11, 12, 16, .92);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(8px);
        }

        .bw-brand {
            font-weight: 900;
            letter-spacing: .2px;
            color: #fff !important;
        }

        .bw-nav .nav-link {
            color: rgba(255, 255, 255, .80) !important;
            font-weight: 600;
            padding: .65rem .85rem;
            border-radius: 12px;
        }

        .bw-nav .nav-link:hover {
            color: #fff !important;
            background: rgba(255, 255, 255, .06);
        }

        .bw-nav .nav-link.active {
            color: #0b0c10 !important;
            background: #fff;
            font-weight: 800;
        }

        /* Mobile collapse panel */
        .bw-collapse {
            background: rgba(17, 19, 24, .96);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 10px;
            margin-top: 10px;
        }

        /* Toggler */
        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, .25) !important;
            border-radius: 12px;
            padding: .45rem .6rem;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* ✅ Make Book button full width on mobile */
        .btn-book {
            background: #fff;
            border-color: #fff;
            color: #0b0c10;
            border-radius: 999px;
            font-weight: 800;
            padding: 10px 16px;
            width: 100%;
            text-align: center;
        }

        .btn-book:hover {
            background: #e9eef5;
            border-color: #e9eef5;
            color: #0b0c10;
        }

        @media (min-width: 992px) {
            .btn-book {
                width: auto;
                padding: 8px 16px;
            }

            .bw-collapse {
                background: transparent;
                border: 0;
                padding: 0;
                margin-top: 0;
            }
        }

        /* Footer */
        .bw-footer {
            border-top: 1px solid var(--line);
            background: rgba(11, 12, 16, .92);
            color: rgba(255, 255, 255, .70);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg bw-nav sticky-top">
        <div class="container">
            <a class="navbar-brand bw-brand" href="{{ route('home') }}">
                {{ config('app.name', 'Salon') }}
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic"
                aria-controls="navbarPublic" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(1) grayscale(1) brightness(2);"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPublic">
                <div class="bw-collapse ms-lg-auto">
                    <ul class="navbar-nav ms-lg-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}"
                                href="{{ route('services') }}">Services</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}"
                                href="{{ route('products') }}">Products</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}"
                                href="{{ route('gallery') }}">Gallery</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                                href="{{ route('contact') }}">Contact</a>
                        </li>

                        <li class="nav-item mt-2 mt-lg-0 ms-lg-2">
                            <a class="btn btn-book" href="{{ route('book') }}">Book Now →</a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="bw-footer">
        <div class="container py-3 small d-flex flex-column flex-md-row justify-content-between gap-2">
            <div>© {{ date('Y') }} {{ config('app.name', 'Salon') }}. All rights reserved.</div>
            <div>WebX Tech Solutions</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
