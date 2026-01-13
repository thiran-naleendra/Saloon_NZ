@extends('layouts.public', ['title' => 'Book Appointment'])

@section('content')
    <style>
        :root {
            --bg: #0b0c10;
            --panel: #111318;
            --text: #f5f7fa;
            --muted: rgba(255, 255, 255, .72);
            --line: rgba(255, 255, 255, .12);
            --line2: rgba(255, 255, 255, .08);
            --white: #ffffff;
        }

        .section-title {
            font-weight: 900;
            letter-spacing: .2px;
            color: var(--text);
        }

        .muted-on-dark {
            color: var(--muted) !important;
        }

        /* HERO */
        .page-hero {
            border-radius: 18px;
            border: 1px solid var(--line);
            background:
                radial-gradient(1000px 380px at 20% 0%, rgba(255, 255, 255, .10), transparent 60%),
                radial-gradient(700px 260px at 90% 30%, rgba(255, 255, 255, .07), transparent 60%),
                linear-gradient(180deg, rgba(255, 255, 255, .06), rgba(255, 255, 255, .02));
            box-shadow: 0 18px 46px rgba(0, 0, 0, .45);
            color: var(--text);
        }

        .book-wrap {
            max-width: 980px;
            margin: 0 auto;
        }

        /* INFO PILL */
        .info-pill {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 12px 16px;
            color: var(--text);
            box-shadow: 0 10px 26px rgba(0, 0, 0, .30);
        }

        /* FORM CARD */
        .form-card {
            background: var(--panel);
            border-radius: 18px;
            border: 1px solid var(--line);
            box-shadow: 0 18px 46px rgba(0, 0, 0, .45);
            overflow: hidden;
            color: var(--text);
        }

        /* INPUTS */
        .form-label {
            color: var(--text);
            font-weight: 600;
        }

        .form-control,
        .form-select {
            background-color: #0f1115;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 14px;
            padding: 12px 14px;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, .45);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #0f1115;
            color: #ffffff;
            border-color: rgba(255, 255, 255, .35);
            box-shadow: none;
        }

        /* Dropdown options (limited support, but helps) */
        .form-select option {
            background-color: #ffffff;
            /* KEEP white for compatibility */
            color: #000000;
        }

        /* Selected option highlight */
        .form-select option:checked {
            background-color: #000000;
            color: #ffffff;
        }

        /* BUTTONS */
        .btn-cta {
            background: var(--white);
            border-color: var(--white);
            color: #0b0c10;
            border-radius: 999px;
            padding: 10px 22px;
            font-weight: 800;
        }

        .btn-cta:hover {
            background: #e8edf5;
            border-color: #e8edf5;
            color: #0b0c10;
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid var(--line);
            color: var(--text);
            border-radius: 999px;
            padding: 10px 22px;
            font-weight: 700;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, .06);
            border-color: rgba(255, 255, 255, .25);
            color: var(--text);
        }

        /* ALERTS */
        .alert-danger {
            background: rgba(220, 38, 38, .12);
            border: 1px solid rgba(220, 38, 38, .35);
            color: #fecaca;
        }
    </style>

    <!-- HERO -->
    <div class="page-hero p-4 p-md-5 mb-5 text-center">
        <h1 class="display-6 mb-2" style="color: black; font-weight: 900;
      letter-spacing: .2px;">Book Appointment</h1>
        <p class=" mb-0" style="color: black;">
            Fill the form and submit your booking request. (Payment will be added later)
        </p>
    </div>

    <div class="book-wrap">

        <!-- BOOKING FEE -->
        <div class="info-pill mb-3 text-center">
            Booking fee:
            <strong>${{ number_format($bookingFee, 2) }} NZD</strong>
            <span class="muted-on-dark"> (will be charged later)</span>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM -->
        <div class="form-card">
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('book.store') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Service</label>
                            <select name="service_id" class="form-select" required>
                                <option value="" style="">Select service</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}"
                                        {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }} – ${{ number_format((float) $service->price, 2) }} NZD
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Preferred Date</label>
                            <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Preferred Time</label>
                            <input type="time" name="time" class="form-control" value="{{ old('time') }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="Enter your name"
                                value="{{ old('customer_name') }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="customer_phone" class="form-control" placeholder="+64 ..."
                                value="{{ old('customer_phone') }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="customer_email" class="form-control" placeholder="you@email.com"
                                value="{{ old('customer_email') }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Additional Message (optional)</label>
                            <textarea name="notes" class="form-control" rows="4" placeholder="Any special requests or questions?">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex flex-column flex-sm-row gap-2">
                        <button class="btn btn-cta" type="submit">
                            Send Booking Request →
                        </button>
                        <a href="{{ route('services') }}" class="btn btn-ghost">
                            View Services
                        </a>
                    </div>

                    <div class="small muted-on-dark mt-3">
                        After submitting, you will receive an email confirmation.
                        We will contact you to confirm your booking.
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
