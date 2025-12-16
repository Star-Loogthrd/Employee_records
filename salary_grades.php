<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_admin();

$error = '';
$success = '';

$id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$name = '';
$min_salary = '';
$max_salary = '';

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM salary_grades WHERE id = ?');
    $stmt->execute([$id]);
    $grade = $stmt->fetch();
    if ($grade) {
        $name = $grade['name'];
        $min_salary = $grade['min_salary'];
        $max_salary = $grade['max_salary'];
    } else {
        $id = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = trim($_POST['name'] ?? '');
    $min_salary = trim($_POST['min_salary'] ?? '');
    $max_salary = trim($_POST['max_salary'] ?? '');

    if ($name === '') {
        $error = 'Name is required.';
    } else {
        $minValue = null;
        $maxValue = null;

        if ($min_salary !== '') {
            if (!is_numeric($min_salary)) {
                $error = 'Minimum salary must be a number.';
            } else {
                $minValue = $min_salary;
            }
        }

        if ($error === '' && $max_salary !== '') {
            if (!is_numeric($max_salary)) {
                $error = 'Maximum salary must be a number.';
            } else {
                $maxValue = $max_salary;
            }
        }

        if ($error === '') {
            try {
                if ($id > 0) {
                    $stmt = $pdo->prepare('UPDATE salary_grades SET name = ?, min_salary = ?, max_salary = ? WHERE id = ?');
                    $stmt->execute([$name, $minValue, $maxValue, $id]);
                    $success = 'Salary grade updated successfully.';
                } else {
                    $stmt = $pdo->prepare('INSERT INTO salary_grades (name, min_salary, max_salary) VALUES (?, ?, ?)');
                    $stmt->execute([$name, $minValue, $maxValue]);
                    $success = 'Salary grade added successfully.';
                    $name = '';
                    $min_salary = '';
                    $max_salary = '';
                    $id = 0;
                }
            } catch (PDOException $e) {
                $error = 'Error saving salary grade. The name might already exist.';
            }
        }
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    if ($deleteId > 0) {
        $stmt = $pdo->prepare('DELETE FROM salary_grades WHERE id = ?');
        $stmt->execute([$deleteId]);
        header('Location: salary_grades.php');
        exit;
    }
}

$stmt = $pdo->query('SELECT * FROM salary_grades ORDER BY name');
$grades = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<h1>Salary Grades</h1>
<?php if ($error !== ''): ?>
    <div class='alert alert-error'><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>
<?php if ($success !== ''): ?>
    <div class='alert alert-success'><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<form method='post' action='salary_grades.php'>
    <input type='hidden' name='id' value='<?php echo (int)$id; ?>'>

    <label for='name'>Grade Name</label>
    <input type='text' name='name' id='name' value='<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>' required>

    <label for='min_salary'>Minimum Salary</label>
    <input type='text' name='min_salary' id='min_salary' value='<?php echo htmlspecialchars($min_salary, ENT_QUOTES, 'UTF-8'); ?>'>

    <label for='max_salary'>Maximum Salary</label>
    <input type='text' name='max_salary' id='max_salary' value='<?php echo htmlspecialchars($max_salary, ENT_QUOTES, 'UTF-8'); ?>'>

    <div style='margin-top:10px;'>
        <button type='submit' class='btn btn-primary'><?php echo $id > 0 ? 'Update' : 'Add'; ?> Grade</button>
        <?php if ($id > 0): ?>
            <a href='salary_grades.php' class='btn btn-secondary'>Cancel</a>
        <?php endif; ?>
    </div>
</form>

<?php if (empty($grades)): ?>
    <p>No salary grades found.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Min Salary</th>
            <th>Max Salary</th>
            <th class='text-right'>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($grades as $grade): ?>
        <tr>
            <td><?php echo (int)$grade['id']; ?></td>
            <td><?php echo htmlspecialchars($grade['name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($grade['min_salary'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($grade['max_salary'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td class='text-right'>
                <a href='salary_grades.php?edit=<?php echo (int)$grade['id']; ?>' class='btn btn-secondary'>Edit</a>
                <a href='salary_grades.php?delete=<?php echo (int)$grade['id']; ?>' class='btn btn-danger' onclick="return confirm('Delete this salary grade?');">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php
include __DIR__ . '/includes/footer.php';
