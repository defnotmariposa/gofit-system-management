<?php
// customer.php
session_start();
require_once 'db_connect.php';

// --- SECURE LOGIN CHECK ---
if (!isset($_SESSION['user_id'])) {
    // Redirect to login if not authenticated
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$userData = null;
$rewards = [];
$leaderboard = [];

try {
    // 1. Fetch User Data
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $userData = $stmt->fetch();

    if (!$userData) {
        die("User not found via ID: $user_id. Please run setup.sql.");
    }

    // 2. Fetch Rewards
    $stmt = $pdo->query("SELECT * FROM rewards");
    $rewards = $stmt->fetchAll();

    // 3. Fetch Leaderboard (Top 10)
    $stmt = $pdo->query("SELECT name, points, avatar, tier FROM users ORDER BY points DESC LIMIT 10");
    $leaderboard = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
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
    <title>My Profile | GoFit</title>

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

    <style>
        /* --- Global & Background --- */
        body {
            background-color: #0b0b0b;
            background-image: radial-gradient(circle at 20% 40%, rgba(243, 97, 0, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(0, 123, 255, 0.05) 0%, transparent 40%);
            color: #e0e0e0;
        }

        /* --- Glassmorphism & Cards --- */
        .glass-panel {
            background: rgba(30, 30, 30, 0.6);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
            border-radius: 16px;
            padding: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .glass-panel:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.4);
            border-color: rgba(243, 97, 0, 0.3);
        }

        /* --- Typography & Accents --- */
        h2,
        h3,
        h4,
        h5 {
            color: #ffffff;
            font-family: "Oswald", sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .text-neon {
            color: #f36100;
            text-shadow: 0 0 10px rgba(243, 97, 0, 0.3);
        }

        /* --- Avatar & Sidebar --- */
        .avatar-container {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }

        .avatar-glow {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #f36100;
            box-shadow: 0 0 20px rgba(243, 97, 0, 0.4);
            transition: all 0.3s ease;
        }

        .avatar-glow:hover {
            box-shadow: 0 0 30px rgba(243, 97, 0, 0.7);
        }

        .sidebar-info-label {
            color: #888;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
            margin-bottom: 4px;
        }

        .sidebar-info-value {
            color: #ddd;
            font-size: 15px;
            font-weight: 500;
        }

        /* --- Stat Cards --- */
        .stat-card-icon {
            position: absolute;
            right: -10px;
            top: -10px;
            font-size: 100px;
            color: rgba(255, 255, 255, 0.03);
            transition: transform 0.5s ease;
        }

        .glass-panel:hover .stat-card-icon {
            transform: scale(1.1) rotate(10deg);
            color: rgba(243, 97, 0, 0.05);
        }

        /* --- Timeline (Recent Activity) --- */
        .timeline-container {
            position: relative;
            padding-left: 20px;
        }

        .timeline-item {
            position: relative;
            padding-left: 30px;
            margin-bottom: 25px;
            border-left: 2px solid rgba(255, 255, 255, 0.1);
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            left: -6px;
            top: 5px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #f36100;
            box-shadow: 0 0 10px rgba(243, 97, 0, 0.5);
        }

        .timeline-date {
            font-size: 12px;
            color: #888;
            margin-bottom: 5px;
        }

        .timeline-content {
            font-size: 15px;
            color: #eee;
        }

        .timeline-points {
            font-size: 13px;
            color: #f36100;
            font-weight: bold;
        }

        /* --- Rewards --- */
        .reward-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .reward-card:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: #f36100;
            transform: translateY(-5px);
        }
    </style>
    <!-- Inject PHP Data into JS -->
    <script>
        window.serverData = {
            user: <?php echo json_encode($userData); ?>,
            rewards: <?php echo json_encode($rewards); ?>,
            leaderboard: <?php echo json_encode($leaderboard); ?>
        };
    </script>
</head>

<body>
    <!-- Offcanvas Menu Section Begin -->
    <div class="offcanvas-menu-overlay"></div>
    <div class="offcanvas-menu-wrapper">
        <div class="canvas-close">
            <i class="fa fa-close"></i>
        </div>
        <div class="canvas-search search-switch">
            <i class="fa fa-search"></i>
        </div>
        <nav class="canvas-menu mobile-menu">
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="fitness_plans.html">Fitness Plan</a></li>
                <li><a href="timetable.html">Class Timetable</a></li>
                <li><a href="supplements.html">Shop With Us</a></li>
                <li><a href="contact.html">Contact Us</a></li>
            </ul>
        </nav>
        <div id="mobile-menu-wrap"></div>
        <div class="canvas-social">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-youtube-play"></i></a>
            <a href="#"><i class="fa fa-instagram"></i></a>
        </div>
    </div>
    <!-- Offcanvas Menu Section End -->

    <!-- Header Section Begin -->
    <header class="header-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3">
                    <div class="logo">
                        <a href="./index.html">
                            <img src="img/logo.png" alt="">
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="nav-menu">
                        <ul>
                            <li><a href="index.html">Home</a></li>
                            <li><a href="fitness_plans.html">Fitness Plan</a>
                                <ul class="dropdown">
                                    <li><a href="fitness_plans.html">Fitness Plans</a></li>
                                    <li><a href="booking.html">Book a Class</a></li>
                                </ul>
                            </li>
                            <li><a href="timetable.html">Class Timetable</a></li>
                            <li><a href="supplements.html">Shop With Us</a>
                                <ul class="dropdown">
                                    <li><a href="supplements.html">Supplements & Protein</a></li>
                                    <li><a href="merchandise.html">Merchandise</a></li>
                                </ul>
                            </li>
                            <li><a href="contact.html">Contact Us</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-3">
                    <div class="top-option">
                        <div class="to-search search-switch">
                            <i class="fa fa-search"></i>
                        </div>
                        <div class="to-social">
                            <a href="cart.html" style="position: relative; margin-right: 15px;">
                                <i class="fa fa-shopping-cart"></i>
                                <span id="cart-count"
                                    style="display: none; position: absolute; top: -8px; right: -10px; background: #f36100; color: #fff; font-size: 10px; padding: 2px 5px; border-radius: 50%;">0</span>
                            </a>
                            <a href="customer.php" class="user-login"><i class="fa fa-user"></i></a>
                            <a href="logout.php" style="margin-left: 15px; color: #fff;"><i
                                    class="fa fa-sign-out"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="canvas-open">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>
    <!-- Header End -->

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg" data-setbg="img/headers/header_profile_aesthetic.png">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb-text">
                        <h2>GoFit Pro Training</h2>
                        <div class="bt-option">
                            <a href="./index.html">Home</a>
                            <span>Pro Training</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Customer Section Begin -->
    <section class="contact-section spad">
        <div class="container">
            <div class="row">
                <!-- Left Sidebar: Identity Card -->
                <div class="col-lg-4 mb-4">
                    <div class="dashboard-sidebar glass-panel" style="position: sticky; top: 100px;">
                        <div class="text-center mb-4">
                            <div class="avatar-container">
                                <!-- PHP: User Avatar -->
                                <img src="<?php echo htmlspecialchars($userData['avatar']); ?>" id="profileImage"
                                    class="avatar-glow">
                                <label for="avatarUpload"
                                    style="position: absolute; bottom: 5px; right: 5px; background: #f36100; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff; border: 2px solid #1e1e1e;">
                                    <i class="fa fa-camera" style="font-size: 14px;"></i>
                                </label>
                                <input type="file" id="avatarUpload" accept="image/*" style="display: none;">
                            </div>
                            <!-- PHP: User Name & Rank -->
                            <h3 style="margin-top: 10px; font-weight: 700;">
                                <?php echo htmlspecialchars($userData['name']); ?>
                            </h3>
                            <p class="text-neon" style="font-weight: 600; letter-spacing: 2px;">
                                <?php echo htmlspecialchars($userData['tier']); ?> Rank
                            </p>
                        </div>

                        <div class="info-list" style="margin-bottom: 30px;">
                            <div style="margin-bottom: 20px;">
                                <label class="sidebar-info-label">Email</label>
                                <div class="sidebar-info-value">
                                    <?php echo htmlspecialchars($userData['email']); ?>
                                </div>
                            </div>
                            <div style="margin-bottom: 20px;">
                                <label class="sidebar-info-label">Phone</label>
                                <div class="sidebar-info-value">
                                    <?php echo htmlspecialchars($userData['phone'] ?? 'N/A'); ?>
                                </div>
                            </div>
                            <div>
                                <label class="sidebar-info-label">Member Since</label>
                                <div id="member-since" class="sidebar-info-value">
                                    <?php echo date('M Y', strtotime($userData['joined_date'])); ?>
                                </div>
                            </div>
                        </div>

                        <button class="primary-btn w-100" id="editProfileBtn"
                            style="border-radius: 8px; box-shadow: 0 4px 15px rgba(243,97,0,0.3);">Edit Details</button>
                        <button onclick="Auth.logout()" class="btn w-100 mt-3"
                            style="background: transparent; border: 1px solid #333; color: #888; border-radius: 8px;">Logout</button>
                    </div>
                </div>

                <!-- Right Content: Performance Hub -->
                <div class="col-lg-8">
                    <!-- Notification Area -->
                    <div id="notification-area"></div>

                    <!-- Welcome & Recommendations -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 style="color: #fff; font-weight: 700;">Dashboard</h2>
                        <span style="color: #888; font-size: 14px;"><i class="fa fa-calendar"
                                style="color: #f36100; margin-right: 5px;"></i> Today's Focus</span>
                    </div>

                    <div id="recommendation-card"
                        style="background: linear-gradient(90deg, #1e1e1e, #151515); border-left: 5px solid #f36100; padding: 20px; border-radius: 10px; margin-bottom: 30px; display: flex; align-items: center;">
                        <div style="margin-right: 20px;">
                            <i class="fa fa-lightbulb-o" style="font-size: 30px; color: #f36100;"></i>
                        </div>
                        <div>
                            <h5 style="color: #fff; margin: 0 0 5px 0;">Daily Recommendation</h5>
                            <p style="color: #aaa; margin: 0; font-size: 14px;">Loading your personalized tip...</p>
                        </div>
                    </div>

                    <!-- Stats Grid -->
                    <div class="row mb-4">
                        <!-- Points Card -->
                        <div class="col-md-6 mb-3">
                            <div class="glass-panel" style="height: 100%; position: relative; overflow: hidden;">
                                <div class="stat-card-icon">
                                    <i class="fa fa-star"></i>
                                </div>
                                <h4 style="font-size: 14px; color: #aaa; margin-bottom: 15px;">
                                    Total Points <i class="fa fa-info-circle" style="cursor: pointer; color: #f36100;"
                                        data-toggle="modal" data-target="#pointsInfoModal"></i>
                                </h4>

                                <div
                                    style="display: flex; align-items: baseline; justify-content: space-between; flex-wrap: wrap; margin-bottom: 15px;">
                                    <div>
                                        <!-- PHP: Points -->
                                        <span class="points-display text-neon"
                                            style="font-size: 42px; font-weight: 800;">
                                            <?php echo $userData['points']; ?>
                                        </span>
                                        <span style="font-size: 14px; color: #f36100;">PTS</span>
                                    </div>
                                    <div id="user-tier-badge"
                                        style="background: rgba(243, 97, 0, 0.1); color: #f36100; font-weight: 700; font-size: 12px; border: 1px solid #f36100; padding: 4px 10px; border-radius: 20px;">
                                        <?php echo strtoupper($userData['tier']); ?>
                                    </div>
                                </div>
                                <div class="progress"
                                    style="height: 6px; background: rgba(255,255,255,0.1); border-radius: 10px;">
                                    <div id="points-progress-bar" class="progress-bar" role="progressbar"
                                        style="width: 0%; background: #f36100; border-radius: 10px; box-shadow: 0 0 10px rgba(243,97,0,0.5); transition: width 1.5s ease-in-out;">
                                    </div>
                                </div>
                                <p id="next-rank-text"
                                    style="color: #666; font-size: 12px; margin-top: 10px; margin-bottom: 0;">
                                    Next: <span style="color: #f36100;">Loading...</span>
                                </p>
                            </div>
                        </div>

                        <!-- Streak Card -->
                        <div class="col-md-6 mb-3">
                            <div class="glass-panel" style="height: 100%; position: relative; overflow: hidden;">
                                <div class="stat-card-icon">
                                    <i class="fa fa-fire"></i>
                                </div>
                                <h4 style="font-size: 14px; color: #aaa; margin-bottom: 15px;">Active Streak</h4>
                                <div style="margin-bottom: 10px;">
                                    <span id="streak-display" class="text-neon"
                                        style="font-size: 42px; font-weight: 800;">
                                        <?php echo $userData['streak']; ?>
                                    </span>
                                    <span style="font-size: 16px; color: #f36100;">DAYS</span>
                                </div>
                                <p style="color: #888; font-size: 13px;">Keep the fire burning! <i class="fa fa-fire"
                                        style="color:#f36100;"></i></p>
                            </div>
                        </div>
                    </div>

                    <!-- Rank Banner (Visual) -->
                    <div
                        style="background: url('img/headers/header_timetable.png'); background-size: cover; background-position: center; border-radius: 15px; padding: 30px; position: relative; margin-bottom: 30px;">
                        <div
                            style="position: absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.7); border-radius: 15px;">
                        </div>
                        <div
                            style="position: relative; z-index: 2; display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center;">
                                <img src="img/badges/<?php echo strtolower($userData['tier']); ?>.png"
                                    alt="Current Rank" style="width: 80px; margin-right: 20px;">
                                <div>
                                    <h4 style="color: #fff; font-size: 20px; font-weight: 700;">Current Rank: <span
                                            class="rank-badge-text">
                                            <?php echo $userData['tier']; ?>
                                        </span></h4>
                                    <p style="color: #ccc; margin: 0; font-size: 14px;">You are in the top 40% of
                                        members!</p>
                                </div>
                            </div>
                            <div class="text-right d-none d-md-block" style="cursor: pointer;" data-toggle="modal"
                                data-target="#leaderboardModal" title="Click to view full leaderboard">
                                <h2 id="leaderboard-rank"
                                    style="color: #f36100; font-weight: 800; font-size: 36px; margin: 0;">#--</h2>
                                <span style="color: #fff; font-size: 12px; text-transform: uppercase;">Leaderboard <i
                                        class="fa fa-external-link" style="margin-left:5px;"></i></span>
                            </div>
                        </div>
                    </div>

                    <!-- Member Rewards Vault -->
                    <div class="rewards-section mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 style="color: #fff; font-weight: 700;">Member Rewards Vault</h4>
                            <a href="#" onclick="UserProfile.toggleRewardsView(); return false;"
                                id="view-all-rewards-btn" style="color: #f36100; font-size: 14px;">View
                                All Rewards <i class="fa fa-arrow-right"></i></a>
                        </div>
                        <div class="row" id="rewards-container">
                            <!-- Rewards will be injected here by JS, but logic can use server-rewards now -->
                            <div class="col-12 text-center">
                                <p style="color: #888;">Loading Rewards...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Simulator & History with Timeline -->
                    <div class="row">
                        <div class="col-12">
                            <div class="glass-panel">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4 style="font-size: 20px;">Recent Activity</h4>
                                    <!-- Dev Tools -->
                                    <div>
                                        <button id="btn-sim-workout" class="btn btn-sm"
                                            style="background: #333; color: #fff; font-size: 11px; margin-right: 5px; border-radius: 20px;">+
                                            Workout</button>
                                        <button id="btn-sim-class" class="btn btn-sm"
                                            style="background: #333; color: #fff; font-size: 11px; border-radius: 20px;">+
                                            Class</button>
                                    </div>
                                </div>

                                <div class="timeline-container" id="points-timeline-body">
                                    <!-- JS will populate this with .timeline-item divs instead of table rows -->
                                    <div class="text-center" style="color: #666;">No recent activity.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>



        </div>
    </section>
    <!-- Customer Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer-section">
        <div class="container">
            <div class="row">
                <!-- Logo / About -->
                <div class="col-md-3 col-sm-6">
                    <div class="footer-about">
                        <a href="index.html"><img src="img/logo.png" alt="GoFit Logo" style="max-width:120px;"></a>
                        <p>Helping you stay fit, healthy, and confident with personalized training and support.</p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-3 col-sm-6">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="fitness_plans.html">Fitness Plans</a></li>
                        <li><a href="booking.html">Book Class</a></li>
                        <li><a href="timetable.html">Class Timetable</a></li>
                        <li><a href="faq.html">FAQ</a></li>
                    </ul>
                </div>

                <!-- Shop & Policies -->
                <div class="col-md-3 col-sm-6">
                    <h4>Shop & Policies</h4>
                    <ul>
                        <li><a href="supplements.html">Supplements & Protein</a></li>
                        <li><a href="merchandise.html">Merchandise</a></li>
                        <li><a href="terms.html">Terms & Conditions</a></li>
                        <li><a href="privacy.html">Privacy Policy</a></li>
                        <li><a href="refund.html">Return & Refund Policy</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-md-3 col-sm-6">
                    <h4>Contact</h4>
                    <p><a href="https://maps.google.com/maps?q=No.+20,+Jalan+51b/225,+Seksyen+51a,+46100+Petaling+Jaya,+Selangor"
                            target="_blank" style="color: #c4c4c4;">No. 20, Jalan 51b/225, Seksyen 51a, 46100 Petaling
                            Jaya, Selangor</a></p>
                    <p>
                        <a href="tel:01123456789" style="color: #c4c4c4;">011-23456789</a> |
                        <a href="tel:01223456789" style="color: #c4c4c4;">012-23456789</a>
                    </p>
                    <p><a href="mailto:support.GoFit@gmail.com" style="color: #c4c4c4;">support.GoFit@gmail.com</a></p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/"><i class="fa fa-facebook"></i></a>
                        <a href="https://www.youtube.com/"><i class="fa fa-youtube-play"></i></a>
                        <a href="https://www.instagram.com/accounts/login/?hl=en"><i class="fa fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12 text-center">
                    <p>&copy;
                        <script>document.write(new Date().getFullYear());</script> GoFit. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="background: #1e1e1e; color: #fff; border: 1px solid #333;">
                <div class="modal-header" style="border-bottom: 1px solid #333;">
                    <h5 class="modal-title" id="editProfileModalLabel" style="color: #f36100; font-weight: 700;">Edit
                        Profile Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editProfileForm">
                        <div class="form-group">
                            <label for="modalUserName" style="color: #aaa;">Full Name</label>
                            <input type="text" class="form-control" id="modalUserName"
                                style="background: #333; border: 1px solid #444; color: #fff;">
                        </div>
                        <div class="form-group">
                            <label for="modalUserEmail" style="color: #aaa;">Email Address</label>
                            <input type="email" class="form-control" id="modalUserEmail"
                                style="background: #333; border: 1px solid #444; color: #fff;">
                        </div>
                        <div class="form-group">
                            <label for="modalUserPhone" style="color: #aaa;">Phone Number</label>
                            <input type="text" class="form-control" id="modalUserPhone"
                                style="background: #333; border: 1px solid #444; color: #fff;">
                        </div>
                        <!-- Avatar URL (Optional/Hidden for now, or simple input) -->
                        <div class="form-group">
                            <label for="modalAvatarUrl" style="color: #aaa;">Avatar URL (Optional)</label>
                            <input type="text" class="form-control" id="modalAvatarUrl" placeholder="Enter image URL"
                                style="background: #333; border: 1px solid #444; color: #fff;">
                        </div>
                    </form>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #333;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn primary-btn" id="modalSaveBtn"
                        style="background: #f36100; color: #fff; border: none;">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Points Info Modal -->
    <div class="modal fade" id="pointsInfoModal" tabindex="-1" role="dialog" aria-labelledby="pointsInfoModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="background: #1e1e1e; color: #fff; border: 1px solid #333;">
                <div class="modal-header" style="border-bottom: 1px solid #333;">
                    <h5 class="modal-title" id="pointsInfoModalLabel" style="color: #f36100; font-weight: 700;"><i
                            class="fa fa-star"></i> Why Collect Points?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p style="color:#ccc;">Gamify your fitness journey! Points are your currency for success.</p>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px;">
                            <h6 style="color: #fff; font-weight: bold;"><i class="fa fa-trophy"
                                    style="color: #f36100; width: 20px;"></i> Rank Up</h6>
                            <p style="font-size: 13px; color: #888; margin: 0;">Climb from Rookie to Legend. Higher
                                ranks unlock elite status and respect.</p>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <h6 style="color: #fff; font-weight: bold;"><i class="fa fa-gift"
                                    style="color: #f36100; width: 20px;"></i> Redeem Rewards</h6>
                            <p style="font-size: 13px; color: #888; margin: 0;">Use points to claim discounts on gym
                                merch, supplements, and free classes.</p>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <h6 style="color: #fff; font-weight: bold;"><i class="fa fa-unlock-alt"
                                    style="color: #f36100; width: 20px;"></i> Exclusive Access</h6>
                            <p style="font-size: 13px; color: #888; margin: 0;">Unlock special features, expert training
                                plans, and VIP events.</p>
                        </li>
                    </ul>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #333;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Got it!</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Leaderboard Modal -->
    <div class="modal fade" id="leaderboardModal" tabindex="-1" role="dialog" aria-labelledby="leaderboardModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content" style="background: #1e1e1e; color: #fff; border: 1px solid #333;">
                <div class="modal-header" style="border-bottom: 1px solid #333;">
                    <h5 class="modal-title" id="leaderboardModalLabel" style="color: #f36100; font-weight: 700;"><i
                            class="fa fa-trophy"></i> Global Leaderboard</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <!-- Added CSS class to style via CSS if needed, but using inline for safety now -->
                        <table class="table table-dark table-striped mb-0" id="leaderboard-table"
                            style="background: transparent;">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-center" style="border-top:none;">Rank</th>
                                    <th scope="col" style="border-top:none;">Member</th>
                                    <th scope="col" style="border-top:none;">Tier</th>
                                    <th scope="col" class="text-right" style="border-top:none;">Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- JS will populate this, but PHP can pre-populate for SEO/Speed -->
                                <?php
                                if (count($leaderboard) > 0) {
                                    $rank = 1;
                                    foreach ($leaderboard as $row) {
                                        $isMe = ($row['name'] === $userData['name']); // Simple check by name for now as ID isn't in leaderboard query
                                        $highlight = $isMe ? 'style="background: rgba(243, 97, 0, 0.2); border-left: 3px solid #f36100;"' : '';
                                        $rankBadge = $rank;
                                        if ($rank == 1)
                                            $rankBadge = '<i class="fa fa-trophy" style="color:#FFD700"></i>';
                                        elseif ($rank == 2)
                                            $rankBadge = '<i class="fa fa-trophy" style="color:#C0C0C0"></i>';
                                        elseif ($rank == 3)
                                            $rankBadge = '<i class="fa fa-trophy" style="color:#CD7F32"></i>';

                                        echo "<tr $highlight>
                                            <td class='text-center'>$rankBadge</td>
                                            <td><img src='{$row['avatar']}' style='width:30px;height:30px;border-radius:50%;margin-right:10px;'> {$row['name']}</td>
                                            <td>{$row['tier']}</td>
                                            <td class='text-right'>{$row['points']}</td>
                                        </tr>";
                                        $rank++;
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center'>No data available</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #333;">
                    <p class="mr-auto mb-0" style="color:#888; font-size:12px;">Rankings update in real-time.</p>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Search model Begin -->
    <div class="search-model">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="search-close-switch">+</div>
            <form class="search-model-form">
                <input type="text" id="search-input" placeholder="Search here.....">
            </form>
        </div>
    </div>
    <!-- Search model end -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/masonry.pkgd.min.js"></script>
    <script src="js/jquery.barfiller.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/cart.js"></script>
    <script src="js/profile.js"></script>
</body>

</html>