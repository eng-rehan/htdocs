<?php
require_once 'config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);
        
        if (empty($email) || empty($password)) {
            $error = 'Please fill in all fields.';
        } else {
            // Check if user exists
            $user = $db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
            
            if ($user && password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_role'] = 'buyer'; // All users are buyers in single seller model
                
                // Update last login
                $db->update('users', ['updated_at' => date('Y-m-d H:i:s')], 'id = ?', [$user['id']]);
                
                // Set remember me cookie
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 days
                    // Store token in database (you'd need a remember_tokens table)
                }
                
                // Set success message and redirect
                $_SESSION['login_success'] = 'Welcome back, ' . $user['first_name'] . '! You have been successfully logged in.';
                redirect('index.php');
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}

$csrfToken = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Security Scripts -->
    <script>
        document.addEventListener('contextmenu', function(e) { return true; });
        document.addEventListener('copy', function(e) { e.preventDefault(); });
        document.addEventListener('paste', function(e) { e.preventDefault(); });
        document.addEventListener('cut', function(e) { e.preventDefault(); });
        document.addEventListener('dragstart', function(e) { e.preventDefault(); });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F12' || 
                (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) ||
                (e.ctrlKey && e.key === 'u') ||
                (e.ctrlKey && e.key === 's')) {
                e.preventDefault();
            }
            if ((e.ctrlKey && (e.key === 'c' || e.key === 'a' || e.key === 'p')) && 
                !['INPUT', 'TEXTAREA'].includes(e.target.tagName)) {
                e.preventDefault();
            }
        });
    </script>

    <div class="login-container">
        <div class="login-wrapper">
            <!-- Left Side - Promotional -->
            <div class="login-left">
                <div class="promo-content">
                    <h2>Global B2B sourcing with</h2>
                    <h1>transaction security and great savings</h1>
                    <div class="promo-icons">
                        <div class="icon-item">
                            <i class="fas fa-globe"></i>
                            <span>Global Reach</span>
                        </div>
                        <div class="icon-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Worldwide Shipping</span>
                        </div>
                        <div class="icon-item">
                            <i class="fas fa-truck"></i>
                            <span>Fast Delivery</span>
                        </div>
                        <div class="icon-item">
                            <i class="fas fa-dollar-sign"></i>
                            <span>Great Savings</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="login-right">
                <div class="login-form-container">
                    <div class="form-header">
                        <a href="index.php" class="logo">
                            <div class="logo-icon">A</div>
                            Alibaba Clone
                        </a>
                        <div class="language-selector">
                            <select>
                                <option>English</option>
                                <option>Hindi</option>
                                <option>Spanish</option>
                            </select>
                        </div>
                    </div>

                    <h2>Sign in or create account</h2>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <!-- Social Login -->
                    <div class="social-login">
                        <button class="social-btn google-btn">
                            <i class="fab fa-google"></i>
                            Continue with Google
                        </button>
                        <button class="social-btn facebook-btn">
                            <i class="fab fa-facebook-f"></i>
                            Continue with Facebook
                        </button>
                        <button class="social-btn linkedin-btn">
                            <i class="fab fa-linkedin-in"></i>
                            Continue with LinkedIn
                        </button>
                    </div>

                    <div class="separator">
                        <span>OR</span>
                    </div>

                    <!-- Login Form -->
                    <form method="POST" class="login-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        
                        <div class="form-group">
                            <input type="email" name="email" class="form-input" 
                                   placeholder="Enter your email address" required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>

                        <button type="submit" class="btn btn-primary btn-large">
                            Continue
                        </button>
                    </form>

                    <!-- Password Form (shown after email) -->
                    <form method="POST" class="password-form" style="display: none;">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <input type="hidden" name="email" id="password_email">
                        
                        <div class="form-group">
                            <div class="password-group">
                                <input type="password" name="password" class="form-input" id="password-input"
                                       placeholder="Enter your password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="password-icon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember">
                                Remember me
                            </label>
                            <a href="#" class="forgot-password">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large">
                            Sign in
                        </button>
                    </form>

                    <div class="form-footer">
                        <p>Don't have an account? <a href="register.php">Create account</a></p>
                        <div class="qr-signin">
                            <span>Sign in with QR code</span>
                            <i class="fas fa-qrcode"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .login-left {
            background: linear-gradient(135deg, #ff6600 0%, #ff8833 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .promo-content h2 {
            font-size: 18px;
            font-weight: 400;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .promo-content h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 40px;
            line-height: 1.3;
        }

        .promo-icons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .icon-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .icon-item i {
            font-size: 20px;
            width: 30px;
            text-align: center;
        }

        .login-right {
            padding: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-form-container {
            width: 100%;
            max-width: 400px;
        }

        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .form-header .logo {
            font-size: 20px;
        }

        .language-selector select {
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
        }

        .login-form-container h2 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #333;
        }

        .social-login {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .social-btn:hover {
            border-color: #ff6600;
            color: #ff6600;
        }

        .google-btn i {
            color: #4285f4;
        }

        .facebook-btn i {
            color: #1877f2;
        }

        .linkedin-btn i {
            color: #0077b5;
        }

        .separator {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }

        .separator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #ddd;
        }

        .separator span {
            background: white;
            padding: 0 20px;
            color: #999;
            font-size: 14px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #666;
            cursor: pointer;
        }

        .forgot-password {
            color: #ff6600;
            text-decoration: none;
            font-size: 14px;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .form-footer {
            text-align: center;
            margin-top: 30px;
        }

        .form-footer p {
            margin-bottom: 20px;
            color: #666;
        }

        .form-footer a {
            color: #ff6600;
            text-decoration: none;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .qr-signin {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #999;
            font-size: 14px;
            cursor: pointer;
        }

        .qr-signin:hover {
            color: #ff6600;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                margin: 20px;
            }

            .login-left {
                padding: 40px 20px;
            }

            .login-right {
                padding: 20px;
            }

            .promo-icons {
                grid-template-columns: 1fr;
            }
        }

        /* Password Group Styles */
        .password-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-group .form-input {
            padding-right: 50px;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 8px;
            border-radius: 4px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            background: rgba(0, 0, 0, 0.05);
            color: #333;
        }

        .password-toggle:focus {
            outline: none;
            background: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        .password-toggle i {
            font-size: 16px;
            transition: all 0.3s ease;
        }
    </style>

    <script>
        // Show password form when email is entered
        document.querySelector('.login-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = this.querySelector('input[name="email"]').value;
            if (email) {
                document.getElementById('password_email').value = email;
                document.querySelector('.login-form').style.display = 'none';
                document.querySelector('.password-form').style.display = 'block';
            }
        });

        // Social login handlers
        document.querySelectorAll('.social-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Social login integration would be implemented here');
            });
        });

        // QR code signin
        document.querySelector('.qr-signin').addEventListener('click', function() {
            alert('QR code signin would be implemented here');
        });

        // Password toggle functionality
        function togglePassword() {
            const passwordInput = document.getElementById('password-input');
            const passwordIcon = document.getElementById('password-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                passwordIcon.className = 'fas fa-eye';
            }
        }
    </script>
</body>
</html>
