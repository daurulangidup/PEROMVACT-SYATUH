<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Register - {{ config('app.name') }}</title>

    <!-- Fonts & Styles -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body style="background-color: black;">

    <!-- Wrapper biar card ada di tengah -->
    <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card bg-black text-white o-hidden border-0 shadow-lg"
            style="width: 800px; background-color: #111111;">
            <div class="card-body p-0">
                <div class="row">
                    <div class="col-lg-5 d-flex align-items-center justify-content-center bg-register-image">
                        <img src="{{ asset('assets/img/PeoduktifKecemasan.png') }}" alt="Logo"
                            style="max-width: 300px; height: auto;">
                    </div>
                    <!-- Kanan form -->
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-light mb-4">Create an Account!</h1>
                            </div>

                            <!-- FORM REGISTER -->
                            <form method="POST" action="{{ route('register') }}" class="user">
                                @csrf

                                <div class="form-group row">
                                    <!-- Name -->
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text"
                                            class="form-control form-control-user bg-black text-white border-light @error('name') is-invalid @enderror"
                                            name="name" value="{{ old('name') }}" required autofocus
                                            placeholder="Full Name">
                                        @error('name')
                                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <!-- Optional Last Name -->
                                    <div class="col-sm-6">
                                        <input type="text"
                                            class="form-control form-control-user bg-black text-white border-light"
                                            placeholder="(Optional) Last Name">
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <input type="email"
                                        class="form-control form-control-user bg-black text-white border-light @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required placeholder="Email Address">
                                    @error('email')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="form-group row">
                                    <!-- Password -->
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password"
                                            class="form-control form-control-user bg-dark text-white border-light @error('password') is-invalid @enderror"
                                            name="password" required placeholder="Password">
                                        @error('password')
                                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="col-sm-6">
                                        <input type="password"
                                            class="form-control form-control-user bg-dark text-white border-light"
                                            name="password_confirmation" required placeholder="Repeat Password">
                                    </div>
                                </div>

                                <!-- Button -->
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Register Account
                                </button>
                            </form>

                            <hr class="bg-light">
                            @if (Route::has('password.request'))
                                <div class="text-center">
                                    <a class="small text-light" href="{{ route('password.request') }}">Forgot
                                        Password?</a>
                                </div>
                            @endif
                            <div class="text-center">
                                <a class="small text-light" href="{{ route('login') }}">Already have an account?
                                    Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

</body>

</html>
