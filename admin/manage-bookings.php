<?php
session_start();
include('../includes/dbconnect.php');
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: /tms/user/login.php");
    exit();
}
include('../includes/header.php');

// Handle booking status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $new_status = $conn->real_escape_string($_POST['status']);

    $sql = "UPDATE bookings SET status = '$new_status' WHERE id = '$booking_id'";
    $conn->query($sql);
}

?>
<section class="section">
    <h1 class="title">Manage Bookings</h1>
    <div class="columns">
        <div class="column is-one-quarter">
            <aside class="menu">
                <p class="menu-label">
                    General
                </p>
                <ul class="menu-list">
                    <li><a href="/tms/admin/dashboard.php">Dashboard</a></li>
                    <li><a href="/tms/admin/manage-packages.php">Manage Packages</a></li>
                    <li><a class="is-active" href="/tms/admin/manage-bookings.php">Manage Bookings</a></li>
                </ul>
            </aside>
        </div>
        <div class="column">
            <h2 class="subtitle">All Bookings</h2>
            <table class="table is-striped is-fullwidth">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Name</th>
                        <th>Package Name</th>
                        <th>Booking Date</th>
                        <th>Comments</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT b.id, u.name as user_name, p.package_name, b.booking_date, b.comments, b.status
                            FROM bookings b
                            JOIN users u ON b.user_id = u.id
                            JOIN packages p ON b.package_id = p.id
                            ORDER BY b.booking_date DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['user_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['package_name']) . "</td>";
                            echo "<td>" . $row['booking_date'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['comments']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                            echo "<td>";
                            if ($row['status'] == 'Pending') {
                                echo "<form action='manage-bookings.php' method='POST' style='display:inline-block;'>";
                                echo "<input type='hidden' name='booking_id' value='" . $row['id'] . "'>";
                                echo "<input type='hidden' name='status' value='Approved'>";
                                echo "<button class='button is-small is-success mr-2' type='submit'>Approve</button>";
                                echo "</form>";
                                echo "<form action='manage-bookings.php' method='POST' style='display:inline-block;'>";
                                echo "<input type='hidden' name='booking_id' value='" . $row['id'] . "'>";
                                echo "<input type='hidden' name='status' value='Rejected'>";
                                echo "<button class='button is-small is-danger' type='submit'>Reject</button>";
                                echo "</form>";
                            } else if ($row['status'] == 'Approved') {
                                echo "<a class='button is-small is-info' href='/tms/conversation.php?booking_id=" . $row['id'] . "'>View Conversation</a>";
                            }
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>No bookings found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php include('../includes/footer.php'); ?>