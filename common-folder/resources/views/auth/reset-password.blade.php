<x-guest-layout>
    <style>
        /* Container to wrap the form nicely */
        .password-reset-container {
          max-width: 420px;
          margin: 3rem auto;
          background: #fff;
          padding: 2rem 2.5rem;
          border-radius: 8px;
          box-shadow: 0 4px 15px rgba(0,0,0,0.1);
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          color: #2d3748;
        }

        /* Labels */
        .password-reset-label {
          display: block;
          font-weight: 600;
          margin-bottom: 0.5rem;
          color: #1a202c;
        }

        /* Inputs */
        .password-reset-input {
          width: 100%;
          padding: 0.6rem 0.75rem;
          font-size: 1rem;
          border: 1.5px solid #cbd5e0;
          border-radius: 6px;
          transition: border-color 0.3s ease;
        }

        .password-reset-input:focus {
          outline: none;
          border-color: #4c51bf;
          box-shadow: 0 0 0 3px rgba(76, 81, 191, 0.3);
        }

        /* Error messages */
        .password-reset-error {
          margin-top: 0.3rem;
          font-size: 0.875rem;
          color: #e53e3e;
        }

        /* Spacing between input groups */
        .password-reset-group {
          margin-top: 1.5rem;
        }

        /* Submit button container */
        .password-reset-submit-wrapper {
          display: flex;
          justify-content: flex-end;
          margin-top: 2rem;
        }

        /* Button styling */
        .password-reset-button {
          background-color: #4c51bf;
          color: #fff;
          font-weight: 600;
          border: none;
          padding: 0.6rem 1.6rem;
          font-size: 1rem;
          border-radius: 6px;
          cursor: pointer;
          transition: background-color 0.3s ease;
        }

        .password-reset-button:hover {
          background-color: #434190;
        }

        .password-reset-button:focus {
          outline: none;
          box-shadow: 0 0 0 3px rgba(76, 81, 191, 0.5);
        }
    </style>

    <div class="password-reset-container">
        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div class="password-reset-group">
                <label for="email" class="password-reset-label">{{ __('Email') }}</label>
                <input id="email" 
                       class="password-reset-input" 
                       type="email" 
                       name="email" 
                       value="{{ old('email', $request->email) }}" 
                       required autofocus autocomplete="username" />
                @if ($errors->has('email'))
                    <div class="password-reset-error">{{ $errors->first('email') }}</div>
                @endif
            </div>

            <!-- Password -->
            <div class="password-reset-group">
                <label for="password" class="password-reset-label">{{ __('Password') }}</label>
                <input id="password" 
                       class="password-reset-input" 
                       type="password" 
                       name="password" 
                       required autocomplete="new-password" />
                @if ($errors->has('password'))
                    <div class="password-reset-error">{{ $errors->first('password') }}</div>
                @endif
            </div>

            <!-- Confirm Password -->
            <div class="password-reset-group">
                <label for="password_confirmation" class="password-reset-label">{{ __('Confirm Password') }}</label>
                <input id="password_confirmation" 
                       class="password-reset-input" 
                       type="password" 
                       name="password_confirmation" 
                       required autocomplete="new-password" />
                @if ($errors->has('password_confirmation'))
                    <div class="password-reset-error">{{ $errors->first('password_confirmation') }}</div>
                @endif
            </div>

            <div class="password-reset-submit-wrapper">
                <button type="submit" class="password-reset-button">
                    {{ __('Reset Password') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
