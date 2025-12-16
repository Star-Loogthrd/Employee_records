<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_admin();

$error = '';
$success = '';

$id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$name = '';
$code = '';

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM departments WHERE id = ?');
    $stmt->execute([$id]);
    $department = $stmt->fetch();
    if ($department) {
        $name = $department['name'];
        $code = $department['code'];
    } else {
        $id = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = trim($_POST['name'] ?? '');
    $code = trim($_POST['code'] ?? '');

    if ($name === '' || $code === '') {
        $error = 'Name and code are required.';
    } else {
        try {
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE departments SET name = ?, code = ? WHERE id = ?');
                $stmt->execute([$name, $code, $id]);
                $success = 'Department updated successfully.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO departments (name, code) VALUES (?, ?)');
                $stmt->execute([$name, $code]);
                $success = 'Department added successfully.';
                $name = '';
                $code = '';
                $id = 0;
            }
        } catch (PDOException $e) {
            $error = 'Error saving department. The code might already exist.';
        }
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    if ($deleteId > 0) {
        $stmt = $pdo->prepare('DELETE FROM departments WHERE id = ?');
        $stmt->execute([$deleteId]);
        header('Location: departments.php');
        exit;
    }
}

$stmt = $pdo->query('SELECT * FROM departments ORDER BY name');
$departments = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<h1>Departments</h1>
<?php if ($error !== ''): ?>
    <div class='alert alert-error'><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>
<?php if ($success !== ''): ?>
    <div class='alert alert-success'><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<form method='post' action='departments.php'>
    <input type='hidden' name='id' value='<?php echo (int)$id; ?>'>

    <label for='name'>Department Name</label>
    <input type='text' name='name' id='name' value='<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>' required>

    <label for='code'>Code</label>
    <input type='text' name='code' id='code' value='<?php echo htmlspecialchars($code, ENT_QUOTES, 'UTF-8'); ?>' required>

    <div style='margin-top:10px;'>
        <button type='submit' class='btn btn-primary'><?php echo $id > 0 ? 'Update' : 'Add'; ?> Department</button>
        <?php if ($id > 0): ?>
            <a href='departments.php' class='btn btn-secondary'>Cancel</a>
        <?php endif; ?>
    </div>
</form>

<?php if (empty($departments)): ?>
    <p>No departments found.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Code</th>
            <th class='text-right'>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($departments as $department): ?>
        <tr>
            <td><?php echo (int)$department['id']; ?></td>
            <td><?php echo htmlspecialchars($department['name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($department['code'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td class='text-right'>
                <a href='departments.php?edit=<?php echo (int)$department['id']; ?>' class='btn btn-secondary'>Edit</a>
                <a href='departments.php?delete=<?php echo (int)$department['id']; ?>' class='btn btn-danger' onclick="return confirm('Delete this department?');">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php
include __DIR__ . '/includes/footer.php';
