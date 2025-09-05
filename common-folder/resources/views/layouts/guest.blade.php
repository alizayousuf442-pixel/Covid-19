<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Covid') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js']) <!-- For Jetstream/Breeze -->
    <style>
        /* Reset */
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
            font-family: 'Inter', sans-serif;
            background: #000;
        }

        /* Background Image */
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

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80px;
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            position: relative;
            z-index: 50;
        }
        .navbar-brand {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        .navbar-brand span:first-child {
            color: #0dcaf0;
        }

        /* Auth container */
        .auth-container {
            position: relative;
            z-index: 10;
            min-height: calc(100vh - 80px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }

        /* Auth card */
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 1rem;
            padding: 2.5rem 2rem;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            transition: box-shadow 0.3s ease, transform 0.2s ease;
        }
        .auth-card:hover {
            box-shadow: 0 15px 40px rgba(0,0,0,0.5);
            transform: translateY(-2px);
        }
        .auth-card h2 {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 1.5rem;
        }

        /* Inputs */
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1.8px solid #ddd;
            border-radius: 0.5rem;
            font-size: 1rem;
            margin-bottom: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        input:focus {
            outline: none;
            border-color: #0dcaf0;
            box-shadow: 0 0 6px #0dcaf0;
        }

        /* Buttons */
        button, .auth-button {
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
            text-align: center;
        }
        button:hover, .auth-button:hover {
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
        }
        a:hover {
            color: #0bb8db;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .auth-card {
                max-width: 90%;
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .auth-card {
                max-width: 95%;
                padding: 1.5rem 1rem;
            }
            .auth-card h2 {
                font-size: 1.8rem;
            }
            button {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="bg-image"></div>

    <!-- Navbar -->
    <div class="navbar">
        <a class="navbar-brand" >
             <span class="emoji">🦠</span><span><span style="color:#0dcaf0;">C</span>ovid</span>
            
        </a>
    </div>

    <!-- Page Content -->
    <div class="auth-container">
        {{ $slot }}
    </div>
</body>
</html>
