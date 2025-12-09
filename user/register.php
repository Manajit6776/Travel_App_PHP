<?php
session_start();
include('../includes/dbconnect.php');
include('../includes/header.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Email already exists, show an error message
        echo "<div class='container mt-4'><div class='notification is-danger'>This email is already registered. Please use a different one or log in.</div></div>";
    } else {
        // Email is unique, proceed with registration
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt_insert = $conn->prepare($sql);
        $stmt_insert->bind_param("sss", $name, $email, $password);

        if ($stmt_insert->execute()) {
            $_SESSION['message'] = 'Registration successful! You can now log in.';
            header("Location: login.php");
            exit();
        } else {
            echo "<div class='container mt-4'><div class='notification is-danger'>Error: " . htmlspecialchars($stmt_insert->error) . "</div></div>";
        }
        $stmt_insert->close();
    }
    $stmt->close();
}
?>
<section class="section">
    <div class="container">
        <div class="columns is-centered">
            <div class="column is-half">
                <h1 class="title has-text-centered has-text-dark">Register</h1>
                <div class="box">
                    <form action="register.php" method="POST">
                        <div class="field">
                            <label class="label">Name</label>
                            <div class="control">
                                <input class="input" type="text" name="name" required>
                            </div>
                        </div>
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
                        <div class="field is-grouped is-grouped-centered">
                            <div class="control">
                                <button class="button is-primary" type="submit">Register</button>
                            </div>
                            <div class="control">
                                <a href="login.php" class="button is-light">Already have an account?</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include('../includes/footer.php'); ?>