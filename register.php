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
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $phone = sanitize($_POST['phone'] ?? '');
        
        // Validation
        if (empty($name) || empty($email) || empty($password) || 
            empty($confirm_password) || empty($phone)) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } elseif (strlen($phone) < 10) {
            $error = 'Please enter a valid phone number.';
        } else {
            // Check if email already exists
            $existingUser = $db->fetch("SELECT id FROM users WHERE email = ?", [$email]);
            
            if ($existingUser) {
                $error = 'An account with this email already exists.';
            } else {
                // Create user
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                $userId = $db->insert('users', [
                    'email' => $email,
                    'password' => $hashedPassword,
                    'first_name' => $name,
                    'last_name' => '',
                    'company_name' => null,
                    'phone' => $phone,
                    'country' => 'India',
                    'trade_role' => 'buyer',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                if ($userId) {
                    // Auto login
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_role'] = 'buyer';
                    
                    $_SESSION['register_success'] = 'Welcome! Your account has been created successfully.';
                    redirect('index.php');
                } else {
                    $error = 'Registration failed. Please try again.';
                }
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
    <title>Register - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/header-mobile.css">
</head>
<body class="register-page">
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

    <?php include 'includes/header.php'; ?>

    <style>
        /* Ensure index.php header styles work on register page */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
    </style>

    <div class="register-container">
        <!-- Main Content -->
        <main class="register-main">
            <div class="container">
                <div class="register-form-container">
                    <h1>Create Account</h1>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="POST" class="register-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        
                        <!-- Full Name -->
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-input" 
                                   placeholder="Enter your full name" required
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-input" 
                                   placeholder="Enter your email address" required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label class="form-label">Password *</label>
                            <div class="password-group">
                                <input type="password" name="password" class="form-input" id="password-input"
                                       placeholder="Enter password (min. 6 characters)" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password-input', 'password-icon')">
                                    <i class="fas fa-eye" id="password-icon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group">
                            <label class="form-label">Confirm Password *</label>
                            <div class="password-group">
                                <input type="password" name="confirm_password" class="form-input" id="confirm-password-input"
                                       placeholder="Re-enter your password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('confirm-password-input', 'confirm-password-icon')">
                                    <i class="fas fa-eye" id="confirm-password-icon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone" class="form-input" 
                                   placeholder="Enter your phone number" required
                                   value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary btn-large">
                            <i class="fas fa-user-plus"></i>
                            Register Now
                        </button>
                    </form>

                    <!-- Footer Links -->
                    <div class="form-footer">
                        <p>Already have an account? <a href="login.php">Sign in</a></p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        .register-container {
            min-height: 100vh;
            background: #f5f5f5;
            padding-top: 20px;
        }

        .register-main {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-main .container {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            padding: 0;
        }

        .register-form-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .register-form-container h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            color: #111;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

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
            border-radius: 6px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .password-toggle i {
            font-size: 16px;
        }

        .btn-large {
            width: 100%;
            padding: 14px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }

        .btn-large:hover {
            background: #5568d3;
        }

        .btn-large:active {
            background: #4557c2;
        }

        .form-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 2px solid #e0e0e0;
        }

        .form-footer p {
            color: #666;
            font-size: 15px;
        }

        .form-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }

        @media (max-width: 768px) {
            .register-container {
                padding-top: 20px;
            }

            .register-main {
                padding: 20px 15px;
            }

            .register-form-container {
                padding: 30px 25px;
            }

            .register-form-container h1 {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .register-container {
                padding-top: 15px;
            }

            .register-main {
                padding: 15px;
            }

            .register-form-container {
                padding: 25px 20px;
            }

            .register-form-container h1 {
                font-size: 22px;
            }

            .form-input {
                padding: 11px 12px;
                font-size: 14px;
            }

            .btn-large {
                padding: 12px;
                font-size: 14px;
            }
        }
    </style>

    <script>
        // Form validation
        document.querySelector('.register-form').addEventListener('submit', function(e) {
            const name = this.querySelector('input[name="name"]').value;
            const email = this.querySelector('input[name="email"]').value;
            const password = this.querySelector('input[name="password"]').value;
            const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
            const phone = this.querySelector('input[name="phone"]').value;
            
            if (name.trim().length < 2) {
                e.preventDefault();
                alert('Please enter your full name!');
                return false;
            }
            
            if (!email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                e.preventDefault();
                alert('Please enter a valid email address!');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
                return false;
            }
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (phone.length < 10) {
                e.preventDefault();
                alert('Please enter a valid phone number (at least 10 digits)!');
                return false;
            }
        });

        // Password toggle functionality
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const passwordIcon = document.getElementById(iconId);
            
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
