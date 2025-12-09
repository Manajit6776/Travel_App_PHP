<?php
session_start();
include('includes/dbconnect.php');
include('includes/header.php');

if (!isset($_GET['id'])) {
    // Redirect to home if no package ID is provided
    header("Location: /tms/index.php");
    exit();
}

$package_id = intval($_GET['id']);

// Use a prepared statement to prevent SQL injection
$sql = "SELECT * FROM packages WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $package_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $package = $result->fetch_assoc();
} else {
    echo '<div class="container"><div class="notification is-danger">Package not found.</div></div>';
    include('includes/footer.php');
    exit();
}
?>

<div class="container mt-4">
    <div class="card tms-card">
        <div class="card-content">
            <div class="media">
                <div class="media-left">
                    <figure class="image is-256x256">
                        <img src="/tms/assets/images/<?php echo htmlspecialchars($package['image']); ?>" alt="Package Image">
                    </figure>
                </div>
                <div class="media-content">
                    <p class="title is-2 has-text-dark"><?php echo htmlspecialchars($package['package_name']); ?></p>
                    <p class="subtitle is-4 has-text-success">Price: USD <?php echo htmlspecialchars($package['price']); ?></p>
                    <p class="subtitle is-6 has-text-grey">Package Type: <?php echo htmlspecialchars($package['package_type']); ?></p>
                    <p class="subtitle is-6 has-text-grey">Package Location: <?php echo htmlspecialchars($package['location']); ?></p>
                    <div class="content mt-4">
                        <p><?php echo htmlspecialchars($package['description']); ?></p>
                        <p><strong>Features:</strong> <?php echo htmlspecialchars($package['features']); ?></p>
                    </div>
                </div>
            </div>
        </div>
        <footer class="card-footer">
            <p class="card-footer-item">
                <span>
                    <a class="button is-success" href="/tms/user/book.php?id=<?php echo $package['id']; ?>">Book Now</a>
                </span>
            </p>
        </footer>
    </div>
</div>
<?php include('includes/footer.php'); ?>