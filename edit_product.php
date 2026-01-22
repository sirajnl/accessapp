<?php
require_once 'includes/config.php';
check_login();

// Only Admin
if ($_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

$error = '';
$success = '';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = $_GET['id'];

// Fetch Initial Product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = clean_input($_POST['name']);
    $category = clean_input($_POST['category']);
    $description = clean_input($_POST['description']);
    $details_json = $_POST['details_json'];

    // Validate JSON
    json_decode($details_json);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $error = "Invalid JSON format in details field.";
    } else {
        $sql = "UPDATE products SET name=:name, category=:category, description=:description, details_json=:details_json WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'details_json' => $details_json,
                'id' => $id
            ]);
            $success = "Product updated successfully!";
            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $product = $stmt->fetch();
        } catch (PDOException $e) {
            $error = "Error updating product: " . $e->getMessage();
        }
    }
}

require_once 'includes/header.php';
?>

<div style="max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Edit Product / Scheme</h1>

    <?php if ($error): ?>
        <div
            style="background: rgba(255, 59, 48, 0.1); color: #ff3b30; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div
            style="background: rgba(52, 199, 89, 0.1); color: #34c759; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $success; ?> <a href="products.php" style="color: inherit; font-weight: bold;">Back to List</a>
        </div>
    <?php endif; ?>

    <div class="card glass-panel">
        <form method="POST" action="">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category">
                    <option value="Loan" <?php if ($product['category'] == 'Loan')
                        echo 'selected'; ?>>Loan</option>
                    <option value="Investment" <?php if ($product['category'] == 'Investment')
                        echo 'selected'; ?>
                        >Investment</option>
                    <option value="Deposit" <?php if ($product['category'] == 'Deposit')
                        echo 'selected'; ?>>Deposit
                    </option>
                    <option value="Mini Investment" <?php if ($product['category'] == 'Mini Investment')
                        echo 'selected'; ?>>Mini Investment</option>
                </select>
            </div>

            <div class="form-group">
                <label>Short Description</label>
                <textarea name="description"
                    rows="2"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Scheme Details (JSON Format)</label>
                <textarea name="details_json" rows="12" style="font-family: monospace;"
                    required><?php echo htmlspecialchars($product['details_json']); ?></textarea>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">Update Scheme</button>
                <a href="products.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>