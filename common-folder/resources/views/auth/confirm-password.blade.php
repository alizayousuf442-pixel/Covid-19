<x-guest-layout>
    <style>
        /* Container styling */
        .confirmation-container {
          max-width: 400px;
          margin: 3rem auto;
          background-color: #fff;
          padding: 2rem;
          border-radius: 8px;
          box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          color: #333;
        }

        /* Message text */
        .confirmation-message {
          margin-bottom: 1.5rem;
          font-size: 1.1rem;
          text-align: center;
          color: #4a5568; 
          font-weight: 600;
        }

        /* Label styling */
        .confirmation-label {
          display: block;
          margin-bottom: 0.5rem;
          font-weight: 600;
          color: #2d3748;
        }

        /* Input field styling */
        .confirmation-input {
          width: 100%;
          padding: 0.6rem 0.75rem;
          font-size: 1rem;
          border: 1.5px solid #cbd5e0;
          border-radius: 6px;
          transition: border-color 0.3s ease;
        }

        .confirmation-input:focus {
          outline: none;
          border-color: #4c51bf;
          box-shadow: 0 0 0 3px rgba(76, 81, 191, 0.3);
        }

        /* Error messages */
        .confirmation-error {
          margin-top: 0.5rem;
          color: #e53e3e;
          font-size: 0.875rem;
        }

        /* Button container */
        .confirmation-button-wrapper {
          margin-top: 1.75rem;
          text-align: right;
        }

        /* Button styling */
        .confirmation-button {
          background-color: #4c51bf;
          color: white;
          font-weight: 600;
          border: none;
          padding: 0.6rem 1.4rem;
          font-size: 1rem;
          border-radius: 6px;
          cursor: pointer;
          transition: background-color 0.3s ease;
        }

        .confirmation-button:hover {
          background-color: #434190;
        }

        .confirmation-button:focus {
          outline: none;
          box-shadow: 0 0 0 3px rgba(76, 81, 191, 0.5);
        }
    </style>

    <div class="confirmation-container">
        <div class="confirmation-message">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <!-- Password -->
            <div>
                <label for="password" class="confirmation-label">{{ __('Password') }}</label>

                <input id="password"
                       class="confirmation-input"
                       type="password"
                       name="password"
                       required autocomplete="current-password" />

                @if ($errors->has('password'))
                    <div class="confirmation-error">
                        {{ $errors->first('password') }}
                    </div>
                @endif
            </div>

            <div class="confirmation-button-wrapper">
                <button type="submit" class="confirmation-button">
                    {{ __('Confirm') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
