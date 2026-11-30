<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Warung Kaos Inventory</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 40px 15px;
        }

        /* Top Left Blue Geometric Accent Shape */
        .bg-top-accent {
            position: absolute;
            top: 0;
            left: 0;
            width: 260px;
            height: 260px;
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            clip-path: polygon(0 0, 100% 0, 0 100%);
            z-index: 0;
        }

        /* Subtly Floating Shirt Background Icons */
        .bg-watermark {
            position: absolute;
            color: rgba(148, 163, 184, 0.12);
            z-index: 0;
            pointer-events: none;
        }
        .bg-watermark-1 { top: 10%; right: 12%; font-size: 5rem; transform: rotate(15deg); }
        .bg-watermark-2 { bottom: 15%; left: 8%; font-size: 6rem; transform: rotate(-10deg); }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            z-index: 1;
            position: relative;
        }

        /* Brand Logo Image */
        .brand-logo-img {
            max-height: 115px;
            width: auto;
            object-fit: contain;
            display: inline-block;
            filter: drop-shadow(0 4px 12px rgba(0,0,0,0.06));
        }

        .login-card {
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            background: #ffffff;
            padding: 32px 36px;
        }

        .tshirt-illustration-img {
            max-width: 320px;
            width: 100%;
            height: auto;
            margin: 24px auto 10px auto;
            display: block;
            filter: drop-shadow(0 12px 20px rgba(0,0,0,0.06));
        }

        .footer-text {
            color: #64748b;
            font-size: 0.85rem;
            margin-top: 24px;
        }
    </style>
</head>
<body>

    <!-- Background Accents -->
    <div class="bg-top-accent"></div>
    <i class="fa-solid fa-shirt bg-watermark bg-watermark-1"></i>
    <i class="fa-solid fa-shirt bg-watermark bg-watermark-2"></i>

    <div class="login-wrapper text-center">
        <!-- Logo Header -->
        <div class="mb-4">
            <a href="{{ route('login') }}" class="d-inline-block text-decoration-none">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Warung Kaos" class="brand-logo-img mb-2">
            </a>
            <p class="text-secondary small fw-medium mb-0">Sistem Manajemen Inventory</p>
        </div>

        <!-- Login Card -->
        <div class="login-card text-start">
            {{ $slot }}
        </div>

        <!-- Footer -->
        <p class="footer-text text-center mb-0">
            &copy; {{ date('Y') }} Warung Kaos. All rights reserved.
        </p>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
