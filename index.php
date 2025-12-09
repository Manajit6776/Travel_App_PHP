<?php
session_start();
include('includes/dbconnect.php');
include('includes/header.php');
?>

<div class="container mt-4">
    <h2 class="title has-text-centered has-text-dark">Tour Packages</h2>
    <div class="columns is-multiline">
        <?php
        $sql = "SELECT * FROM packages LIMIT 6";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $imgSrc = !empty($row['image']) ? '/tms/assets/images/' . htmlspecialchars($row['image']) : '/tms/assets/images/default.jpg';

                echo '<div class="column is-full">';
                echo '<div class="card tms-card">';
                echo '<div class="card-content">';
                echo '<div class="media">';
                echo '<div class="media-left">';
                echo '<figure class="image is-128x128">';
                echo '<img class="tms-package-image" src="' . $imgSrc . '" alt="Package Image">';
                echo '</figure>';
                echo '</div>';
                echo '<div class="media-content">';
                echo '<p class="title is-4 has-text-dark">' . htmlspecialchars($row['package_name']) . '</p>';
                echo '<p class="subtitle is-6 has-text-success">Package Type: ' . htmlspecialchars($row['package_type']) . '</p>';
                echo '<p>Package Location: ' . htmlspecialchars($row['location']) . '</p>';
                echo '<p>Features: ' . htmlspecialchars($row['features']) . '</p>';
                echo '</div>';
                echo '<div class="media-right has-text-right">';
                echo '<p class="tms-price has-text-success">USD ' . htmlspecialchars($row['price']) . '</p>';
                echo '<a class="button is-success" href="/tms/package_details.php?id=' . $row['id'] . '">Details</a>';
                echo '</div>';
                echo '</div>'; // media
                echo '</div>'; // card-content
                echo '</div>'; // card
                echo '</div>'; // column
            }
        } else {
            echo '<p>No packages available yet. Check back soon!</p>';
        }
        ?>
    </div>

    <div class="has-text-centered mt-5">
        <a class="button is-success is-large" href="all-packages.php">View More Packages</a>
    </div>
</div>

<!-- Stats Section -->
<section class="section has-background-light mt-6">
    <div class="container">
        <h2 class="title has-text-centered has-text-dark">Our Growth in Numbers</h2>
        <p class="has-text-centered mb-5">Thousands of travelers trust Voyage Vista for their journeys.</p>

        <div class="columns is-variable is-6 is-centered">
            <div class="column is-one-third">
                <div class="box has-text-centered">
                    <span class="icon is-large has-text-success">
                        <i class="fas fa-clipboard-list fa-2x"></i>
                    </span>
                    <h2 class="title is-3 mt-2">80,000+</h2>
                    <p class="subtitle is-6">Enquiries</p>
                </div>
            </div>
            <div class="column is-one-third">
                <div class="box has-text-centered">
                    <span class="icon is-large has-text-success">
                        <i class="fas fa-users fa-2x"></i>
                    </span>
                    <h2 class="title is-3 mt-2">1,900+</h2>
                    <p class="subtitle is-6">Registered Users</p>
                </div>
            </div>
            <div class="column is-one-third">
                <div class="box has-text-centered">
                    <span class="icon is-large has-text-success">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </span>
                    <h2 class="title is-3 mt-2">7,00,00,000+</h2>
                    <p class="subtitle is-6">Bookings</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Why Choose Us Section -->
<section class="section">
    <div class="container">
        <h2 class="title has-text-centered has-text-dark">Why Choose Us?</h2>
        <div class="columns is-variable is-6 is-centered has-text-centered mt-5">
            <div class="column">
                <figure class="image is-96x96 is-inline-block mb-3">
                    <img src="/tms/assets/images/f5be99c2-297c-471a-9dea-559a9f2cd7e8.jpeg" alt="Easy Travel" style="object-fit: cover; border-radius: 10px;">
                </figure>
                <p class="subtitle is-5 has-text-dark">Easy and Reliable Travel</p>
                <p>We provide seamless travel options and ensure a smooth journey for all our customers.</p>
            </div>
            <div class="column">
                <figure class="image is-96x96 is-inline-block mb-3">
                    <img src="/tms/assets/images/Calendar vector illustration flat cartoo….jpeg" alt="Flexible Booking" style="object-fit: cover; border-radius: 10px;">
                </figure>
                <p class="subtitle is-5 has-text-dark">Flexible Booking</p>
                <p>Our booking system allows you to easily manage and modify your travel dates.</p>
            </div>
            <div class="column">
                <figure class="image is-96x96 is-inline-block mb-3">
                    <img src="/tms/assets/images/Call center agent concept in flat style _ Premium Vector.jpeg" alt="Customer Support" style="object-fit: cover; border-radius: 10px;">
                </figure>
                <p class="subtitle is-5 has-text-dark">24/7 Customer Support</p>
                <p>Our dedicated support team is always available to help you before, during, and after your trip.</p>
            </div>

        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section has-background-light">
    <div class="container">
        <h2 class="title has-text-centered has-text-dark">What Our Travelers Say</h2>
        <div class="columns is-multiline is-centered mt-5">
            <div class="column is-one-third has-text-centered">
                <figure class="image is-96x96 is-inline-block mb-3">
                    <img class="is-rounded" src="/tms/assets/images/t1.jpg" alt="User 1">
                </figure>
                <p class="is-italic">"Voyage Vista made planning our honeymoon stress-free and magical. Highly recommend!"</p>
                <p class="has-text-weight-semibold mt-2">— Vivek Sharma</p>
            </div>
            <div class="column is-one-third has-text-centered">
                <figure class="image is-96x96 is-inline-block mb-3">
                    <img class="is-rounded" src="/tms/assets/images/t5.jpg" alt="User 2">
                </figure>
                <p class="is-italic">"Great customer support and curated packages. I’ll definitely book again."</p>
                <p class="has-text-weight-semibold mt-2">— Raj Mehta</p>
            </div>
            <div class="column is-one-third has-text-centered">
                <figure class="image is-96x96 is-inline-block mb-3">
                    <img class="is-rounded" src="/tms/assets/images/t3.jpg" alt="User 3">
                </figure>
                <p class="is-italic">"I planned a solo trip to the Himalayas, and Voyage Vista made it unforgettable."</p>
                <p class="has-text-weight-semibold mt-2">— Siddharth Bansal</p>
            </div>
        </div>
    </div>
</section>



<?php include('includes/footer.php'); ?>