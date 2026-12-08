<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#172032" />
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('/frontend/images/fevicon.jpg')}}" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link href="{{asset('backend/libs/bootstrap-icons/font/bootstrap-icons.min.css')}}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/css/intlTelInput.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.1.4/dist/css/datepicker.min.css'>
    <link href="{{asset('backend/libs/%40mdi/font/css/materialdesignicons.min.css')}}" rel="stylesheet" />
    <link href="{{asset('backend/libs/simplebar/dist/simplebar.min.css')}}" rel="stylesheet" />
    <link href="{{asset('backend/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet" />
    <link href="{{asset('backend/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet" />
    <link href="{{asset('backend/css/datetimepicker.css')}}" rel="stylesheet">
    <link href="{{asset('backend/css/bootstrap-select.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('backend/css/theme.min.css')}}">
    <link rel="stylesheet" href="{{asset('backend/css/plugin.css')}}">
    <link rel="stylesheet" href="{{asset('backend/css/app.css')}}">
    <link rel="stylesheet" href="{{asset('backend/css/custom.css')}}">
    <title>{{ trim($__env->yieldContent('title') . ' | The Dental Solutions', ' | ') }}</title>
</head>

<body>
    <div class="loader-bar">
        <div class="loader-progress"></div>
    </div>
    <main id="main-wrapper" class="main-wrapper">
        @include('backend.partials.header')
        @include('backend.partials.sidebar')
        <div id="app-content" class="app-content">
            <div class="app-content-area">
                <section class="dash-ui-section">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-between align-items-center mb-4">
                                <h4 class="mb-0">@yield('title', '')</h4>
                            </div>
                            @if (request()->segment(1) == 'admin' && request()->segment(2))
                                @if (isset($add_url, $view_url, $trash_url, $allcount, $trashcount) && request()->segment(2) != $add_url && request()->segment(3) == '' && request()->segment(2) != 'smtp' && request()->segment(2) != 'profile' && request()->segment(2) != 'website-settings' && request()->segment(2) != 'consents' && request()->segment(2) != 'redirects')
                                    <div class="d-flex align-items-center mb-4 trahnavall">
                                        <a href="{{ url('admin/' . $view_url) }}"
                                            class="{{ $view_url == request()->segment(2) ? 'active' : '' }}">
                                            All ({{$allcount}})
                                        </a> /
                                        <a href="{{ url('admin/' . $trash_url) }}"
                                            class="{{ $trash_url == request()->segment(2) ? 'active' : '' }}">
                                            Trash ({{$trashcount}})
                                        </a>
                                    </div>
                                @endif
                            @endif
                            <div class="col-12">
                                @yield('content')
                                @include('backend.partials.footer')
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
    <script src="{{asset('backend/js/jquery.min.js')}}"></script>
    <script src="{{asset('backend/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/js/intlTelInput.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.bundle.min.js"></script>
    <script src='https://unpkg.com/jquery-datetimepicker@2/build/jquery.datetimepicker.full.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.1.4/dist/js/datepicker-full.min.js'></script>
    <script src="{{asset('backend/libs/@popperjs/core/dist/umd/popper.min.js')}} "></script>
    <script src="{{asset('backend/libs/tippy.js/dist/tippy-bundle.umd.min.js')}} "></script>
    <script src="{{asset('backend/libs/datatables/js/jquery.dataTables.min.js')}} "></script>
    <script src="{{asset('backend/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}} "></script>
    <script src="{{asset('backend/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}} "></script>
    <script src="{{asset('backend/libs/feather-icons/dist/feather.min.js')}}"></script>
    <script src="{{asset('backend/js/vendors/tooltip.js')}}"></script>
    <script src="{{asset('backend/libs/simplebar/dist/simplebar.min.js')}}"></script>
    <script src="{{asset('backend/js/vendors/bootstrap-select.js')}}"></script>
    <script src="{{asset('backend/js/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('backend/js/simple-notify.min.js')}}"></script>
    <script src="{{asset('backend/js/jquery.toast.js')}}"></script>
    <!-- Theme JS -->
    <script>
        var current_url = "{{ request()->segment(2) }}";
        var site_url = "{{ url('/admin') }}";
    </script>
    <script src="{{asset('backend/js/theme.min.js')}}"></script>
    <script src="{{asset('backend/js/app.js')}}"></script>
    <script src="{{asset('backend/js/jquery.validate.min.js')}}"></script>
    <script src="{{asset('backend/js/custom.js')}}"></script>
    <script>
        document.querySelector('.form_auth').addEventListener('submit', function () {
            document.getElementById('preloader').style.display = 'flex';
        });
        document.addEventListener("DOMContentLoaded", function () {
            const preloader = document.getElementById('preloader');
            @if (session('success'))
                preloader.style.display = 'none';
                new Notify({
                    status: 'success',
                    title: "{{ session('success') }}",
                    text: '',
                    effect: 'fade',
                    speed: 300,
                    customClass: '',
                    customIcon: '',
                    showIcon: true,
                    showCloseButton: true,
                    autoclose: true,
                    autotimeout: 2000,
                    gap: 20,
                    distance: 20,
                    type: 3,
                    position: 'right top'
                });
            @endif
            });
    </script>
    <div class="text-center" id="preloader" style="display:none;">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</body>

</html>