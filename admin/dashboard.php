<?php
session_start();
include('../includes/dbconnect.php');
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: /tms/user/login.php");
    exit();
}
include('../includes/header.php');
?>
<section class="section">
    <h1 class="title">Admin Dashboard</h1>
    <div class="columns">
        <div class="column is-one-quarter">
            <aside class="menu">
                <p class="menu-label">
                    General
                </p>
                <ul class="menu-list">
                    <li><a class="is-active" href="/tms/admin/dashboard.php">Dashboard</a></li>
                    <li><a href="/tms/admin/manage-packages.php">Manage Packages</a></li>
                    <li><a href="/tms/admin/manage-bookings.php">Manage Bookings</a></li>
                </ul>
            </aside>
        </div>
        <div class="column">
            <h2 class="subtitle">Welcome, Admin!</h2>
            <p>This is your administrative panel. Use the menu on the left to manage the system.</p>
        </div>
    </div>
</section>
<?php include('../includes/footer.php'); ?>