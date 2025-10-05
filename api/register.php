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
        $country = sanitize($_POST['country'] ?? '');
        $trade_role = sanitize($_POST['trade_role'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $company_name = sanitize($_POST['company_name'] ?? '');
        $first_name = sanitize($_POST['first_name'] ?? '');
        $last_name = sanitize($_POST['last_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $agree_terms = isset($_POST['agree_terms']);
        
        // Validation
        if (empty($country) || empty($trade_role) || empty($email) || empty($password) || 
            empty($confirm_password) || empty($company_name) || empty($first_name) || 
            empty($last_name) || empty($phone)) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } elseif (!$agree_terms) {
            $error = 'Please agree to the terms and conditions.';
        } else {
            // Check if email already exists
            $existingUser = $db->fetch("SELECT id FROM users WHERE email = ?", [$email]);
            
            if ($existingUser) {
                $error = 'An account with this email already exists.';
            } else {
                // Create user
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $slug = generateSlug($company_name);
                
                $userId = $db->insert('users', [
                    'email' => $email,
                    'password' => $hashedPassword,
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'company_name' => $company_name,
                    'phone' => $phone,
                    'country' => $country,
                    'trade_role' => $trade_role,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                if ($userId) {
                    // Auto login
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                    $_SESSION['user_role'] = $trade_role;
                    
                    $success = 'Account created successfully! Redirecting...';
                    echo '<script>setTimeout(function(){ window.location.href = "index.php"; }, 2000);</script>';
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
    <title>Create Account - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Security Scripts -->
    <script>
        document.addEventListener('contextmenu', function(e) { e.preventDefault(); });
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

    <div class="register-container">
        <!-- Header -->
        <header class="register-header">
            <div class="container">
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
        </header>

        <!-- Main Content -->
        <main class="register-main">
            <div class="container">
                <div class="register-form-container">
                    <!-- Promotional Banner -->
                    <div class="promo-banner">
                        <div class="promo-left">
                            <i class="fas fa-hand-pointer"></i>
                            <span>FREE shipping on your first order</span>
                        </div>
                    </div>

                    <h1>Create an account</h1>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="POST" class="register-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        
                        <!-- Country/Region -->
                        <div class="form-group">
                            <label class="form-label">* Country / Region</label>
                            <select name="country" class="form-select" required>
                                <option value="">Select Country</option>
                                <option value="United States" <?php echo ($_POST['country'] ?? '') === 'United States' ? 'selected' : ''; ?>>🇺🇸 United States</option>
                                <option value="India" <?php echo ($_POST['country'] ?? '') === 'India' ? 'selected' : ''; ?>>🇮🇳 India</option>
                                <option value="United Kingdom" <?php echo ($_POST['country'] ?? '') === 'United Kingdom' ? 'selected' : ''; ?>>🇬🇧 United Kingdom</option>
                                <option value="Canada" <?php echo ($_POST['country'] ?? '') === 'Canada' ? 'selected' : ''; ?>>🇨🇦 Canada</option>
                                <option value="Australia" <?php echo ($_POST['country'] ?? '') === 'Australia' ? 'selected' : ''; ?>>🇦🇺 Australia</option>
                                <option value="Germany" <?php echo ($_POST['country'] ?? '') === 'Germany' ? 'selected' : ''; ?>>🇩🇪 Germany</option>
                                <option value="France" <?php echo ($_POST['country'] ?? '') === 'France' ? 'selected' : ''; ?>>🇫🇷 France</option>
                                <option value="Japan" <?php echo ($_POST['country'] ?? '') === 'Japan' ? 'selected' : ''; ?>>🇯🇵 Japan</option>
                                <option value="China" <?php echo ($_POST['country'] ?? '') === 'China' ? 'selected' : ''; ?>>🇨🇳 China</option>
                                <option value="Brazil" <?php echo ($_POST['country'] ?? '') === 'Brazil' ? 'selected' : ''; ?>>🇧🇷 Brazil</option>
                            </select>
                        </div>

                        <!-- Trade Role -->
                        <div class="form-group">
                            <label class="form-label">* Please select trade role</label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="trade_role" value="buyer" 
                                           <?php echo ($_POST['trade_role'] ?? 'buyer') === 'buyer' ? 'checked' : ''; ?> required>
                                    <span>Buyer</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="trade_role" value="seller"
                                           <?php echo ($_POST['trade_role'] ?? '') === 'seller' ? 'checked' : ''; ?>>
                                    <span>Seller</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="trade_role" value="both"
                                           <?php echo ($_POST['trade_role'] ?? '') === 'both' ? 'checked' : ''; ?>>
                                    <span>Both</span>
                                </label>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label">* Email</label>
                            <input type="email" name="email" class="form-input" 
                                   placeholder="Your email will be set as account name" required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label class="form-label">* Password</label>
                            <input type="password" name="password" class="form-input" 
                                   placeholder="Set the login password" required>
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group">
                            <label class="form-label">* Confirm password</label>
                            <input type="password" name="confirm_password" class="form-input" 
                                   placeholder="Enter your login password again to continue" required>
                        </div>

                        <!-- Company Name -->
                        <div class="form-group">
                            <label class="form-label">* Company Name</label>
                            <input type="text" name="company_name" class="form-input" 
                                   placeholder="Enter your company name here" required
                                   value="<?php echo htmlspecialchars($_POST['company_name'] ?? ''); ?>">
                        </div>

                        <!-- Full Name -->
                        <div class="form-group">
                            <label class="form-label">* Full name</label>
                            <div class="name-group">
                                <input type="text" name="first_name" class="form-input" 
                                       placeholder="Please enter your first name" required
                                       value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                                <input type="text" name="last_name" class="form-input" 
                                       placeholder="Please enter your last name" required
                                       value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="form-group">
                            <label class="form-label">* Tel</label>
                            <div class="phone-group">
                                <input type="text" name="country_code" class="form-input phone-input" 
                                       placeholder="1" value="1" readonly>
                                <input type="text" name="area_code" class="form-input phone-input" 
                                       placeholder="area" value="<?php echo htmlspecialchars($_POST['area_code'] ?? ''); ?>">
                                <input type="text" name="phone" class="form-input phone-input" 
                                       placeholder="phone number" required
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="agree_terms" required>
                                <span>I agree to the <a href="#" class="terms-link">Free Membership Agreement</a>, 
                                <a href="#" class="terms-link">Terms of Use</a>, and 
                                <a href="#" class="terms-link">Privacy Policy</a> of Alibaba.com. 
                                I also agree to receive more information about its products and services.</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary btn-large">
                            Create an account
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
        }

        .register-header {
            background: white;
            padding: 15px 0;
            border-bottom: 1px solid #e5e5e5;
        }

        .register-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .language-selector select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
        }

        .register-main {
            padding: 40px 0;
        }

        .register-form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .promo-banner {
            background: #ff6600;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .register-form-container h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #333;
            text-align: center;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .radio-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .name-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .phone-group {
            display: grid;
            grid-template-columns: 80px 100px 1fr;
            gap: 10px;
        }

        .phone-input {
            text-align: center;
        }

        .checkbox-label {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            cursor: pointer;
            font-size: 14px;
            line-height: 1.5;
        }

        .checkbox-label input[type="checkbox"] {
            margin-top: 2px;
        }

        .terms-link {
            color: #ff6600;
            text-decoration: none;
        }

        .terms-link:hover {
            text-decoration: underline;
        }

        .form-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e5e5;
        }

        .form-footer p {
            color: #666;
        }

        .form-footer a {
            color: #ff6600;
            text-decoration: none;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .register-form-container {
                margin: 20px;
                padding: 30px 20px;
            }

            .name-group {
                grid-template-columns: 1fr;
            }

            .phone-group {
                grid-template-columns: 1fr;
            }

            .radio-group {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>

    <script>
        // Form validation
        document.querySelector('.register-form').addEventListener('submit', function(e) {
            const password = this.querySelector('input[name="password"]').value;
            const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
                return false;
            }
        });

        // Terms links
        document.querySelectorAll('.terms-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                alert('Terms and conditions page would be implemented here');
            });
        });
    </script>
</body>
</html>
