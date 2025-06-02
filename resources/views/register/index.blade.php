{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
    
        html, body {
            min-height: 100vh;
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
        }
    
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 400px;
            padding: 30px 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }
    
        .title {
            font-size: 26px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
            color: #222;
        }
    
        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 16px;
        }
    
        .form-group label {
            margin-bottom: 6px;
            font-size: 14px;
            color: #444;
        }
    
        .form-group input,
        .form-control {
            width: 100%;
            padding: 10px 12px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: border-color 0.3s ease;
        }
    
        .form-group input:focus,
        .form-control:focus {
            border-color: #007bff;
            outline: none;
        }
    
        .text-danger {
            margin-top: 4px;
            font-size: 12px;
            color: red;
        }
    
        .btn {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
    
        .btn:hover {
            background-color: #0056b3;
        }
    
        .link {
            display: block;
            margin-top: 18px;
            font-size: 14px;
            text-align: center;
            color: #007bff;
            text-decoration: none;
            transition: text-decoration 0.3s;
        }
    
        .link:hover {
            text-decoration: underline;
        }
    </style>
    
</head>

<body>
    <div class="container">
        <div class="title">Create an Account</div>
        <form action="{{ route('sign-up') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="role">Role</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="" disabled selected>-- Select Role --</option>
                    <option value="user">User</option>
                    <option value="sr">Senior Resident</option>
                    <option value="donatur">Donatur</option>
                </select>
                @error('role')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="John Doe" required>
                @error('name')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group">
                <label for="email">Your Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="john@gmail.com">
                @error('email')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group">
                <label for="phone">Your Phone</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', ) }}" placeholder="62xxxxxxxxx" required>
                @error('phone')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Your password" required>
                @error('password')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Repeat Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repeat your password" required>
                @error('password_confirmation')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn">Create an Account</button>
        </form>
        <a href="{{ route('login') }}" class="link">Already have an account? Login!</a>
    </div>
</body>

</html> --}}

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Register</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href= "{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

</head>
<body class="bg-gradient-primary">
    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-7 col-md-9"> <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-12"> <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                                    </div>
                                    <form class="user" action="{{ route('sign-up') }}" method="POST">
                                        @csrf
                                        {{-- Role (Dropdown) --}}
                                        <div class="form-group">
                                            <select dusk="role" id="role" name="role" class="form-control" id="role" required style="border-radius: 50px; height: 50px;">
                                                <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Select Role --</option>
                                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                                                <option value="sr" {{ old('role') == 'sr' ? 'selected' : '' }}>Senior Resident</option>
                                                <option value="donatur" {{ old('role') == 'donatur' ? 'selected' : '' }}>Donatur</option>
                                            </select>
                                            @error('role')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        {{-- Name --}}
                                        <div class="form-group">
                                            <input dusk="name" id="name" type="text" class="form-control form-control-user" name="name"
                                                placeholder="Your Name" value="{{ old('name') }}" required>
                                            @error('name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        {{-- Email --}}
                                        <div class="form-group">
                                            <input dusk="email" id="email" type="email" class="form-control form-control-user" name="email"
                                                placeholder="Email Address" value="{{ old('email') }}">
                                            @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        {{-- Phone --}}
                                        <div class="form-group">
                                            <input dusk="phone" id="phone" type="number" class="form-control form-control-user" name="phone"
                                                placeholder="62xxxxxxxxx" value="{{ old('phone') }}" required>
                                            @error('phone')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        {{-- Password & Confirmation --}}
                                        <div class="form-group row">
                                            <div class="col-sm-6 mb-3 mb-sm-0">
                                                <input dusk="password" id="password" type="password" class="form-control form-control-user" name="password"
                                                    placeholder="Password" required>
                                                @error('password')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-sm-6">
                                                <input dusk="password_confirmation" id="password_confirmation"type="password" class="form-control form-control-user"
                                                    name="password_confirmation" placeholder="Repeat Password" required>
                                                @error('password_confirmation')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Create an Account
                                        </button>
                                    </form>

                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="{{ route('login') }}">Already have an account? Login!</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</body>


    <!-- Bootstrap core JavaScript-->
    <script src= "{{ asset("vendor/jquery/jquery.min.js")}}"></script>
    <script src="{{ asset("vendor/bootstrap/js/bootstrap.bundle.min.js")}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset("vendor/jquery-easing/jquery.easing.min.js")}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset("js/sb-admin-2.min.js")}}"></script>

</body>

</html>