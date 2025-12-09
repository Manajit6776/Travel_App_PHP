<?php session_start();
include('includes/dbconnect.php');
include('includes/header.php'); ?>
<section class="section">
    <div class="container">
        <h1 class="title has-text-primary">Contact Us – Voyage Vista</h1>

        <div class="box">
            <p class="mb-4">
                <span class="icon-text">
                    <span class="icon has-text-info">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <span><strong>Email:</strong> <a href="mailto:contact@voyagevista.com">contact@voyagevista.com</a></span>
                </span>
            </p>

            <p class="mb-4">
                <span class="icon-text">
                    <span class="icon has-text-success">
                        <i class="fas fa-phone-alt"></i>
                    </span>
                    <span><strong>Phone:</strong> +91-9876543210</span>
                </span>
            </p>

            <p class="mb-4">
                <span class="icon-text">
                    <span class="icon has-text-danger">
                        <i class="fas fa-map-marker-alt"></i>
                    </span>
                    <span><strong>Address:</strong> Voyage Vista HQ, Shimla, Himachal Pradesh</span>
                </span>
            </p>

            <p>
                <span class="icon-text">
                    <span class="icon has-text-warning">
                        <i class="fas fa-clock"></i>
                    </span>
                    <span><strong>Timings:</strong> Monday – Friday, 9:00 AM to 6:00 PM</span>
                </span>
            </p>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>