<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
