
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
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$courts = require __DIR__ . '/data/courts.php';

$errors = [];

$courtId = $_COOKIE['preferred_court'] ?? '';
$date = date('Y-m-d');
$startTime = '08:00';
$hours = '1';

if (isset($_GET['court']) && isset($courts[$_GET['court']])) {
    $courtId = $_GET['court'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courtId = filter_input(INPUT_POST, 'courtId', FILTER_UNSAFE_RAW) ?? '';
    $date = filter_input(INPUT_POST, 'date', FILTER_UNSAFE_RAW) ?? '';
    $startTime = filter_input(INPUT_POST, 'startTime', FILTER_UNSAFE_RAW) ?? '';
    $hours = filter_input(INPUT_POST, 'hours', FILTER_VALIDATE_INT);

    if (!isset($courts[$courtId])) {
        $errors[] = 'Please select a valid court.';
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
        $errors[] = 'Please enter a valid booking date.';
    } elseif ($date < date('Y-m-d')) {
        $errors[] = 'Booking date cannot be in the past.';
    }

    if (!preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $startTime)) {
        $errors[] = 'Start time must be between 08:00 and 21:00 in full hours.';
    }

    if ($hours === false || $hours === null || $hours < 1 || $hours > 4) {
        $errors[] = 'Booking duration must be between 1 and 4 hours.';
    }

    if (
        empty($errors) &&
        ((int)substr($startTime, 0, 2) + $hours) > 22
    ) {
        $errors[] = 'Booking must finish by 22:00.';
    }

    if (empty($errors)) {
        try {
            $fee = FeeCalculator::calculateBookingFee(
                $courtId,
                $startTime,
                $hours
            );

            $_SESSION['cart'][] = [
                'courtId' => $courtId,
                'courtName' => $courts[$courtId]['name'],
                'date' => $date,
                'startTime' => $startTime,
                'hours' => $hours,
                'fee' => $fee
            ];

            setcookie(
                'preferred_court',
                $courtId,
                [
                    'expires' => time() + (30 * 24 * 60 * 60),
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]
            );

            header('Location: cart.php');
            exit;

        } catch (InvalidArgumentException $e) {
            $errors[] = 'Unable to calculate the booking fee. Please check your booking details.';

            error_log(
                date('Y-m-d H:i:s') . ' ' . $e->getMessage() . PHP_EOL,
                3,
                __DIR__ . '/logs/app.log'
            );
        }
    }
}

$pageTitle = 'Book a Court';

require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post">

            <div class="mb-3">
                <label for="courtId" class="form-label">Court</label>

                <select name="courtId" id="courtId" class="form-select" required>
                    <option value="">Select Court</option>

                    <?php foreach ($courts as $court): ?>
                        <option
                            value="<?= htmlspecialchars($court['id']) ?>"
                            <?= $courtId === $court['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($court['name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">Booking Date</label>

                <input
                    type="date"
                    name="date"
                    id="date"
                    class="form-control"
                    value="<?= htmlspecialchars($date) ?>"
                    min="<?= date('Y-m-d') ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="startTime" class="form-label">Start Time</label>

                <select name="startTime" id="startTime" class="form-select" required>
                    <?php for ($hour = 8; $hour <= 21; $hour++): ?>
                        <?php $time = sprintf('%02d:00', $hour); ?>

                        <option
                            value="<?= $time ?>"
                            <?= $startTime === $time ? 'selected' : '' ?>
                        >
                            <?= $time ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="hours" class="form-label">Duration (Hours)</label>

                <select name="hours" id="hours" class="form-select" required>
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <option
                            value="<?= $i ?>"
                            <?= (string)$hours === (string)$i ? 'selected' : '' ?>
                        >
                            <?= $i ?> Hour(s)
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Add Booking to Cart
            </button>

        </form>

    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
