<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoyageVista</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.3/css/bulma.min.css">
    <link rel="stylesheet" href="/tms/assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


</head>

<body>
    <nav class="navbar is-dark tms-navbar" role="navigation" aria-label="main navigation">
        <div class="container">
            <div class="navbar-brand">
                <a class="navbar-item" href="/tms/">
                    <h1 class="title is-4 has-text-light">VoyageVista</h1>
                </a>
            </div>
            <div id="navbarBasicExample" class="navbar-menu">
                <div class="navbar-start">
                    <a class="navbar-item" href="/tms/index.php">Home</a>
                    <a class="navbar-item" href="/tms/about.php">About</a>
                    <a class="navbar-item" href="/tms/contact.php">Contact Us</a>
                    <?php if (isset($_SESSION['user_id']) && !$_SESSION['is_admin']): ?>
                        <a class="navbar-item" href="/tms/user/my_bookings.php">My Bookings</a>
                    <?php endif; ?>
                </div>
                <div class="navbar-end">
                    <div class="navbar-item">
                        <div class="buttons">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <span class="has-text-light mr-4">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                                    <a class="button is-info" href="/tms/admin/dashboard.php">Admin Dashboard</a>
                                <?php endif; ?>
                                <a class="button is-danger" href="/tms/user/logout.php">Log out</a>
                            <?php else: ?>
                                <a class="button is-primary" href="/tms/user/register.php">Sign up</a>
                                <a class="button is-light" href="/tms/user/login.php">Log in</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero is-info is-bold tms-hero" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('/tms/assets/images/3.jpg') center center / cover no-repeat; height: 350px;">
        <div class="hero-body">
            <div class="container has-text-centered">
                <h1 class="title has-text-white">Explore the World with Us</h1>
                <h2 class="subtitle has-text-light">Your adventure starts here.</h2>
            </div>
        </div>
    </section>

    <div class="container mt-5">