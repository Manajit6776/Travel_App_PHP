<?php
session_start();

if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    // Redirect or show error if admin tries to access booking
    echo "<script>alert('Admins are not allowed to book tours.'); window.location.href = '/tms/index.php';</script>";
    exit();
}

include('../includes/dbconnect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: /tms/user/login.php?redirect=book.php?id=" . $_GET['id']);
    exit();
}

$package_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION['user_id'];

if ($package_id == 0) {
    header("Location: /tms/index.php");
    exit();
}

$message = '';
$package_name = '';

// Fetch package details for the form
$sql_package = "SELECT package_name FROM packages WHERE id = '$package_id'";
$result_package = $conn->query($sql_package);
if ($result_package->num_rows > 0) {
    $row_package = $result_package->fetch_assoc();
    $package_name = $row_package['package_name'];
} else {
    $message = "Invalid package selected.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['comments'])) {
        $comments = $conn->real_escape_string($_POST['comments']);
        $sql = "INSERT INTO bookings (user_id, package_id, booking_date, status, comments) VALUES ('$user_id', '$package_id', NOW(), 'Pending', '$comments')";
        if ($conn->query($sql) === TRUE) {
            $message = "Your booking for <strong>" . htmlspecialchars($package_name) . "</strong> has been submitted successfully! An admin will review it shortly.";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

include('../includes/header.php');
?>
<section class="section">
    <h1 class="title">Book a Tour: <?php echo htmlspecialchars($package_name); ?></h1>
    <?php if ($message): ?>
        <div class="notification is-success">
            <?php echo $message; ?>
        </div>
    <?php else: ?>
        <div class="columns is-centered">
            <div class="column is-half">
                <form action="book.php?id=<?php echo $package_id; ?>" method="POST">
                    <div class="field">
                        <label class="label">Comments for Admin</label>
                        <div class="control">
                            <textarea class="textarea" name="comments" placeholder="Add any special requests or questions here..."></textarea>
                        </div>
                    </div>
                    <div class="field">
                        <div class="control">
                            <button class="button is-success" type="submit">Submit Booking</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
    <a href="/tms/package_details.php?id=<?php echo $package_id; ?>" class="button is-link mt-4">Go back to Package Details</a>
</section>
<?php include('../includes/footer.php'); ?>