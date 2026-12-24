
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
require_once __DIR__ . '/includes/auth.php';

$cart = $_SESSION['cart'] ?? [];

// Remove booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    $bookingIndex = filter_input(INPUT_POST, 'remove', FILTER_VALIDATE_INT);

    if ($bookingIndex !== false && $bookingIndex !== null && isset($cart[$bookingIndex])) {
        unset($_SESSION['cart'][$bookingIndex]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    header('Location: cart.php');
    exit;
}

$pageTitle = 'My Booking Cart';
require_once __DIR__ . '/includes/header.php';

$totalFee = 0.0;
?>

<div class="container mt-4">
    <h2>My Booking Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="alert alert-info">
            Your cart is empty.
        </div>

        <a href="booking_form.php" class="btn btn-primary">
            Make a Booking
        </a>

    <?php else: ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Court</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>Hours</th>
                        <th>Original Fee (RM)</th>
                        <th>Discount (10%) (RM)</th>
                        <th>Final Fee (RM)</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($_SESSION['cart'] as $index => $booking): ?>

                        <?php
                        $finalFee = (float)$booking['fee'];

                        if ((int)$booking['hours'] >= 3) {
                            $originalFee = round($finalFee / 0.90, 2);
                            $discount = round($originalFee - $finalFee, 2);
                        } else {
                            $originalFee = $finalFee;
                            $discount = 0.00;
                        }
                        ?>

                        <tr>
                            <td><?= htmlspecialchars($booking['courtName']) ?></td>
                            <td><?= htmlspecialchars($booking['date']) ?></td>
                            <td><?= htmlspecialchars($booking['startTime']) ?></td>
                            <td><?= htmlspecialchars((string)$booking['hours']) ?></td>
                            <td><?= number_format($originalFee, 2) ?></td>
                            <td><?= number_format($discount, 2) ?></td>
                            <td><?= number_format($finalFee, 2) ?></td>

                            <td>
                                <form method="post" action="cart.php">
                                    <button type="submit"
                                            name="remove"
                                            value="<?= (int)$index ?>"
                                            class="btn btn-danger btn-sm">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <?php $totalFee += $finalFee; ?>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h4 class="text-end">
            Total Fee: RM <?= number_format($totalFee, 2) ?>
        </h4>

        <a href="booking_form.php" class="btn btn-primary">
            Add Another Booking
        </a>

    <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
