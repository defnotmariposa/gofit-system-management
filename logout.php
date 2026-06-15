<?php
// logout.php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Logging out...</title>
</head>

<body>
    <script>
        // Clear LocalStorage flags
        localStorage.removeItem('isLoggedIn');
        localStorage.removeItem('gofit_user_profile'); // Optional: clear cached profile

        // Redirect
        window.location.href = 'login.php';
    </script>
</body>

</html>