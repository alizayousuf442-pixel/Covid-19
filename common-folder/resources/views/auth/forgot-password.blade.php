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
    .forgot-container {
      position: relative;
      z-index: 10;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1rem;
    }

    /* Card */
    .forgot-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 1rem;
      padding: 2.5rem 2rem;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
      transition: box-shadow 0.3s ease, transform 0.2s ease;
    }

    .forgot-card:hover {
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
      transform: translateY(-2px);
    }

    /* Heading & Description */
    .forgot-card h2 {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      color: #222;
      margin-bottom: 1.2rem;
    }

    .forgot-description {
      color: #444;
      font-size: 0.95rem;
      line-height: 1.5;
      text-align: center;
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
    input[type="email"] {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.8px solid #ddd;
      border-radius: 0.5rem;
      font-size: 1rem;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
      margin-bottom: 1rem;
      background-color: #fff;
    }

    input[type="email"]:hover,
    input[type="email"]:focus {
      border-color: #0dcaf0;
      box-shadow: 0 0 6px #0dcaf0;
      outline: none;
    }

    /* Button */
    button,
    .forgot-card x-primary-button {
      background-color: #0dcaf0;
      color: #fff;
      padding: 0.8rem 1.5rem;
      font-size: 1.1rem;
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

    /* Session Status */
    .session-status {
      background-color: #d4edda;
      color: #155724;
      padding: 0.75rem;
      border-radius: 0.5rem;
      margin-bottom: 1rem;
      font-size: 0.9rem;
      text-align: center;
      font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .forgot-card {
        max-width: 90%;
        padding: 2rem 1.5rem;
      }
    }

    @media (max-width: 480px) {
      .forgot-card {
        max-width: 95%;
        padding: 1.5rem 1rem;
      }
      .forgot-card h2 {
        font-size: 1.8rem;
      }
      button {
        font-size: 1rem;
      }
    }
  </style>

  <!-- Background -->
  <div class="bg-image"></div>

  <!-- Forgot Password Form -->
  <div class="forgot-container">
    <div class="forgot-card">
      <h2>{{ __('Forgot Password') }}</h2>
      <div class="forgot-description">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
      </div>

      <!-- Session Status -->
      <x-auth-session-status class="session-status" :status="session('status')" />

      <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
          <x-input-label for="email" :value="__('Email')" />
          <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
          <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
          <button type="submit">
            {{ __('Email Password Reset Link') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</x-guest-layout>
