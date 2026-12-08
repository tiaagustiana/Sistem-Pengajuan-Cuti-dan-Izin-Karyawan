<!DOCTYPE html>
<html dir="ltr" lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('templates/images/favicon-izin.png') }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    <link href="{{ asset('templates/dist/css/style.min.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div id="main-wrapper">
        @include('layouts.topbar')
        @include('layouts.sidebar')

        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">
                        <h4 class="page-title">@yield('title', 'Dashboard')</h4>
                        <div class="ml-auto text-right">
                            @yield('breadcrumb')
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                @yield('content')
            </div>

            <footer class="footer text-center">
                &copy; {{ date('Y') }} {{ config('app.name') }}
            </footer>
        </div>
    </div>

    <script src="{{ asset('templates/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('templates/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('templates/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('templates/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('templates/dist/js/waves.js') }}"></script>
    <script src="{{ asset('templates/dist/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('templates/dist/js/custom.min.js') }}"></script>
    {{-- Sweet Alert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    @include('layouts.swal')
    @stack('scripts')
</body>
</html>
