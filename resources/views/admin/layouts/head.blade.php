<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Dashboard') - E-Sports Tournament</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="Sistem Informasi Manajemen Turnamen E-Sports" name="description" />
    <meta content="Panitia E-Sports" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/admin/images/favicon.ico') }}">

    <!-- App css -->
    <link href="{{ asset('assets/admin/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/theme.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        .form-control::placeholder,
        input::placeholder,
        textarea::placeholder {
            color: #9ca3af !important;
            opacity: 0.72 !important;
            font-style: italic;
        }
    </style>

    @yield('styles')
</head>
