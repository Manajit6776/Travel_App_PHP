<?php
session_start();
include('../includes/dbconnect.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: /tms/user/login.php");
    exit();
}
include('../includes/header.php');

$user_id = $_SESSION['user_id'];
?>

<section class="section">
    <h1 class="title">My Bookings</h1>
    <table class="table is-striped is-fullwidth">
        <thead>
            <tr>
                <th>Package Name</th>
                <th>Booking Date</th>
                <th>Comments</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT b.id as booking_id, p.package_name, b.booking_date, b.comments, b.status
                    FROM bookings b
                    JOIN packages p ON b.package_id = p.id
                    WHERE b.user_id = '$user_id'
                    ORDER BY b.booking_date DESC";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['package_name']) . "</td>";
                    echo "<td>" . $row['booking_date'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['comments']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                    echo "<td>";
                    if ($row['status'] == 'Approved') {
                        echo "<a class='button is-small is-info' href='/tms/conversation.php?booking_id=" . $row['booking_id'] . "'>View/Send Query</a>";
                    } else {
                        echo "N/A";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>You have no bookings yet.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</section>
<?php include('../includes/footer.php'); ?>