<?php
require_once 'includes/config.php';
check_login();
require_once 'includes/header.php';

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY category, name");
$products = $stmt->fetchAll();

function getIconClass($category)
{
    $c = strtolower($category);
    if (strpos($c, 'loan') !== false)
        return 'icon-loan fa-hand-holding-dollar';
    if (strpos($c, 'invest') !== false)
        return 'icon-investment fa-chart-line';
    if (strpos($c, 'deposit') !== false)
        return 'icon-deposit fa-piggy-bank';
    return 'icon-mini fa-star';
}

function getHighlightValue($details)
{
    if (!$details)
        return "-";
    // Check various keys for a summary value
    $keys = ['interest', 'profit', 'return', 'profit_range', 'gram_rate', 'amount', 'interest_percent'];
    foreach ($keys as $k) {
        if (isset($details[$k])) {
            $val = $details[$k];
            if (is_numeric($val) && $k == 'amount')
                return "₹" . number_format($val);
            return $val;
        }
    }
    return "-";
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h1>Product Schemes</h1>
    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="add_product.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Scheme</a>
    <?php endif; ?>
</div>

<div class="product-list-container">
    <?php if (empty($products)): ?>
        <div class="card glass-panel" style="text-align: center; padding: 40px;">
            <h3>No products found.</h3>
            <p>Go to Add Scheme to create one.</p>
        </div>
    <?php endif; ?>

    <?php foreach ($products as $p):
        $details = json_decode($p['details_json'], true);
        $iconData = getIconClass($p['category']);
        $iconParts = explode(' ', $iconData);
        $bgClass = $iconParts[0];
        $faIcon = $iconParts[1];

        $highlight = getHighlightValue($details);
        ?>
        <div style="margin-bottom: 15px;">
            <div class="product-item-row" onclick="toggleDetails(<?php echo $p['id']; ?>)" style="cursor: pointer;">
                <div class="product-icon-box <?php echo $bgClass; ?>">
                    <i class="fa-solid <?php echo $faIcon; ?>"></i>
                </div>

                <div class="product-info-main">
                    <h3 class="product-title-text"><?php echo htmlspecialchars($p['name']); ?></h3>
                    <p class="product-subtitle-text"><?php echo htmlspecialchars($p['description']); ?></p>
                </div>

                <div class="product-meta-highlight">
                    <span class="highlight-label">Key Rate / Info</span>
                    <span class="highlight-value"><?php echo htmlspecialchars($highlight); ?></span>
                </div>

                <div class="product-actions" onclick="event.stopPropagation();">
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm" title="Edit">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm delete-confirm"
                            title="Delete">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    <?php endif; ?>
                    <button class="btn btn-secondary btn-sm">
                        <i class="fa-solid fa-chevron-down" id="icon-<?php echo $p['id']; ?>"></i>
                    </button>
                </div>
            </div>

            <div id="details-<?php echo $p['id']; ?>" class="product-details-drawer glass-panel"
                style="display: none; padding: 25px; gap: 30px;">
                <?php if ($details): ?>
                    <?php foreach ($details as $key => $val): ?>
                        <div class="detail-group" style="border-left: 3px solid var(--primary-color); padding-left: 15px;">
                            <label
                                style="color: var(--text-secondary); font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">
                                <?php echo str_replace(['_', 'amt', 'calc'], [' ', 'Amount', 'Calculation'], $key); ?>
                            </label>
                            <div style="font-size: 15px; color: var(--text-color); font-weight: 500;">
                                <?php
                                if (is_array($val)) {
                                    if (isset($val[0]) && is_array($val[0])) {
                                        // Complex nested schemes (like Mini Investment / Gold Deposit tiers)
                                        foreach ($val as $item) {
                                            echo "<div style='background: rgba(255,255,255,0.5); border: 1px solid rgba(0,0,0,0.05); padding: 10px; border-radius: 8px; margin-bottom:8px; display: flex; flex-wrap: wrap; gap: 15px;'>";
                                            foreach ($item as $ik => $iv) {
                                                echo "<div><span style='font-size: 10px; color: #86868b; text-transform: uppercase; display: block;'>$ik</span><strong>$iv</strong></div>";
                                            }
                                            echo "</div>";
                                        }
                                    } else {
                                        // Simple list (like documents)
                                        echo "<ul style='margin: 5px 0; padding-left: 20px;'>";
                                        foreach ($val as $li)
                                            echo "<li>" . htmlspecialchars($li) . "</li>";
                                        echo "</ul>";
                                    }
                                } else {
                                    // Strings / Numbers
                                    echo nl2br(htmlspecialchars($val));
                                }
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: var(--text-secondary); grid-column: 1/-1; text-align: center;">No additional details
                        available for this scheme.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
    function toggleDetails(id) {
        const drawer = document.getElementById('details-' + id);
        const icon = document.getElementById('icon-' + id);
        const isHidden = drawer.style.display === 'none';

        if (isHidden) {
            drawer.style.display = 'grid';
            icon.style.transform = 'rotate(180deg)';
        } else {
            drawer.style.display = 'none';
            icon.style.transform = 'rotate(0deg)';
        }
    }
</script>

<style>
    .fa-chevron-down {
        transition: transform 0.3s ease;
    }

    .detail-group {
        break-inside: avoid;
    }
</style>

<?php require_once 'includes/footer.php'; ?>