<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Eyefit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Form Container */
        .registration-container {
            background: rgba(15, 15, 35, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h1 {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #a0a0a0;
            font-size: 16px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            position: relative;
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            display: block;
            color: #e0e0e0;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group label .required {
            color: #ff6b6b;
            margin-left: 3px;
        }

        /* Input Fields */
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #e0e0e0;
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group input::placeholder,
        .form-group select::placeholder {
            color: #606060;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #00d4ff;
            background: rgba(0, 212, 255, 0.05);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.2);
            transform: translateY(-2px);
        }

        .form-group input:hover,
        .form-group select:hover {
            border-color: rgba(0, 212, 255, 0.5);
        }

        /* Error Styling */
        .form-group input.error,
        .form-group select.error {
            border-color: #ff6b6b;
            background: rgba(255, 107, 107, 0.05);
        }

        .form-group input.success,
        .form-group select.success {
            border-color: #00d4ff;
            background: rgba(0, 212, 255, 0.05);
        }

        .error-message {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 5px;
            display: none;
            animation: shake 0.3s ease;
        }

        .error-message.show {
            display: block;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* Profile Picture Upload */
        .profile-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid rgba(0, 212, 255, 0.5);
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }

        .profile-preview:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(0, 212, 255, 0.5);
        }

        .profile-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-preview .placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 212, 255, 0.1);
            color: #00d4ff;
            font-size: 40px;
        }

        .profile-upload input[type="file"] {
            display: none;
        }

        .upload-label {
            padding: 10px 25px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            color: white;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .upload-label:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 212, 255, 0.4);
        }

        /* Gender Radio Buttons */
        .gender-options {
            display: flex;
            gap: 15px;
            margin-top: 8px;
        }

        .gender-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .gender-option input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: #00d4ff;
            cursor: pointer;
        }

        .gender-option span {
            color: #e0e0e0;
            font-size: 14px;
        }

        /* Password Strength Indicator */
        .password-strength {
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .password-strength.weak .password-strength-bar {
            width: 33%;
            background: #ff6b6b;
        }

        .password-strength.medium .password-strength-bar {
            width: 66%;
            background: #ffd93d;
        }

        .password-strength.strong .password-strength-bar {
            width: 100%;
            background: #00d4ff;
        }

        .password-strength-text {
            font-size: 12px;
            color: #a0a0a0;
            margin-top: 5px;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 20px;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 212, 255, 0.5);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .submit-btn:disabled {
            background: #404040;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Terms & Conditions */
        .terms-section {
            margin-top: 20px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            cursor: pointer;
        }

        .terms-checkbox input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #00d4ff;
            margin-top: 2px;
            cursor: pointer;
        }

        .terms-checkbox label {
            color: #a0a0a0;
            font-size: 14px;
            line-height: 1.5;
        }

        .terms-checkbox label a {
            color: #00d4ff;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .terms-checkbox label a:hover {
            color: #7b2cbf;
            text-decoration: underline;
        }

        /* Success Message */
        .success-message {
            display: none;
            padding: 20px;
            background: rgba(0, 212, 255, 0.1);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 12px;
            color: #00d4ff;
            text-align: center;
            margin-top: 20px;
            animation: fadeInUp 0.5s ease;
        }

        .success-message.show {
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .registration-container {
                padding: 30px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: span 1;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .profile-preview {
                width: 100px;
                height: 100px;
            }
        }

        /* Floating Labels Animation */
        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label,
        .form-group select:focus + label,
        .form-group select:not([value=""]) + label {
            transform: translateY(-25px);
            font-size: 12px;
            color: #00d4ff;
        }

        /* Input Icon */
        .input-icon {
            position: absolute;
            right: 15px;
            top: 42px;
            color: #606060;
            transition: all 0.3s ease;
        }

        .form-group input:focus ~ .input-icon {
            color: #00d4ff;
        }

        /* Country Select */
        .form-group select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2300d4ff' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
        }

        /* 🔥 DYNAMIC MIDDLE BUTTON - Main Focus */
        .submit-button-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 30px 0;
            position: relative;
        }

        .submit-btn {
            position: relative;
            padding: 18px 60px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 
                0 10px 40px rgba(0, 212, 255, 0.4),
                0 0 0 0 rgba(0, 212, 255, 0.5);
            overflow: hidden;
            z-index: 1;
            animation: pulse 2s ease-in-out infinite;
        }

        /* Button Glow Effect */
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
            z-index: -1;
        }

        .submit-btn:hover::before {
            transform: translateX(100%);
        }

        /* Button Hover Effects */
        .submit-btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 
                0 15px 50px rgba(0, 212, 255, 0.6),
                0 0 0 10px rgba(0, 212, 255, 0.1);
        }

        .submit-btn:active {
            transform: translateY(-2px) scale(1.02);
        }

        /* Pulsing Animation */
        @keyframes pulse {
            0%, 100% {
                box-shadow: 
                    0 10px 40px rgba(0, 212, 255, 0.4),
                    0 0 0 0 rgba(0, 212, 255, 0.5);
            }
            50% {
                box-shadow: 
                    0 10px 40px rgba(0, 212, 255, 0.6),
                    0 0 0 15px rgba(0, 212, 255, 0);
            }
        }

        /* Ripple Effect */
        .ripple {
            position: absolute;
            background: rgba(255, 255, 255, 0.3);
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

        /* Button Loading State */
        .submit-btn.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .submit-btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Terms & Conditions */
        .terms-section {
            margin-top: 20px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            cursor: pointer;
        }

        .terms-checkbox input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #00d4ff;
            margin-top: 2px;
            cursor: pointer;
        }

        .terms-checkbox label {
            color: #a0a0a0;
            font-size: 14px;
            line-height: 1.5;
        }

        .terms-checkbox label a {
            color: #00d4ff;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .terms-checkbox label a:hover {
            color: #7b2cbf;
            text-decoration: underline;
        }

        /* Success Message */
        .success-message {
            display: none;
            padding: 20px;
            background: rgba(0, 212, 255, 0.1);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 12px;
            color: #00d4ff;
            text-align: center;
            margin-top: 20px;
            animation: fadeInUp 0.5s ease;
        }

        .success-message.show {
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .registration-container {
                padding: 30px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: span 1;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .profile-preview {
                width: 100px;
                height: 100px;
            }

            .submit-btn {
                padding: 16px 40px;
                font-size: 16px;
            }
        }



        /* 🔥 Dynamic Login Button */
        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2cbf 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 40px rgba(0, 212, 255, 0.4);
            position: relative;
            overflow: hidden;
            animation: pulse 2s ease-in-out infinite;
        }

        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .login-btn:hover::before {
            left: 100%;
        }

        .login-btn:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 50px rgba(0, 212, 255, 0.6);
        }

        .login-btn:active {
            transform: translateY(-2px) scale(1.01);
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 10px 40px rgba(0, 212, 255, 0.4);
            }
            50% {
                box-shadow: 0 10px 40px rgba(0, 212, 255, 0.6),
                            0 0 0 15px rgba(0, 212, 255, 0);
            }
        }

        /* 🔥 Dynamic Sign-Up Link */
        .signup-container {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            z-index: 1;
        }

        .signup-text {
            font-size: 16px;
            color: #e0e0e0;
            line-height: 1.6;
        }

        .signup-text a {
            color: #00d4ff;
            text-decoration: none;
            font-weight: 600;
            position: relative;
            transition: all 0.3s ease;
            padding: 5px 0;
        }

        /* Gradient Underline Effect */
        .signup-text a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #00d4ff 0%, #7b2cbf 100%);
            transition: width 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 2px;
        }

        .signup-text a:hover::before {
            width: 100%;
        }

        .signup-text a:hover {
            color: #7b2cbf;
            text-shadow: 0 0 10px rgba(0, 212, 255, 0.5);
            transform: translateY(-2px);
        }

        /* Glow Effect */
        .signup-text a.glow {
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% {
                text-shadow: 0 0 5px rgba(0, 212, 255, 0.5);
            }
            50% {
                text-shadow: 0 0 10px rgba(0, 212, 255, 0.8),
                            0 0 20px rgba(0, 212, 255, 0.5);
            }
        }

        
        /* Success Message */
        .success-message {
            display: none;
            padding: 20px;
            background: rgba(0, 212, 255, 0.1);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 12px;
            color: #00d4ff;
            text-align: center;
            margin-top: 20px;
            animation: fadeInUp 0.5s ease;
        }

        .success-message.show {
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                padding: 30px 20px;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .social-buttons {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Form Header -->
        <div class="form-header">
            <h1>Welcome Back!</h1>
            <p>Login to your Eyefit account</p>
        </div>

        <!-- Login Form -->
        <form id="registrationForm" novalidate>
            <!-- Personal Information -->
            <div class="form-grid">
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" placeholder="Enter email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                </div>

            </div>
             <!-- login Button -->
            <button type="submit" class="login-btn">Login</button>
        </form>
        <!-- Sign-Up Link -->
        <div class="signup-container">  
            <p class="signup-text">Don't have an account? <a href="/registration" class="glow">Sign Up</a></p>  
        </div>   
    </div>
</body>
</html>
