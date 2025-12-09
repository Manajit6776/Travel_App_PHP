<?php
session_start();
include('includes/dbconnect.php');
include('includes/header.php');
?>

<style>
    .tms-terms-section {
        padding: 3rem 1.5rem;
        background-color: #f9f9f9;
    }

    .tms-terms-box {
        background: #fff;
        padding: 3rem 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        max-width: 900px;
        margin: auto;
    }

    .tms-terms-title {
        font-size: 2.5rem;
        color: #2f3e46;
        margin-bottom: 1rem;
        border-left: 5px solid var(--tms-green, #00a884);
        padding-left: 0.75rem;
    }

    .tms-terms-subtitle {
        color: var(--tms-green, #00a884);
        font-size: 1.4rem;
        margin-top: 2rem;
        margin-bottom: 0.75rem;
    }

    .tms-terms-paragraph {
        color: #444;
        line-height: 1.7;
        font-size: 1rem;
        margin-bottom: 1.5rem;
    }

    @media screen and (max-width: 768px) {
        .tms-terms-box {
            padding: 2rem 1.5rem;
        }

        .tms-terms-title {
            font-size: 2rem;
        }

        .tms-terms-subtitle {
            font-size: 1.2rem;
        }
    }
</style>

<section class="section tms-terms-section">
    <div class="tms-terms-box">
        <h1 class="tms-terms-title">Terms & Conditions</h1>
        <p class="tms-terms-paragraph">
            Welcome to Voyage Vista. By accessing or using our website, you agree to comply with and be bound by the following terms and conditions.
        </p>

        <h2 class="tms-terms-subtitle">1. Booking & Payments</h2>
        <p class="tms-terms-paragraph">
            All bookings must be paid in full as per the package terms. Voyage Vista reserves the right to cancel incomplete or unpaid bookings.
        </p>

        <h2 class="tms-terms-subtitle">2. Cancellation & Refunds</h2>
        <p class="tms-terms-paragraph">
            Cancellations should be made at least 7 days before departure. Refunds are based on individual package policies and may include service deductions.
        </p>

        <h2 class="tms-terms-subtitle">3. Changes & Modifications</h2>
        <p class="tms-terms-paragraph">
            Voyage Vista may alter itineraries, prices, or schedules due to unforeseen circumstances. Customers will be informed of major changes in advance.
        </p>

        <h2 class="tms-terms-subtitle">4. User Conduct</h2>
        <p class="tms-terms-paragraph">
            Users must not misuse the site, submit false details, or violate community standards. Breaches may result in account restrictions or removal.
        </p>

        <h2 class="tms-terms-subtitle">5. Intellectual Property</h2>
        <p class="tms-terms-paragraph">
            All content, images, and branding on this site belong to Voyage Vista and may not be reused without prior written permission.
        </p>

        <h2 class="tms-terms-subtitle">6. Limitation of Liability</h2>
        <p class="tms-terms-paragraph">
            Voyage Vista is not responsible for delays, losses, or cancellations due to natural disasters or third-party failures.
        </p>

        <h2 class="tms-terms-subtitle">7. Contact</h2>
        <p class="tms-terms-paragraph">
            For questions regarding our terms, email us at <strong>support@voyagevista.com</strong>.
        </p>
    </div>
</section>

<?php include('includes/footer.php'); ?>