<?php
session_start();
include('../includes/dbconnect.php');
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: /tms/user/login.php");
    exit();
}
include('../includes/header.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $package_name = $_POST['package_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $package_type = $_POST['package_type'];
    $location = $_POST['location'];
    $features = $_POST['features'];

    $image_name = 'default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image_name = basename($_FILES['image']['name']);
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_path = "../assets/images/" . $image_name;

        list($width, $height, $type) = getimagesize($image_tmp_name);
        $dstWidth = 300;
        $dstHeight = 300;
        $newImage = imagecreatetruecolor($dstWidth, $dstHeight);

        switch ($type) {
            case IMAGETYPE_JPEG:
                $source = imagecreatefromjpeg($image_tmp_name);
                break;
            case IMAGETYPE_PNG:
                $source = imagecreatefrompng($image_tmp_name);
                break;
            case IMAGETYPE_GIF:
                $source = imagecreatefromgif($image_tmp_name);
                break;
            default:
                echo "<div class='container'><div class='notification is-danger'>Unsupported image type.</div></div>";
                exit;
        }

        imagecopyresampled($newImage, $source, 0, 0, 0, 0, $dstWidth, $dstHeight, $width, $height);
        imagejpeg($newImage, $image_path, 90);
        imagedestroy($source);
        imagedestroy($newImage);
    }

    $stmt = $conn->prepare("INSERT INTO packages (package_name, description, price, image, package_type, location, features) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissss", $package_name, $description, $price, $image_name, $package_type, $location, $features);

    if ($stmt->execute()) {
        header("Location: manage-packages.php");
        exit();
    } else {
        echo "<div class='container'><div class='notification is-danger'>Error adding record: " . htmlspecialchars($stmt->error) . "</div></div>";
    }
    $stmt->close();
}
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
            <h1 class="title">Add New Package</h1>
            <form method="POST" enctype="multipart/form-data" class="box">
                <div class="field">
                    <label class="label">Package Name</label>
                    <div class="control">
                        <input class="input" type="text" name="package_name" required>
                    </div>
                </div>
                <div class="field">
                    <label class="label">Package Type</label>
                    <div class="control">
                        <input class="input" type="text" name="package_type" required>
                    </div>
                </div>
                <div class="field">
                    <label class="label">Package Location</label>
                    <div class="control">
                        <input class="input" type="text" name="location" required>
                    </div>
                </div>
                <div class="field">
                    <label class="label">Features</label>
                    <div class="control">
                        <input class="input" type="text" name="features" required>
                    </div>
                </div>
                <div class="field">
                    <label class="label">Description</label>
                    <div class="control">
                        <textarea class="textarea" name="description" required></textarea>
                    </div>
                </div>
                <div class="field">
                    <label class="label">Price</label>
                    <div class="control">
                        <input class="input" type="number" name="price" required>
                    </div>
                </div>
                <div class="field">
                    <label class="label">Image</label>
                    <div class="control">
                        <input class="input" type="file" name="image">
                    </div>
                </div>
                <div class="field is-grouped">
                    <div class="control">
                        <button type="submit" class="button is-success">Add Package</button>
                    </div>
                    <div class="control">
                        <a href="manage-packages.php" class="button is-light">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?php include('../includes/footer.php'); ?>