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
    <div class="columns">
        <div class="column is-one-quarter">
            <aside class="menu">
                <p class="menu-label">
                    General
                </p>
                <ul class="menu-list">
                    <li><a href="/tms/admin/dashboard.php">Dashboard</a></li>
                    <li><a class="is-active" href="/tms/admin/manage-packages.php">Manage Packages</a></li>
                    <li><a href="/tms/admin/manage-bookings.php">Manage Bookings</a></li>
                </ul>
            </aside>
        </div>
        <div class="column">
            <h1 class="title">Manage Packages</h1>
            <a href="add-package.php" class="button is-success mb-4">Add New Package</a>
            <table class="table is-fullwidth is-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Package Name</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM packages");
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['package_name']) ?></td>
                                <td><?= $row['price'] ?></td>
                                <td><img src="../assets/images/<?= $row['image'] ?>" width="100"></td>
                                <td>
                                    <a href="edit-package.php?id=<?= $row['id'] ?>" class="button is-small is-info">Edit</a>
                                    <a href="delete-package.php?id=<?= $row['id'] ?>" class="button is-small is-danger" onclick="return confirm('Are you sure you want to delete this package?');">Delete</a>
                                </td>
                            </tr>
                    <?php endwhile;
                    } else {
                        echo "<tr><td colspan='5'>No packages found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php include('../includes/footer.php'); ?>