<?php
require_once 'includes/config.php';
$msg = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Simulation
    $msg = "If an account exists with that email, a reset link has been sent.";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - MarketingOS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-page">
    <div class="card glass-panel login-card">
        <h2 style="text-align: center; margin-bottom: 30px;">Reset Password</h2>

        <?php if ($msg): ?>
            <div
                style="background: rgba(52, 199, 89, 0.1); color: #34c759; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Enter your email address</label>
                <input type="email" name="email" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Send Reset Link</button>
        </form>
        <div style="text-align: center; margin-top: 15px;">
            <a href="index.php" style="color: var(--text-secondary); text-decoration: none; font-size: 14px;">Back to
                Login</a>
        </div>
    </div>
</body>

</html>