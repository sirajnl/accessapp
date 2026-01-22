<?php
require_once 'includes/config.php';
check_login();

// Only Admin
if ($_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

require_once 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = clean_input($_POST['name']);
    $category = clean_input($_POST['category']);
    $description = clean_input($_POST['description']);
    $details_json = $_POST['details_json']; // Store as provided

    // Validate JSON
    json_decode($details_json);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $error = "Invalid JSON format in details field.";
    } else {
        $sql = "INSERT INTO products (name, category, description, details_json) VALUES (:name, :category, :description, :details_json)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'details_json' => $details_json
            ]);
            $success = "Product added successfully!";
        } catch (PDOException $e) {
            $error = "Error adding product: " . $e->getMessage();
        }
    }
}
?>

<div style="max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Add New Product / Scheme</h1>

    <?php if ($error): ?>
        <div
            style="background: rgba(255, 59, 48, 0.1); color: #ff3b30; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div
            style="background: rgba(52, 199, 89, 0.1); color: #34c759; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $success; ?> <a href="products.php" style="color: inherit; font-weight: bold;">View Schemes</a>
        </div>
    <?php endif; ?>

    <div class="card glass-panel">
        <form method="POST" action="">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" required placeholder="e.g. Gold Loan Premium">
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category">
                    <option value="Loan">Loan</option>
                    <option value="Investment">Investment</option>
                    <option value="Deposit">Deposit</option>
                    <option value="Mini Investment">Mini Investment</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Short Description</label>
                <textarea name="description" rows="2" placeholder="Brief overview of the product..."></textarea>
            </div>

            <div class="form-group">
                <label>Scheme Details (JSON Format)</label>
                <p style="font-size: 12px; color: var(--text-secondary); margin-bottom: 10px;">
                    Enter details as JSON. Example:<br>
                    <code>{"interest": "8.5%", "duration": "6 months", "gram_rate": 5000}</code>
                </p>
                <textarea name="details_json" rows="8" style="font-family: monospace;" required>{}</textarea>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">Create Scheme</button>
                <a href="products.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>