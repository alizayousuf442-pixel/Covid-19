<x-guest-layout>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

    /* Base styles */
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      width: 100%;
      font-family: 'Inter', sans-serif;
      background: #000;
    }

    /* Fullscreen Background */
    .bg-image {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('{{ asset("user/images/Covid.jpeg") }}') no-repeat center center;
      background-size: cover;
      filter: brightness(0.6);
      z-index: 0;
    }

    /* Centered container */
    .register-container {
      position: relative;
      z-index: 10;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1rem;
    }

    /* Card */
    .register-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 1rem;
      padding: 2.5rem 2rem;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
      transition: box-shadow 0.3s ease, transform 0.2s ease;
    }

    .register-card:hover {
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
      transform: translateY(-2px);
    }

    .register-card h2 {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      color: #222;
      margin-bottom: 1.5rem;
    }

    /* Labels */
    label {
      font-weight: 600;
      color: #222;
      display: block;
      margin-bottom: 0.5rem;
    }

    /* Input Fields */
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.8px solid #ddd;
      border-radius: 0.5rem;
      font-size: 1rem;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
      margin-bottom: 1rem;
      background-color: #fff;
    }

    /* Cyan Hover and Focus */
    input[type="text"]:hover,
    input[type="email"]:hover,
    input[type="password"]:hover,
    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus {
      border-color: #0dcaf0;
      box-shadow: 0 0 6px #0dcaf0;
      outline: none; /* Removes purple outline */
    }

    /* Button */
    button,
    .register-card x-primary-button {
      background-color: #0dcaf0;
      color: #fff;
      padding: 0.8rem 1.5rem;
      font-size: 1.15rem;
      font-weight: 700;
      border: none;
      border-radius: 0.75rem;
      width: 100%;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
      margin-top: 1rem;
      box-shadow: 0 5px 15px rgba(13, 202, 240, 0.4);
    }

    button:hover,
    button:focus,
    button:active {
      background-color: #0bb8db;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(11, 184, 219, 0.6);
      outline: none;
    }

    /* Links */
    a {
      color: #0dcaf0;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    a:hover {
      color: #0bb8db;
      text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .register-card {
        max-width: 90%;
        padding: 2rem 1.5rem;
      }
    }

    @media (max-width: 480px) {
      .register-card {
        max-width: 95%;
        padding: 1.5rem 1rem;
      }
      .register-card h2 {
        font-size: 1.8rem;
      }
      button {
        font-size: 1rem;
      }
    }
  </style>

  <!-- Background -->
  <div class="bg-image"></div>

  <!-- Register Form -->
  <div class="register-container">
    <div class="register-card">
      <h2>{{ __('Register') }}</h2>
      <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
          <x-input-label for="name" :value="__('Name')" />
          <x-text-input id="name" class="block mt-1 w-full"
                        type="text" name="name" :value="old('name')"
                        required autofocus autocomplete="name" />
          <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
          <x-input-label for="email" :value="__('Email')" />
          <x-text-input id="email" class="block mt-1 w-full"
                        type="email" name="email" :value="old('email')"
                        required autocomplete="username" />
          <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
          <x-input-label for="password" :value="__('Password')" />
          <x-text-input id="password" class="block mt-1 w-full"
                        type="password" name="password"
                        required autocomplete="new-password" />
          <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
          <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
          <x-text-input id="password_confirmation" class="block mt-1 w-full"
                        type="password" name="password_confirmation"
                        required autocomplete="new-password" />
          <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Footer -->
        <div class="d-flex items-center justify-between text-center mt-4">
          <a class="underline text-sm hover:text-cyan-300" href="{{ route('login') }}">
            {{ __('Already registered?') }}
          </a>
          <button type="submit">
            {{ __('Register') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</x-guest-layout>
