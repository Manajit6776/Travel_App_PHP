<?php
session_start();
include('../includes/dbconnect.php');
include('../includes/header.php');

$package_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$package = [];

if ($package_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $package = $result->fetch_assoc();
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $package_id > 0) {
    $package_name = $_POST['package_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $package_type = $_POST['package_type'];
    $location = $_POST['location'];
    $features = $_POST['features'];
    $current_image = $package['image'];

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image_name = $_FILES['image']['name'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_path = "assets/images/" . basename($image_name);

        // Delete old image if it's not the default
        if ($current_image && $current_image !== 'default.jpg' && file_exists("../assets/images/" . $current_image)) {
            unlink("../assets/images/" . $current_image);
        }

        // Resize and save new image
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
        imagejpeg($newImage, "../" . $image_path, 90);
        imagedestroy($source);
        imagedestroy($newImage);

        $current_image = basename($image_name);
    }

    $stmt = $conn->prepare("UPDATE packages SET package_name = ?, description = ?, price = ?, image = ?, package_type = ?, location = ?, features = ? WHERE id = ?");
    $stmt->bind_param("ssissssi", $package_name, $description, $price, $current_image, $package_type, $location, $features, $package_id);

    if ($stmt->execute()) {
        header("Location: manage-packages.php");
        exit();
    } else {
        echo "<div class='container'><div class='notification is-danger'>Error updating record: " . htmlspecialchars($stmt->error) . "</div></div>";
    }
    $stmt->close();
}
?>

<div class="container mt-4">
    <h2 class="title has-text-centered has-text-dark">Edit Package</h2>
    <?php if ($package) : ?>
        <form method="POST" enctype="multipart/form-data" class="box">
            <div class="field">
                <label class="label">Package Name</label>
                <div class="control">
                    <input class="input" type="text" name="package_name" value="<?php echo htmlspecialchars($package['package_name']); ?>" required>
                </div>
            </div>

            <div class="field">
                <label class="label">Package Type</label>
                <div class="control">
                    <input class="input" type="text" name="package_type" value="<?php echo htmlspecialchars($package['package_type']); ?>" required>
                </div>
            </div>

            <div class="field">
                <label class="label">Package Location</label>
                <div class="control">
                    <input class="input" type="text" name="location" value="<?php echo htmlspecialchars($package['location']); ?>" required>
                </div>
            </div>

            <div class="field">
                <label class="label">Features</label>
                <div class="control">
                    <input class="input" type="text" name="features" value="<?php echo htmlspecialchars($package['features']); ?>" required>
                </div>
            </div>

            <div class="field">
                <label class="label">Description</label>
                <div class="control">
                    <textarea class="textarea" name="description" required><?php echo htmlspecialchars($package['description']); ?></textarea>
                </div>
            </div>

            <div class="field">
                <label class="label">Price</label>
                <div class="control">
                    <input class="input" type="number" name="price" value="<?php echo htmlspecialchars($package['price']); ?>" required>
                </div>
            </div>

            <div class="field">
                <label class="label">Current Image</label>
                <div class="control">
                    <img src="/tms/assets/images/<?php echo htmlspecialchars($package['image']); ?>" alt="Current Image" style="max-width: 150px;">
                </div>
            </div>

            <div class="field">
                <label class="label">Change Image</label>
                <div class="control">
                    <input class="input" type="file" name="image">
                </div>
            </div>

            <div class="field is-grouped">
                <div class="control">
                    <button type="submit" class="button is-success">Update Package</button>
                </div>
                <div class="control">
                    <a href="manage-packages.php" class="button is-light">Cancel</a>
                </div>
            </div>
        </form>
    <?php else : ?>
        <div class="notification is-danger">Package not found.</div>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>