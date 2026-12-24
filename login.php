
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

$users = require __DIR__ . '/data/users.php';

$error = '';
$email = '';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    $lockKey = 'login_attempts';
    $lockTimeKey = 'login_lock_time';

    if (
        isset($_SESSION[$lockTimeKey]) &&
        time() - $_SESSION[$lockTimeKey] < 300
    ) {
        $remaining = 300 - (time() - $_SESSION[$lockTimeKey]);

        $error = "Account temporarily locked. Please wait "
            . ceil($remaining / 60) . " minute(s).";
    } else {
        if (isset($_SESSION[$lockTimeKey])) {
            unset($_SESSION[$lockTimeKey]);
            $_SESSION[$lockKey] = 0;
        }

        $validUser = false;

        foreach ($users as $user) {
            if (
                $email &&
                $email === $user['email'] &&
                password_verify($password, $user['password'])
            ) {
                $validUser = true;

                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'name' => $user['name'],
                    'email' => $user['email']
                ];

                $_SESSION['last_activity'] = time();
                $_SESSION[$lockKey] = 0;

                header('Location: index.php');
                exit;
            }
        }

        if (!$validUser) {
            $_SESSION[$lockKey] = ($_SESSION[$lockKey] ?? 0) + 1;

            $error = 'Invalid email or password.';

            if ($_SESSION[$lockKey] >= 3) {
                $_SESSION[$lockTimeKey] = time();
                $error = 'Too many failed attempts. Login locked for 5 minutes.';
            }
        }
    }
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <h2 class="mb-3">Login</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'timeout'): ?>
            <div class="alert alert-warning">
                Your session has expired. Please log in again.
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="<?= htmlspecialchars($email ?? '') ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Login
            </button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
