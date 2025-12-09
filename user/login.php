<?php
session_start();
include('../includes/dbconnect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            if ($user['is_admin']) {
                $_SESSION['is_admin'] = true;
                header("Location: /tms/admin/dashboard.php");
            } else {
                $_SESSION['is_admin'] = false;
                header("Location: /tms/index.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with that email.";
    }
}
?>
<?php include('../includes/header.php'); ?>
<div class="columns is-centered">
    <div class="column is-half">
        <h1 class="title">User Login</h1>
        <?php if (isset($error)): ?>
            <div class="notification is-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <div class="field">
                <label class="label">Email</label>
                <div class="control">
                    <input class="input" type="email" name="email" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Password</label>
                <div class="control">
                    <input class="input" type="password" name="password" required>
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <button class="button is-primary" type="submit">Login</button>
                </div>
            </div>
        </form>
        <p class="mt-4">Don't have an account? <a href="/tms/user/register.php">Register here</a></p>
    </div>
</div>
<?php include('../includes/footer.php'); ?>