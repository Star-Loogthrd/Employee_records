<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_admin();

$error = '';
$success = '';

// Get all employees without user accounts
$employeesWithoutUsers = $pdo->query('
    SELECT e.* FROM employees e 
    LEFT JOIN users u ON u.employee_id = e.id 
    WHERE u.id IS NULL 
    ORDER BY e.first_name, e.last_name
')->fetchAll();

// Get all existing users with employee info
$usersQuery = $pdo->query('
    SELECT u.*, e.first_name, e.last_name, e.position, e.salary 
    FROM users u 
    LEFT JOIN employees e ON u.employee_id = e.id 
    ORDER BY u.role DESC, u.username
');
$users = $usersQuery->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = isset($_POST['employee_id']) ? (int)$_POST['employee_id'] : 0;
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'user';

    if ($employee_id <= 0 || $username === '' || $password === '') {
        $error = 'Employee, username and password are required.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password, role, employee_id) VALUES (?, ?, ?, ?)');
            $stmt->execute([$username, $hash, $role, $employee_id]);
            $success = 'User account created successfully.';
        } catch (PDOException $e) {
            $error = 'Error creating user account. Username might already exist.';
        }
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    if ($deleteId > 0) {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$deleteId]);
        header('Location: users.php');
        exit;
    }
}

include __DIR__ . '/includes/header.php';
?>
<h1>User Management</h1>
<?php if ($error !== ''): ?>
    <div class='alert alert-error'><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>
<?php if ($success !== ''): ?>
    <div class='alert alert-success'><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<div style='display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;'>
    <!-- Create User Form -->
    <div>
        <h2>Create New User Account</h2>
        <?php if (empty($employeesWithoutUsers)): ?>
            <p>All employees already have user accounts.</p>
        <?php else: ?>
        <form method='post' action='users.php'>
            <label for='employee_id'>Select Employee</label>
            <select name='employee_id' id='employee_id' required>
                <option value=''>-- Select Employee --</option>
                <?php foreach ($employeesWithoutUsers as $employee): ?>
                    <option value='<?php echo (int)$employee['id']; ?>'>
                        <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                        - <?php echo htmlspecialchars($employee['position'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for='username'>Username</label>
            <input type='text' name='username' id='username' required>

            <label for='password'>Password</label>
            <input type='password' name='password' id='password' required>

            <label for='role'>Role</label>
            <select name='role' id='role'>
                <option value='user'>User (Employee)</option>
                <option value='admin'>Admin</option>
            </select>

            <div style='margin-top:10px;'>
                <button type='submit' class='btn btn-primary'>Create User Account</button>
            </div>
        </form>
        <?php endif; ?>
    </div>

    <!-- Existing Users -->
    <div>
        <h2>Existing User Accounts</h2>
        <?php if (empty($users)): ?>
            <p>No user accounts found.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Employee</th>
                    <th>Position</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <span style='padding: 2px 8px; border-radius: 4px; font-size: 0.85rem; 
                            <?php echo $user['role'] === 'admin' ? 'background: #dbeafe; color: #1e40af;' : 'background: #dcfce7; color: #166534;'; ?>'>
                            <?php echo ucfirst(htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8')); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($user['first_name']): ?>
                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                        <?php else: ?>
                            <em>Not linked</em>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($user['position'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <?php if ($user['role'] !== 'admin'): ?>
                            <a href='users.php?delete=<?php echo (int)$user['id']; ?>' 
                               class='btn btn-danger' 
                               onclick="return confirm('Delete this user account?');">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php
include __DIR__ . '/includes/footer.php';
