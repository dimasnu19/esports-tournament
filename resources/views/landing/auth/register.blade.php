@extends('landing.layouts.app')

@section('title', 'Register Peserta | Arena E-Sports')

@section('content')
    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.png') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Registrasi Akun Peserta
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>Register</li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Register Section Start -->
    <section class="contact-section fix section-padding position-relative">
        <div class="container position-relative z-1">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="section-title-style mb-4 text-center">
                            <h3 class="fw-bold fs-30 text-black lh-1 mb-2">Buat Akun Peserta</h3>
                            <p class="fs-15 text-clr mb-0">
                                Daftarkan akun Anda untuk membuat tim atau menerima undangan bergabung ke dalam tim E-Sports.
                            </p>
                        </div>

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

                        <form action="{{ route('register.store') }}" method="POST" class="billing-form reservation-form p-0">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-semibold text-black fs-14">Nama Lengkap</label>
                                    <div class="form-group m-0">
                                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                                            placeholder="Nama lengkap..." required autofocus>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="nickname" class="form-label fw-semibold text-black fs-14">Nickname In-Game</label>
                                    <div class="form-group m-0">
                                        <input type="text" id="nickname" name="nickname" value="{{ old('nickname') }}"
                                            placeholder="Nickname unik..." required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label fw-semibold text-black fs-14">Email</label>
                                    <div class="form-group m-0">
                                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                                            placeholder="email@contoh.com" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold text-black fs-14">Password</label>
                                    <div class="form-group m-0">
                                        <input type="password" id="password" name="password"
                                            placeholder="Minimal 8 karakter..." required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold text-black fs-14">Konfirmasi Password</label>
                                    <div class="form-group m-0">
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            placeholder="Ulangi password..." required>
                                    </div>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="theme-btn w-100 rounded-pill justify-content-center">
                                        Daftar Akun Peserta <i class="fa-solid fa-user-plus ms-1"></i>
                                    </button>
                                </div>
                                <div class="col-12 text-center mt-2">
                                    <span class="fs-14 text-clr">Sudah memiliki akun?</span>
                                    <a href="{{ route('login') }}" class="fs-14 theme-clr fw-semibold ms-1">
                                        Masuk di sini
                                    </a>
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
