<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$page_title = isset($page_title) ? $page_title : 'CodePath Academy';
$base_path = isset($base_path) ? $base_path : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | CodePath Academy</title>
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container navigation">
            <a class="logo" href="<?php echo $base_path; ?>index.php">Code<span>Path</span></a>
            <nav>
                <a href="<?php echo $base_path; ?>index.php">Home</a>
                <a href="<?php echo $base_path; ?>courses.php">All Courses</a>
                <?php if (isset($_SESSION['user_id'])) { ?>
                    <a href="<?php echo $base_path; ?>my-courses.php">My Courses</a>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?><a href="<?php echo $base_path; ?>admin/dashboard.php">Admin Dashboard</a><?php } ?>
                    <a href="<?php echo $base_path; ?>logout.php" class="nav-button">Logout</a>
                <?php } else { ?>
                    <a href="<?php echo $base_path; ?>login.php">Login</a>
                    <a href="<?php echo $base_path; ?>register.php" class="nav-button">Register</a>
                <?php } ?>
            </nav>
        </div>
    </header>
    <main>
