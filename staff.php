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

// Handle Add Staff
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = clean_input($_POST['name']);
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO staff (name, username, password_hash, role) VALUES (:name, :username, :hash, :role)";
    $stmt = $pdo->prepare($sql);
    try {
        $stmt->execute(['name' => $name, 'username' => $username, 'hash' => $hash, 'role' => $role]);
        $success = "Staff added successfully.";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($id != $_SESSION['user_id']) { // Check not deleting self
        $stmt = $pdo->prepare("DELETE FROM staff WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $success = "Staff deleted.";
    } else {
        $error = "Cannot delete yourself.";
    }
}

// List Staff
$stmt = $pdo->query("SELECT * FROM staff ORDER BY created_at DESC");
$staff_members = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Manage Staff Members</h1>
</div>

<?php if ($success): ?>
    <div style="color: var(--success-color); margin-bottom: 10px;">
        <?php echo $success; ?>
    </div>
<?php endif; ?>
<?php if ($error): ?>
    <div style="color: var(--danger-color); margin-bottom: 10px;">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="card glass-panel">
    <h3>Add New Staff Member</h3>
    <form method="POST" action="">
        <input type="hidden" name="action" value="add">
        <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Login Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Access Level (Role)</label>
                <select name="role">
                    <option value="staff">Staff - Regular Access</option>
                    <option value="admin">Administrator - Full Access</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Create Account</button>
    </form>
</div>

<div class="card glass-panel">
    <h3>Staff Directory</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($staff_members as $s): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($s['name']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($s['username']); ?>
                        </td>
                        <td><span class="badge <?php echo $s['role'] == 'admin' ? 'status-hot' : 'status-cool'; ?>">
                                <?php echo ucfirst($s['role']); ?>
                            </span></td>
                        <td>
                            <?php echo date('M d, Y', strtotime($s['created_at'])); ?>
                        </td>
                        <td>
                            <?php if ($s['id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?php echo $s['id']; ?>" class="btn btn-danger btn-sm delete-confirm"><i
                                        class="fa-solid fa-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>