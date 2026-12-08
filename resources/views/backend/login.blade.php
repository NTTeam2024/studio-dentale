<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="theme-color" content="#172032" />
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">
    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/images/fevicon.jpg')}}" />
    <!-- Color modes -->
    <!-- Libs CSS -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <title>Login | @yield('title', 'Studio Dentale Admin')</title>
    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('backend/css/theme.min.css')}}">
    <link rel="stylesheet" href="{{ asset('backend/css/plugin.css')}}">
    <link rel="stylesheet" href="{{ asset('backend/css/app.css')}}">
</head>

<body>
    <section class="vh-lg-100 mt-5 mt-lg-0 bg-soft d-flex align-items-center">
        <div class="container clearfix">
            <div class="row justify-content-center align-items-center"
                style="background:url('{{ asset('backend/images/login.svg')}}'); background-repeat:no-repeat; background-position:top center;">
                <div class="col-sm-12 col-lg-4 col-md-6 d-flex align-items-center justify-content-center">
                    <div class="card border-0 rounded border-light  w-100 fmxw-500">
                        <div class="card-body">
                            <div class="text-center text-md-center mb-4 mt-md-0">
                                <a href="{{ url('/') }}"><img src="{{asset('frontend/images/site-logo.svg')}}"
                                        width="200" alt="logo"></a>
                            </div>
                            @if ($errors->any())
                                <div style="color: red;">
                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif
                            <form autocomplete="off" method="POST" action="{{ route('login.submit') }}"
                                class="form_auth login_form mt-4">
                                @csrf
                                <div class="col-sm-12 col-md-12 col-md-12">
                                    <div class="form-group  mb-4">
                                        <label for="username" class="form-label mb-2 d-block">Username <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white" id="basic-addon1">
                                                <i data-feather="mail"></i>
                                            </span>
                                            <input type="username" value="{{ old('username') }}" class="form-control"
                                                name="username" id="username" placeholder="Username" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-12 col-md-12">
                                    <div class="form-group position-relative mb-4">
                                        <label for="password" class="form-label mb-2 d-block">Password <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white" id="basic-addon1">
                                                <i data-feather="lock"></i>
                                            </span>
                                            <input type="password" class="form-control" placeholder="********"
                                                id="password" name="password" required>
                                        </div>
                                        <span class="toggle-password uil uil-eye  position-absolute"
                                            role="button"></span>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-12 col-md-12">
                                    <div class="form-group mb-3 d-flex justify-content-between align-items-center">
                                        <a href="#" class="float-end lost_password text-muted">Lost Password?</a>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-12 col-md-12 mt-5">
                                    <button type="submit" class="btn btn-primary w-100 btn-block">Login</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="{{ asset('backend/js/jquery.min.js')}}"></script>
    <script src="{{ asset('backend/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('backend/libs/feather-icons/dist/feather.min.js')}}"></script>
    <script src="{{ asset('backend/js/jquery.validate.min.js')}}"></script>
    <script src="{{ asset('backend/js/theme.min.js')}}"></script>
    <script src="{{ asset('backend/js/simple-notify.min.js')}}"></script>
    <script src="{{ asset('backend/js/login.js')}}"></script>
    <script src="{{ asset('backend/js/custom.js')}}"></script>

</body>

</html>