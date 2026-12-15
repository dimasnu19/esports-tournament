@extends('landing.layouts.app')

@section('title', 'Login | Arena E-Sports')

@section('content')
    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.png') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Login Peserta & Panitia
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>Login</li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Login Section Start -->
    <section class="contact-section fix section-padding position-relative">
        <div class="container position-relative z-1">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="section-title-style mb-4 text-center">
                            <h3 class="fw-bold fs-30 text-black lh-1 mb-2">Masuk ke Akun Anda</h3>
                            <p class="fs-15 text-clr mb-0">
                                Masuk untuk mengelola tim, menerima undangan anggota, atau mendaftarkan tim ke turnamen.
                            </p>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success rounded-3 mb-4" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger rounded-3 mb-4" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 mb-4" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('login.attempt') }}" method="POST" class="billing-form reservation-form p-0">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="email" class="form-label fw-semibold text-black fs-14">Email</label>
                                    <div class="form-group m-0">
                                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                                            placeholder="Masukkan email terdaftar..." required autofocus>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="password" class="form-label fw-semibold text-black fs-14">Password</label>
                                    <div class="form-group m-0">
                                        <input type="password" id="password" name="password"
                                            placeholder="Masukkan password..." required>
                                    </div>
                                </div>
                                <div class="col-12 d-flex align-items-center justify-content-between">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label fs-14 text-clr" for="remember">
                                            Ingat saya
                                        </label>
                                    </div>
                                    <a href="{{ route('register') }}" class="fs-14 theme-clr fw-semibold">
                                        Belum punya akun? Daftar
                                    </a>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="theme-btn w-100 rounded-pill justify-content-center">
                                        Masuk Sekarang <i class="fa-solid fa-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/restaurant-ex.png') }}" alt="shape"
            class="position-absolute top-40 end-0 float-bob-y floating-mlbb-shape z-0 d-sm-block d-none">
        <img src="{{ asset('assets/landing/img/inner-global-left.png') }}" alt="shape"
            class="position-absolute bottom-0 start-0 float-bob-y pt-5 z-n1 d-sm-block d-none">
    </section>
@endsection
