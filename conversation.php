<?php
session_start();
include('includes/dbconnect.php');
include('includes/header.php');

if (!isset($_GET['booking_id'])) {
    header("Location: /tms/index.php");
    exit();
}

$booking_id = intval($_GET['booking_id']);

$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];

// Check if user is allowed to view this conversation
if (!$is_admin) {
    $user_id = $_SESSION['user_id'];
    $sql_check = "SELECT id, status FROM bookings WHERE id = '$booking_id' AND user_id = '$user_id' AND status = 'Approved'";
    $result_check = $conn->query($sql_check);
    if ($result_check->num_rows === 0) {
        header("Location: /tms/user/my_bookings.php");
        exit();
    }
}

// Handle new message submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $message = $conn->real_escape_string($_POST['message']);
    $sender_id = $_SESSION['user_id']; // Changed this line to use the logged-in user's ID
    $is_admin_message = $is_admin ? 1 : 0;

    $sql_insert = "INSERT INTO messages (booking_id, user_id, is_admin, message) VALUES ('$booking_id', '$sender_id', '$is_admin_message', '$message')";
    $conn->query($sql_insert);
    header("Location: /tms/conversation.php?booking_id=$booking_id");
    exit();
}

// Fetch package name for context
$sql_package = "SELECT p.package_name, u.name FROM bookings b JOIN packages p ON b.package_id = p.id JOIN users u ON b.user_id = u.id WHERE b.id = '$booking_id'";
$result_package = $conn->query($sql_package);
$package = $result_package->fetch_assoc();

?>
<section class="section">
    <h1 class="title">Conversation for Booking: <?php echo htmlspecialchars($package['package_name']); ?> (User: <?php echo htmlspecialchars($package['name']); ?>)</h1>
    <div class="columns is-centered">
        <div class="column is-half">
            <div class="box chat-box" style="height: 500px; overflow-y: scroll; padding: 1rem;">
                <?php
                $sql_messages = "SELECT * FROM messages WHERE booking_id = '$booking_id' ORDER BY created_at ASC";
                $result_messages = $conn->query($sql_messages);
                if ($result_messages->num_rows > 0) {
                    while ($message = $result_messages->fetch_assoc()) {
                        $is_admin_message = $message['is_admin'];
                        $bubble_class = $is_admin_message ? 'is-info' : 'is-success';
                        $sender_name = $is_admin_message ? 'Admin' : 'You';
                        echo "<div class='message $bubble_class' style='margin-bottom: 1rem; width: 80%; " . ($is_admin_message ? "margin-left: auto;" : "") . "'>";
                        echo "<div class='message-body'>" . htmlspecialchars($message['message']) . "</div>";
                        echo "<div class='has-text-right is-size-7 has-text-grey-light'>" . $sender_name . " at " . $message['created_at'] . "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<div class='has-text-centered has-text-grey'>No messages yet.</div>";
                }
                ?>
            </div>
            <form action="conversation.php?booking_id=<?php echo $booking_id; ?>" method="POST" class="mt-4">
                <div class="field has-addons">
                    <div class="control is-expanded">
                        <input class="input" type="text" name="message" placeholder="Type your message..." required>
                    </div>
                    <div class="control">
                        <button class="button is-primary" type="submit">Send</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?php include('includes/footer.php'); ?>