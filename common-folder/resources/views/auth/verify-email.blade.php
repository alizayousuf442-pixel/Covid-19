<x-guest-layout>
    <style>
        /* Container message */
        .verification-message {
          margin-bottom: 1rem;
          font-size: 1rem;
          color: #4a5568; /* gray-600 */
          line-height: 1.5;
        }

        /* Success status message */
        .verification-status {
          margin-bottom: 1rem;
          font-weight: 600;
          font-size: 0.9rem;
          color: #2f855a; /* green-600 */
        }

        /* Container for the two forms/buttons */
        .verification-actions {
          margin-top: 1rem;
          display: flex;
          justify-content: space-between;
          align-items: center;
          gap: 1rem;
          flex-wrap: wrap;
        }

        /* Primary button */
        .primary-button {
          background-color: #4c51bf; /* indigo-600 */
          color: white;
          font-weight: 600;
          border: none;
          padding: 0.5rem 1.25rem;
          font-size: 1rem;
          border-radius: 6px;
          cursor: pointer;
          transition: background-color 0.3s ease;
          user-select: none;
          min-width: 180px;
          text-align: center;
        }

        .primary-button:hover {
          background-color: #434190; /* darker indigo */
        }

        .primary-button:focus {
          outline: none;
          box-shadow: 0 0 0 3px rgba(76, 81, 191, 0.5);
        }

        /* Secondary logout button */
        .logout-button {
          background: none;
          border: none;
          color: #4a5568; /* gray-600 */
          font-size: 0.875rem;
          text-decoration: underline;
          cursor: pointer;
          border-radius: 4px;
          padding: 0;
          user-select: none;
          transition: color 0.3s ease;
          min-width: 100px;
          text-align: center;
        }

        .logout-button:hover {
          color: #1a202c; /* gray-900 */
        }

        .logout-button:focus {
          outline: none;
          box-shadow: 0 0 0 2px #667eea; /* indigo focus ring */
          background-color: #ebf4ff;
        }
    </style>

    <div class="verification-message">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="verification-status">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="verification-actions">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="primary-button">
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout-button">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
