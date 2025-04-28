<!DOCTYPE html>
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
                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="john@gmail.com" required>
                @error('email')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group">
                <label for="phone">Your Phone</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="+62xxxxxxxxxx" required>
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

</html>
