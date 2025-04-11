<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
  }

  .container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
    margin: auto;
  }

  .header {
    font-size: 24px;
    font-weight: bold;
    color: #333;
    margin-bottom: 20px;
  }

  .form-container {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    padding: 20px;
  }

  .form-container h1 {
    font-size: 20px;
    margin-bottom: 20px;
    color: #333;
  }

  .form-group {
    margin-bottom: 15px;
  }

  .form-group label {
    display: block;
    margin-bottom: 5px;
    font-size: 14px;
    color: #333;
  }

  .form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
  }

  .form-group input:focus {
    border-color: #007bff;
    outline: none;
  }

  .form-group span {
    font-size: 12px;
    color: red;
  }

  .form-check {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
  }

  .form-check input {
    margin-right: 10px;
  }

  .form-check label {
    font-size: 14px;
    color: #555;
  }

  .btn {
    display: block;
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    text-align: center;
  }

  .btn:hover {
    background-color: #0056b3;
  }

  .text-center {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
  }

  .text-center a {
    color: #007bff;
    text-decoration: none;
  }

  .text-center a:hover {
    text-decoration: underline;
  }
</style>

<section>
  <div class="container">
    <span class="header">MelodyMania</span>
    <div class="form-container">
      <h1>Create an account</h1>
      <form action="{{ route('sign-up') }}" method="POST">
        @csrf
        {{-- Name --}}
        <div class="form-group">
          <label for="name">Your name</label>
          <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="John Doe" required>
          @error('name')
            <span>{{ $message }}</span>
          @enderror
        </div>
        {{-- /Name --}}

        {{-- Email --}}
        <div class="form-group">
          <label for="email">Your email</label>
          <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="john@gmail.com" required>
          @error('email')
            <span>{{ $message }}</span>
          @enderror
        </div>
        {{-- /Email --}}

        {{-- Password --}}
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" placeholder="Your password" required>
          @error('password')
            <span>{{ $message }}</span>
          @enderror
        </div>
        {{-- /Password --}}

        {{-- Repeat Password --}}
        <div class="form-group">
          <label for="password_confirmation">Repeat password</label>
          <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Your password"
            required>
          @error('password_confirmation')
            <span>{{ $message }}</span>
          @enderror
        </div>
        {{-- /Repeat Password --}}

        <div class="form-group">
          <label for="">Pilih role</label>
          <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Your password"
            required>
        </div>

        <div class="form-check">
          <input id="terms" type="checkbox" required>
          <label for="terms">I accept the <a href="#">Terms and Conditions</a></label>
        </div>

        <button type="submit" class="btn">Create an account</button>
        <p class="text-center">
          Already have an account? <a href="{{ route('login') }}">Login here</a>
        </p>
      </form>
    </div>
  </div>
</section>
