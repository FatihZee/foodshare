{{-- <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      padding: 20px;
      max-width: 360px;
      width: 100%;
    }

    .title {
      font-size: 20px;
      font-weight: bold;
      margin-bottom: 15px;
      text-align: center;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      font-size: 14px;
      color: #555;
    }

    .form-group input {
      width: 100%;
      padding: 8px;
      border: 1px solid #ddd;
      border-radius: 4px;
      margin-top: 5px;
    }

    .form-group input:focus {
      border-color: #007bff;
      outline: none;
    }

    .button {
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
    }

    .button:hover {
      background: #0056b3;
    }

    .link {
      display: block;
      text-align: center;
      margin-top: 10px;
      font-size: 13px;
      color: #007bff;
      text-decoration: none;
    }

    .link:hover {
      text-decoration: underline;
    }

    .alert {
      background: #d4edda;
      color: #155724;
      padding: 10px;
      border: 1px solid #c3e6cb;
      border-radius: 4px;
      margin-bottom: 15px;
      font-size: 13px;
    }

    .alert .close {
      background: none;
      border: none;
      font-size: 16px;
      cursor: pointer;
      float: right;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="title">Sign in</div>

    @if (session()->has('success'))
      <div class="alert">
        <span>{{ session('success') }}</span>
        <button class="close" onclick="this.parentElement.style.display='none';">&times;</button>
      </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
      @csrf
      <div class="form-group">
        <label for="phone">No Handpone</label>
        <input type="phone" name="phone" id="phone" placeholder="+62xxxxxxxxxx" required>
        @error('phone')
          <span class="error">{{ $message }}</span>
        @enderror
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Your password" required>
        @error('password')
          <span class="error">{{ $message }}</span>
        @enderror
      </div>
      <button type="submit" class="button">Sign in</button>
    </form>
    <a href="#" class="link">Forgot password?</a>
    <a href="{{ route('sign-up') }}" class="link">Sign up</a>
  </div>
</body>
</html>
 --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <!-- Fonts & SB Admin 2 -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,400,700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #224abe);
        }

        .card {
            animation: fadeIn 0.8s ease;
            border-radius: 15px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-control-user {
            border-radius: 30px;
            padding: 1rem;
            transition: all 0.3s ease;
        }

        .form-control-user:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .btn-user {
            border-radius: 30px;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn-user:hover {
            background-color: #375aba;
            transform: scale(1.03);
        }

        .bg-login-image {
            background: url('{{ asset("img/illustration-login.png") }}') no-repeat center;
            background-size: contain;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">

        <div class="col-xl-10 col-lg-12 col-md-9">

            <div class="card shadow-lg border-0">
                <div class="card-body p-0">
                    <div class="row">
                        <!-- Left Side Image -->
                        <div class="col-lg-6 d-none d-lg-flex justify-content-center align-items-center bg-login-image">
                            <img src="{{ asset('img/login-image.png') }}" style="max-width: 80%; height: auto; border-radius: 15px;">
                        </div>

                        
                        <!-- Right Side Form -->
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center mb-4">
                                    <h1 class="h4 text-gray-900">Welcome Back!</h1>
                                </div>

                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                <form class="user" action="{{ route('login') }}" method="POST">
                                    @csrf

                                    <div class="form-group mb-3">
                                        <input dusk="phone" id="phone" type="number" name="phone" class="form-control form-control-user"
                                               placeholder="Enter Phone Number..." required value="{{ old('phone') }}">
                                        @error('phone')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <input dusk= "password" id="password" type="password" name="password" class="form-control form-control-user"
                                               placeholder="Enter Password..." required>
                                        @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox small">
                                            <input type="checkbox" class="custom-control-input" id="rememberMe">
                                            <label class="custom-control-label" for="rememberMe">Remember Me</label>
                                        </div>
                                    </div>

                                    <button dusk="login-button" type="submit" class="btn btn-primary btn-user btn-block">
                                        Sign in
                                    </button>
                                </form>

                                <hr>

                                <div class="text-center mt-2">
                                    {{-- <a class="small" href="{{ route('password.request') }}">Forgot Password?</a> --}}
                                </div>
                                <div class="text-center">
                                    <a class="small" href="{{ route('sign-up') }}">Create an Account!</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

  </div>

    <!-- Bootstrap core JavaScript-->
    <script src= {{ asset("vendor/jquery/jquery.min.js")}}></script>
    <script src={{ asset("vendor/bootstrap/js/bootstrap.bundle.min.js")}}></script>

    <!-- Core plugin JavaScript-->
    <script src={{ asset("vendor/jquery-easing/jquery.easing.min.js")}}></script>

    <!-- Custom scripts for all pages-->
    <script src={{ asset("js/sb-admin-2.min.js")}}></script>

</body>

</html>