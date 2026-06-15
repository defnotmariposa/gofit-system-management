<?php
// login.php
session_start();
require_once 'db_connect.php';

if (isset($_SESSION['user_id'])) {
    header("Location: customer.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Success
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['login_success'] = true; // Signal for JS sync

        if (isset($_POST['redirect']) && !empty($_POST['redirect'])) {
            header("Location: " . $_POST['redirect']);
        } else {
            header("Location: customer.php");
        }
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Gym Template">
    <meta name="keywords" content="Gym, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | GoFit</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:300,400,500,600,700&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/flaticon.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/barfiller.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>

<body>
    <!-- Login Section Begin -->
    <section class="auth-hero set-bg" data-setbg="img/breadcrumb/classes-breadcrumb.jpg" style="padding-top: 0;">
        <div class="auth-overlay"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="auth-card">
                        <div class="auth-header text-center">
                            <a href="index.html"><img src="img/logo.png" alt="GoFit" class="mb-4"
                                    style="max-height: 50px;"></a>
                            <h3>Welcome Back</h3>
                            <p>Login to continue your fitness journey</p>
                        </div>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <form action="login.php" method="POST" class="auth-form">
                            <?php if (isset($_GET['redirect'])): ?>
                                <input type="hidden" name="redirect"
                                    value="<?php echo htmlspecialchars($_GET['redirect']); ?>">
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="email"><i class="fa fa-envelope-o"></i> Email Address</label>
                                <input type="email" id="email" name="email" class="form-control-styled"
                                    placeholder="Enter your email" required>
                            </div>
                            <div class="form-group">
                                <label for="password"><i class="fa fa-lock"></i> Password</label>
                                <input type="password" id="password" name="password" class="form-control-styled"
                                    placeholder="Enter your password" required>
                            </div>
                            <div class="form-check d-flex justify-content-between align-items-center mb-4">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="remember-me">
                                    <label class="custom-control-label" for="remember-me">Remember Me</label>
                                </div>
                                <a href="forgot-password.html" class="forgot-link">Forgot Password?</a>
                            </div>
                            <button type="submit" class="btn-gradient w-100">Login Now</button>

                            <div class="social-login text-center mt-4">
                                <span class="or-divider">OR</span>
                                <div class="social-btns mt-3">
                                    <a href="#" class="social-btn facebook"><i class="fa fa-facebook"></i></a>
                                    <a href="#" class="social-btn google"><i class="fa fa-google"></i></a>
                                </div>
                            </div>

                            <div class="text-center mt-4 auth-footer">
                                <p>Don't have an account? <a href="signup.php">Sign Up Free</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Login Section End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/masonry.pkgd.min.js"></script>
    <script src="js/jquery.barfiller.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>

    <script>
        // Sync JS Auth State if User just logged in (handled by PHP redirection usually, but good for cleanup)
        localStorage.removeItem('isLoggedIn'); // Clear legacy flag to be safe, we rely on PHP session now for critical page
        // Alternatively, set it to true if you want to keep static pages working "as if" logged in:
        <?php if (isset($_SESSION['user_id'])): ?>
                localStorage.setItem('isLoggedIn', 'true');
        <?php endif; ?>
    </script>
</body>

</html>