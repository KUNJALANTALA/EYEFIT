<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eyefit Dark Navbar</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
            min-height: 100vh;
        }

        /* Navbar Container - Dark Theme */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background: rgba(15, 15, 35, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar.scrolled {
            padding: 10px 50px;
            background: rgba(10, 10, 25, 0.98);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.7);
        }

        /* Left Side - Logo */
        .navbar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .navbar-logo:hover {
            transform: scale(1.05);
        }

        .eyefit-image {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
            box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .eyefit-image:hover {
            transform: rotate(360deg);
            box-shadow: 0 6px 20px rgba(0, 212, 255, 0.6);
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }

        /* Center - Navigation Links */
        .navbar-nav {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .navbar-nav li {
            position: relative;
        }

        .navbar-nav a {
            text-decoration: none;
            color: #e0e0e0;
            font-weight: 500;
            font-size: 16px;
            padding: 10px 15px;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.5);
        }

        .navbar-nav a:hover::before {
            width: 100%;
        }

        .navbar-nav a:hover {
            color: #00d4ff;
            background: rgba(0, 212, 255, 0.1);
            text-shadow: 0 0 10px rgba(0, 212, 255, 0.5);
        }

        /* Right Side - Button */
        .navbar-btn {
            padding: 12px 30px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .navbar-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .navbar-btn:hover::before {
            left: 100%;
        }

        .navbar-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(0, 212, 255, 0.6);
        }

        .navbar-btn:active {
            transform: translateY(-1px);
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 10px;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: #e0e0e0;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .menu-toggle:hover span {
            background: #00d4ff;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .navbar {
                padding: 15px 20px;
            }

            .navbar-nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(15, 15, 35, 0.98);
                backdrop-filter: blur(10px);
                flex-direction: column;
                padding: 20px;
                gap: 10px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .navbar-nav.active {
                display: flex;
            }

            .navbar-nav a {
                display: block;
                padding: 15px;
                text-align: center;
            }

            .menu-toggle {
                display: flex;
            }

            .navbar-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
        }

        @media (max-width: 576px) {
            .navbar-logo {
                gap: 5px;
            }

            .eyefit-image {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .logo-text {
                font-size: 18px;
            }

            .navbar-btn {
                padding: 8px 15px;
                font-size: 12px;
            }
        }

        /* Animation Keyframes */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar {
            animation: fadeIn 0.5s ease;
        }

        /* Glow Effect */
        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 5px rgba(0, 212, 255, 0.5),
                            0 0 10px rgba(0, 212, 255, 0.3),
                            0 0 15px rgba(0, 212, 255, 0.1);
            }
            50% {
                box-shadow: 0 0 10px rgba(0, 212, 255, 0.8),
                            0 0 20px rgba(0, 212, 255, 0.5),
                            0 0 30px rgba(0, 212, 255, 0.3);
            }
        }

        .eyefit-image {
            animation: glow 3s ease-in-out infinite;
        }

        /* Ripple Effect */
        .ripple {
            position: absolute;
            background: rgba(0, 212, 255, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* Content for demonstration */
        .content {
            padding-top: 100px;
            text-align: center;
            color: #e0e0e0;
        }

        .content h1 {
            font-size: 48px;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .content p {
            font-size: 18px;
            color: #a0a0a0;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <!-- Left Side - Logo -->
        <div class="navbar-logo">
            <div class="eyefit-image">E</div>
            <span class="logo-text">Eyefit</span>
        </div>

        <!-- Center - Navigation Links -->
        <ul class="navbar-nav" id="navbarNav">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#glasses">Glasses</a></li>
            <li><a href="#contact">Contact Us</a></li>
        </ul>

        <!-- Right Side - Button -->
        <button class="navbar-btn" id="navbarBtn" ><a href="/login" class="btn-link">Login</a></button>
    </nav>

    <!-- Content for demonstration -->
    <div class="content">
        <h1>Welcome to Eyefit</h1>
        <p>Scroll down to see navbar effects</p>
    </div>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const navbarNav = document.querySelector('.navbar-nav');

        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                navbarNav.classList.toggle('active');
            });
        }

        // Ripple effect on button click
        const navbarBtn = document.getElementById('navbarBtn');
        navbarBtn.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });

        // Smooth scroll for nav links
        document.querySelectorAll('.navbar-nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>

</body>
</html>