<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: employees.php');
    exit;
}

$error = '';

$department_id = '';
$salary_grade_id = '';
$address = '';

$departmentsStmt = $pdo->query('SELECT id, name FROM departments ORDER BY name');
$departments = $departmentsStmt->fetchAll();

$salaryGradesStmt = $pdo->query('SELECT id, name FROM salary_grades ORDER BY name');
$salaryGrades = $salaryGradesStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $status = $_POST['status'] ?? 'active';

    $department_id = isset($_POST['department_id']) ? trim($_POST['department_id']) : '';
    $salary_grade_id = isset($_POST['salary_grade_id']) ? trim($_POST['salary_grade_id']) : '';

    if ($first_name === '' || $last_name === '' || $email === '') {
        $error = 'First name, last name and email are required.';
    } else {
        if ($salary === '') {
            $salaryValue = null;
        } else {
            if (!is_numeric($salary)) {
                $error = 'Salary must be a number.';
            } else {
                $salaryValue = $salary;
            }
        }

        if ($error === '') {
            $departmentIdValue = $department_id !== '' ? (int)$department_id : null;
            $salaryGradeIdValue = $salary_grade_id !== '' ? (int)$salary_grade_id : null;

            $stmt = $pdo->prepare('UPDATE employees SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ?, position = ?, salary = ?, department_id = ?, salary_grade_id = ?, status = ?, updated_at = NOW() WHERE id = ?');
            $stmt->execute([
                $first_name,
                $last_name,
                $email,
                $phone,
                $address !== '' ? $address : null,
                $position,
                $salaryValue,
                $departmentIdValue,
                $salaryGradeIdValue,
                $status,
                $id,
            ]);

            header('Location: employees.php');
            exit;
        }
    }
} else {
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE id = ?');
    $stmt->execute([$id]);
    $employee = $stmt->fetch();
    if (!$employee) {
        header('Location: employees.php');
        exit;
    }

    $first_name = $employee['first_name'];
    $last_name = $employee['last_name'];
    $email = $employee['email'];
    $phone = $employee['phone'];
    $address = $employee['address'] ?? '';
    $position = $employee['position'];
    $salary = $employee['salary'];
    $status = $employee['status'];
    $department_id = $employee['department_id'] ?? '';
    $salary_grade_id = $employee['salary_grade_id'] ?? '';
}

include __DIR__ . '/includes/header.php';
?>
<h1>Edit Employee</h1>
<?php if ($error !== ''): ?>
    <div class='alert alert-error'><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>
<form method='post' action='employee_edit.php?id=<?php echo $id; ?>'>
    <label for='first_name'>First name</label>
    <input type='text' name='first_name' id='first_name' value='<?php echo htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8'); ?>' required>

    <label for='last_name'>Last name</label>
    <input type='text' name='last_name' id='last_name' value='<?php echo htmlspecialchars($last_name, ENT_QUOTES, 'UTF-8'); ?>' required>

    <label for='email'>Email</label>
    <input type='email' name='email' id='email' value='<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>' required>

    <label for='phone'>Phone</label>
    <input type='text' name='phone' id='phone' value='<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>'>

    <label for='address'>Address</label>
    <textarea name='address' id='address' rows='3'><?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></textarea>

    <label for='position'>Position</label>
    <input type='text' name='position' id='position' value='<?php echo htmlspecialchars($position, ENT_QUOTES, 'UTF-8'); ?>'>

    <label for='salary'>Salary</label>
    <input type='text' name='salary' id='salary' value='<?php echo htmlspecialchars($salary, ENT_QUOTES, 'UTF-8'); ?>'>

    <label for='department_id'>Department</label>
    <select name='department_id' id='department_id'>
        <option value=''>-- Select Department --</option>
        <?php foreach ($departments as $department): ?>
            <option value='<?php echo (int)$department['id']; ?>' <?php echo (string)$department_id === (string)$department['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($department['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for='salary_grade_id'>Salary Grade</label>
    <select name='salary_grade_id' id='salary_grade_id'>
        <option value=''>-- Select Salary Grade --</option>
        <?php foreach ($salaryGrades as $grade): ?>
            <option value='<?php echo (int)$grade['id']; ?>' <?php echo (string)$salary_grade_id === (string)$grade['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($grade['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for='status'>Status</label>
    <select name='status' id='status'>
        <option value='active' <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
        <option value='inactive' <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
    </select>

    <div style='margin-top:10px;'>
        <button type='submit' class='btn btn-primary'>Save</button>
        <a href='employees.php' class='btn btn-secondary'>Cancel</a>
    </div>
</form>
<?php
include __DIR__ . '/includes/footer.php';
