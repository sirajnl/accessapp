<?php
require_once 'includes/config.php';
check_login();
require_once 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strtoupper(clean_input($_POST['name']));
    $place = strtoupper(clean_input($_POST['place']));
    $phone = clean_input($_POST['phone']);
    $status = clean_input($_POST['status']);
    $feedback = clean_input($_POST['feedback']);
    $next_follow_up = !empty($_POST['next_follow_up']) ? $_POST['next_follow_up'] : NULL;
    $staff_id = $_SESSION['user_id'];

    if (empty($name) || empty($phone)) {
        $error = "Name and Phone Number are required.";
    } else {
        $sql = "INSERT INTO customers (staff_id, name, place, phone, status, feedback, next_follow_up) VALUES (:staff_id, :name, :place, :phone, :status, :feedback, :next_follow_up)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                'staff_id' => $staff_id,
                'name' => $name,
                'place' => $place,
                'phone' => $phone,
                'status' => $status,
                'feedback' => $feedback,
                'next_follow_up' => $next_follow_up
            ]);
            $success = "Customer added successfully!";
        } catch (PDOException $e) {
            $error = "Error adding customer: " . $e->getMessage();
        }
    }
}
?>

<div style="max-width: 600px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Add New Customer</h1>

    <?php if ($error): ?>
        <div
            style="background: rgba(255, 59, 48, 0.1); color: #ff3b30; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div
            style="background: rgba(52, 199, 89, 0.1); color: #34c759; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $success; ?> <a href="customers.php" style="color: inherit; font-weight: bold;">View List</a>
        </div>
    <?php endif; ?>

    <div class="card glass-panel">
        <form method="POST" action="">
            <div class="form-group">
                <label>Customer Name *</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="text" name="phone" required>
            </div>

            <div class="form-group">
                <label>Place</label>
                <input type="text" name="place">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="cool">Cool (Default)</option>
                    <option value="hot">Hot</option>
                    <option value="warm">Warm</option>
                    <option value="call_back">Call Back</option>
                    <option value="appointment">Appointment</option>
                    <option value="closed">Closed</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <div class="form-group">
                <label>Feedback / Notes</label>
                <textarea name="feedback" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label>Next Follow Up Date</label>
                <input type="date" name="next_follow_up">
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">Save Customer</button>
                <a href="customers.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>