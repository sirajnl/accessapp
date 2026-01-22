<?php
require_once 'includes/config.php';
check_login();

if ($_SESSION['role'] !== 'admin') {
    die("Only admins can refresh product data.");
}

try {
    // Delete existing products to avoid duplicates and ensure fresh data
    $pdo->exec("DELETE FROM products");

    $products = [
        [
            'Gold Deposit',
            'Investment',
            'Gold deposit scheme',
            json_encode([
                "schemes" => [
                    ["per_gram" => 4500, "profit" => "7% /year"],
                    ["per_gram" => 5000, "profit" => "6% /year"]
                ]
            ])
        ],
        [
            'Fixed Deposit',
            'Investment',
            'High yield fixed deposit',
            json_encode([
                "profit_range" => "12% to 25% /year"
            ])
        ],
        [
            'Gold Loan',
            'Loan',
            'Regular Gold Loan',
            json_encode([
                "amount" => "75% * daily market value",
                "interest" => "8.5 % / 6 months"
            ])
        ],
        [
            'Zero % Gold Loan',
            'Loan',
            'Zero interest gold loan scheme',
            json_encode([
                "gram_rate" => 4100,
                "locking" => "6 month or 1 year",
                "processing_fee" => "0.5% in 6 months",
                "features" => "Acknowledgement given to customer"
            ])
        ],
        [
            'Karshika Vaipa Gold Loan',
            'Loan',
            'Agricultural Gold Loan',
            json_encode([
                "gram_rate" => 5000,
                "interest" => "4% / year",
                "withdrawal" => "Any time withdrawal",
                "documents" => ["5 cent land tax", "Any other ID proof"]
            ])
        ],
        [
            'Fixed Gold Loan',
            'Loan',
            'Fixed rate gold loan',
            json_encode([
                "gram_rate" => 6300,
                "interest" => "12% / year",
                "withdrawal" => "Any time withdrawal"
            ])
        ],
        [
            'Business Loan',
            'Loan',
            'Commercial Business Loan',
            json_encode([
                "amount" => 60000,
                "locking_in_account" => 10000,
                "duration" => "120 days",
                "emi" => "520rs for 119 days | 220rs for 1 day",
                "fine" => "150 per day",
                "interest_amt" => 2100,
                "interest_percent" => "3.5%",
                "documents" => ["Customer ID proof", "2 blank checks", "200 stamp paper", "Shop/Municipality License"]
            ])
        ],
        [
            'Mini Investment',
            'Investment',
            'Monthly mini investment scheme',
            json_encode([
                "duration" => "20 months",
                "schemes" => [
                    ["monthly" => 500, "return_cash" => 10500],
                    ["monthly" => 1000, "return_cash" => 21000],
                    ["monthly" => 1500, "return_cash" => 31500],
                    ["monthly" => 2500, "return_cash" => 52500],
                    ["monthly" => 5000, "return_cash" => 105500],
                    ["monthly" => 10000, "return_cash" => 211000]
                ]
            ])
        ]
    ];

    $stmt = $pdo->prepare("INSERT INTO products (name, category, description, details_json) VALUES (?, ?, ?, ?)");
    foreach ($products as $p) {
        $stmt->execute($p);
    }

    echo "Product data refreshed successfully. <a href='products.php'>Go back</a>";
} catch (Exception $e) {
    die("Error refreshing data: " . $e->getMessage());
}
?>