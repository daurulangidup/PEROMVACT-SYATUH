<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Login - {{ config('app.name') }}</title>

    <!-- Fonts & Styles -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #000;
            /* full item */
            color: #fff;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background-color: #111111 !important;
            /* abu gelap */
            color: #fff;
            border: none;
        }

        .form-control {
            background-color: #111111;
            color: #fff;
        }

        .form-control:focus {
            background-color: #444;
            border-color: #777;
            color: #fff;
            box-shadow: none;
        }

        .btn-primary {
            background-color: #4a67ff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #354de3;
        }

        .text-center a {
            color: #aaa;
        }

        .text-center a:hover {
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="container">
            <!-- Outer Row -->
            <div class="row justify-content-center">
                <div class="col-xl-10 col-lg-12 col-md-9">
                    <div class="card o-hidden shadow-lg">
                        <div class="card-body p-0">
                            <div class="row">
                                <!-- Left Image -->
                                <div class="col-lg-6 d-none d-lg-flex justify-content-center align-items-center"
                                    style="background-color:#111;">
                                    <img src="{{ asset('assets/img/PeoduktifKecemasan.png') }}" alt="Logo"
                                        style="max-width: 300px; height: auto;">
                                </div>

                                <!-- Login Form -->
                                <div class="col-lg-6">
                                    <div class="p-5">
                                        <div class="text-center">
                                            <h1 class="h4 mb-4">Welcome Back!</h1>
                                        </div>

                                        <form method="POST" action="{{ route('login') }}" class="user">
                                            @csrf

                                            <!-- Email -->
                                            <div class="form-group">
                                                <input type="email"
                                                    class="form-control form-control-user @error('email') is-invalid @enderror"
                                                    name="email" value="{{ old('email') }}" required autofocus
                                                    placeholder="Enter Email Address...">
                                                @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <!-- Password -->
                                            <div class="form-group">
                                                <input type="password"
                                                    class="form-control form-control-user @error('password') is-invalid @enderror"
                                                    name="password" required placeholder="Password">
                                                @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <!-- Remember Me -->
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox small">
                                                    <input type="checkbox" class="custom-control-input" name="remember"
                                                        id="remember">
                                                    <label class="custom-control-label" for="remember">Remember
                                                        Me</label>
                                                </div>
                                            </div>

                                            <!-- Submit Button -->
                                            <button type="submit" class="btn btn-primary btn-user btn-block">
                                                Login
                                            </button>
                                        </form>

                                        <hr>
                                        @if (Route::has('password.request'))
                                            <div class="text-center">
                                                <a class="small" href="{{ route('password.request') }}">Forgot
                                                    Password?</a>
                                            </div>
                                        @endif
                                        @if (Route::has('register'))
                                            <div class="text-center">
                                                <a class="small" href="{{ route('register') }}">Create an Account!</a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <!-- End Login Form -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Outer Row -->
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
</body>

</html>
