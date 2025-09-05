<x-guest-layout>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

    /* Base styles */
    html, body {
      margin: 0; padding: 0;
      height: 100%; width: 100%;
      font-family: 'Inter', sans-serif;
      background: #000;
    }

    /* Fullscreen Background */
    .bg-image {
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: url('{{ asset("user/images/Covid.jpeg") }}') no-repeat center center;
      background-size: cover;
      filter: brightness(0.6);
      z-index: 0;
    }

    /* Centered login container */
    .login-container {
      position: relative;
      z-index: 10;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1rem;
    }

    /* Login card */
    .login-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 1rem;
      padding: 2.5rem 2rem;
      max-width: 420px;
      width: 100%;
      box-shadow: 0 10px 30px rgba(0,0,0,0.4);
      transition: all 0.3s ease;
    }

    .login-card:hover {
      box-shadow: 0 15px 40px rgba(0,0,0,0.5);
    }

    /* Label */
    label {
      font-weight: 600;
      color: #222;
      display: block;
      margin-bottom: 0.5rem;
    }

    /* Inputs */
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.8px solid #ddd;
      border-radius: 0.5rem;
      font-size: 1rem;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
      margin-bottom: 1rem;
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-color: #0dcaf0;
      box-shadow: 0 0 6px #0dcaf0;
    }

    /* Button */
    button {
      background-color: #0dcaf0;
      color: #fff;
      padding: 0.8rem 1.5rem;
      font-size: 1.15rem;
      font-weight: 700;
      border: none;
      border-radius: 0.75rem;
      width: 100%;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    button:hover {
      background-color: #0bb8db;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(11, 184, 219, 0.6);
    }

    /* Links */
    a {
      color: #0dcaf0;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
      display: inline-block;
      margin-top: 1rem;
      text-align: center;
    }

    a:hover {
      color: #0bb8db;
      text-decoration: underline;
    }

    /* Remember me */
    .remember-label {
      color: #444;
      font-size: 0.95rem;
    }

    /* Status & Errors */
    .session-status, .error-messages {
      margin-bottom: 1rem;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      font-weight: 600;
      font-size: 0.9rem;
    }
    .session-status {
      background-color: #d4edda;
      color: #155724;
    }
    .error-messages {
      background-color: #f8d7da;
      color: #721c24;
    }

    /* RESPONSIVENESS */
    @media (max-width: 768px) {
      .login-card {
        max-width: 90%;
        padding: 2rem 1.5rem;
      }
    }

    @media (max-width: 480px) {
      .login-card {
        max-width: 95%;
        padding: 1.5rem 1rem;
      }
      button {
        font-size: 1rem;
      }
    }
  </style>

  <!-- Background -->
  <div class="bg-image"></div>

  <!-- Login Form -->
  <div class="login-container">
    <div class="login-card">

      <!-- Success Alert (After Registration) -->
      @if(session('success'))
        <div class="session-status bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
      @endif

      <!-- Session Status -->
      <x-auth-session-status class="session-status" :status="session('status')" />

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-5">
          <label for="email">Email</label>
          <x-text-input id="email" class="block mt-1 w-full"
            type="email" name="email"
            :value="old('email')" required autofocus
            autocomplete="username" />
          <x-input-error :messages="$errors->get('email')" class="error-messages" />
        </div>

        <!-- Password -->
        <div class="mb-5">
          <label for="password">Password</label>
          <x-text-input id="password" class="block mt-1 w-full"
            type="password" name="password"
            required autocomplete="current-password" />
          <x-input-error :messages="$errors->get('password')" class="error-messages" />
        </div>

        <!-- Remember Me -->
        <div class="mb-5 flex items-center gap-2">
          <input id="remember_me" type="checkbox" name="remember"
            class="rounded border-gray-300 text-cyan-400 shadow-sm focus:ring-cyan-300" />
          <label for="remember_me" class="remember-label">{{ __('Remember me') }}</label>
        </div>

        <!-- Forgot Password & Register Link -->
        <div class="flex flex-col space-y-3 text-center">
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Forgot your password?</a>
          @endif

          <a href="{{ route('register') }}" class="underline text-sm hover:text-cyan-300">
            {{ __("Don't have an account? Register") }}
          </a>

          <!-- Submit Button -->
          <button type="submit" class="mt-2">
            {{ __('Log in') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</x-guest-layout>
