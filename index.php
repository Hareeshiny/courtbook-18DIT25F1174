
<?php
/*
 * Full Name: HAREESHINY A/P S RAJANDRAN
 * Student Reg. Number: 18DIT25F1174
 * Class: DIT4D
 * Track & Group: SW4_G2
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Available Courts';

$courts = require __DIR__ . '/data/courts.php';

require __DIR__ . '/includes/header.php';
?>

<div class="row">
    <?php foreach ($courts as $court): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">

                    <h2 class="h5 card-title">
                        <?= htmlspecialchars($court['name']) ?>
                    </h2>

                    <p>
                        <strong>Court ID:</strong>
                        <?= htmlspecialchars($court['id']) ?>
                    </p>

                    <p>
                        <strong>Type:</strong>
                        <?= htmlspecialchars($court['type']) ?>
                    </p>

                    <p>
                        <strong>Normal Rate:</strong>
                        RM<?= number_format($court['normalRate'], 2) ?>/hour
                    </p>

                    <p>
                        <strong>Peak Rate:</strong>
                        RM<?= number_format($court['peakRate'], 2) ?>/hour
                    </p>

                    <a
                        href="booking_form.php?court=<?= urlencode($court['id']) ?>"
                        class="btn btn-primary"
                    >
                        Book Now
                    </a>

                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
