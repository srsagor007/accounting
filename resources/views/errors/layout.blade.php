<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }} | @yield('title', 'Home')</title>

    <meta name="author" content="Appinion BD Ltd">
    <meta name="robots" content="noindex, nofollow">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Icons -->
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('theme/media/favicons/icon.ico') }}">
    <meta name="theme-color" content="#ffffff">

    <!-- Fonts and Styles -->
    @yield('styles_before')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" id="css-main" href="{{ asset('theme/css/oneui.min.css') }}">
    <link rel="stylesheet" id="css-main" href="{{ asset('css/app.css') }}">

    @yield('styles')

    <!-- Scripts -->
    <script>window.Laravel = {!! json_encode(['csrfToken' => csrf_token(),]) !!};</script>
    @livewireStyles
</head>
<body class="bg-white">
    <div id="page-container" >

        <!-- Main Container -->
        <main id="main-container">
            <div class="hero">
                <div class="hero-inner text-center">
                    <div class="bg-white1">
                        <div class="content content-full overflow-hidden">
                            <div class="">
                                <!-- Error Header -->
                                <h1 class="display-1 font-w600 text-smooth">@yield('code')</h1>
                                <h2 class="h2 font-w400 text-muted mb-3">@yield('message')</h2>
                                <!-- END Error Header -->

                                <!-- Search Form -->
                                {{-- <form action="be_pages_generic_search.html" method="POST">
                                    <div class="form-group row justify-content-center">
                                        <div class="col-sm-6 col-xl-3">
                                            <div class="input-group input-group-lg">
                                                <input class="form-control form-control-alt" type="text" placeholder="Search application..">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-alt-primary">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form> --}}
                                <!-- END Search Form -->
                            </div>
                        </div>
                    </div>
                    <div class="content content-full text-muted">
                        <!-- Error Footer -->
                        {{-- <p class="mb-1">
                            Would you like to let us know about it?
                        </p> --}}
                        {{-- <a class="link-fx" href="javascript:void(0)">Report it</a> or  --}}
                        <a class="link-fx" href="{{ route('dashboard.index') }}">Go Back to Dashboard</a> |
                        <a class="link-fx" href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit()">Logout</a><br><br>

                        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                            @csrf
                        </form>
                        <!-- END Error Footer -->

                        <a class="font-w600" href="#" target="_blank">{{ env('APP_NAME') }}</a> &copy; <span data-toggle="year-copy"></span> |
                        Developed {{-- <i class="fa fa-heart text-danger"></i> --}} by <a class="font-w600" href="https://appinionbd.com" target="_blank">Appinion BD Ltd</a>

                    </div>
                </div>
            </div>

        </main>
        <!-- END Main Container -->

        @if(App::environment() !== 'production')
            <div id="testflag"
                style="position: fixed; top: 0px; right: 0px;
                        width: 305px; height: 305px;
                        background: url({{ asset('img/test-mode.png') }}) no-repeat 65% 65%;
                        z-index: 10000; pointer-events: none;
                        opacity: 0.3; filter: alpha(opacity=30);">
            </div>
        @endif
    </div>


    <!-- OneUI Core JS -->
    <script src="{{ asset('theme/js/oneui.core.min.js') }}"></script>
    <script src="{{ asset('theme/js/oneui.app.min.js') }}"></script>
    {{-- <script src="{{ asset('theme/js/pages/be_pages_dashboard.min.js') }}"></script> --}}
    <script src="{{ asset('js/app.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function(){
            //
        });

        function convert24To12Format (time24) {
            const [sHours, minutes] = time24.match(/([0-9]{1,2}):([0-9]{2})/).slice(1);
            const period = +sHours < 12 ? 'AM' : 'PM';
            const hours = +sHours % 12 || 12;
            return `${hours}:${minutes} ${period}`;
        }

        function confirmDelete(formId='deleteForm') {
            if(confirm('Are you sure want to delete?')) {
                $('#'+formId).submit();
            } else {
                return;
            }
        }

    </script>
    @yield('scripts')
    @livewireScripts
</body>
</html>
