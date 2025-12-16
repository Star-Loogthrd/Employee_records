<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_admin();

$error = '';

$first_name = '';
$last_name = '';
$email = '';
$phone = '';
$address = '';
$position = '';
$salary = '';
$status = 'active';

$department_id = '';
$salary_grade_id = '';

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

            $stmt = $pdo->prepare('INSERT INTO employees (first_name, last_name, email, phone, address, position, salary, department_id, salary_grade_id, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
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
                $_SESSION['user']['id'],
            ]);

            header('Location: employees.php');
            exit;
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<style>
    .form-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .page-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .page-header h1 {
        margin: 0;
        font-size: 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .page-icon svg {
        width: 24px;
        height: 24px;
        color: white;
    }

    .form-section {
        background: #f9fafb;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e5e7eb;
    }

    .form-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 1.25rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-section-title::before {
        content: '';
        width: 4px;
        height: 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }

    .form-grid-full {
        grid-column: 1 / -1;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    form label {
        display: block;
        margin-top: 0;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #374151;
        font-size: 0.9rem;
    }

    .required::after {
        content: '*';
        color: #ef4444;
        margin-left: 4px;
    }

    form input, form select, form textarea {
        width: 100%;
        padding: 0.75rem;
        margin-top: 0;
        box-sizing: border-box;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        font-family: inherit;
        background: white;
    }

    form input:focus, form select:focus, form textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    form input:hover, form select:hover, form textarea:hover {
        border-color: #cbd5e1;
    }

    select[multiple] {
        min-height: 120px;
        padding: 0.5rem;
    }

    select[multiple] option {
        padding: 0.5rem;
        border-radius: 4px;
        margin: 2px 0;
    }

    select[multiple] option:hover {
        background: #f3f4f6;
    }

    .form-help-text {
        font-size: 0.85rem;
        color: #6b7280;
        margin-top: 0.375rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .form-help-text svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 2px solid #e5e7eb;
    }

    .alert {
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        border-radius: 12px;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        font-weight: 500;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 2px solid #fca5a5;
    }

    .alert-error svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        color: #dc2626;
    }

    .input-icon-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #9ca3af;
        pointer-events: none;
    }

    .input-with-icon {
        padding-left: 2.5rem;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .page-header h1 {
            font-size: 1.5rem;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="form-container">
    <div class="page-header">
        <div class="page-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 0112 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
        </div>
        <h1>Add New Employee</h1>
    </div>

    <?php if ($error !== ''): ?>
        <div class='alert alert-error'>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
    <?php endif; ?>

    <form method='post' action='employee_add.php'>
        <!-- Personal Information Section -->
        <div class="form-section">
            <h2 class="form-section-title">Personal Information</h2>
            <div class="form-grid">
                <div class="form-group">
                    <label for='first_name' class="required">First Name</label>
                    <div class="input-icon-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <input type='text' name='first_name' id='first_name' class="input-with-icon" value='<?php echo htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8'); ?>' required>
                    </div>
                </div>

                <div class="form-group">
                    <label for='last_name' class="required">Last Name</label>
                    <div class="input-icon-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <input type='text' name='last_name' id='last_name' class="input-with-icon" value='<?php echo htmlspecialchars($last_name, ENT_QUOTES, 'UTF-8'); ?>' required>
                    </div>
                </div>

                <div class="form-group">
                    <label for='email' class="required">Email</label>
                    <div class="input-icon-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <input type='email' name='email' id='email' class="input-with-icon" value='<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>' required>
                    </div>
                </div>

                <div class="form-group">
                    <label for='phone'>Phone</label>
                    <div class="input-icon-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <input type='text' name='phone' id='phone' class="input-with-icon" value='<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>'>
                    </div>
                </div>

                <div class="form-group form-grid-full">
                    <label for='address'>Address</label>
                    <textarea name='address' id='address' rows='3'><?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Job Information Section -->
        <div class="form-section">
            <h2 class="form-section-title">Job Information</h2>
            <div class="form-grid">
                <div class="form-group">
                    <label for='position'>Position</label>
                    <div class="input-icon-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <input type='text' name='position' id='position' class="input-with-icon" value='<?php echo htmlspecialchars($position, ENT_QUOTES, 'UTF-8'); ?>'>
                    </div>
                </div>

                <div class="form-group">
                    <label for='salary'>Salary</label>
                    <div class="input-icon-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <input type='text' name='salary' id='salary' class="input-with-icon" value='<?php echo htmlspecialchars($salary, ENT_QUOTES, 'UTF-8'); ?>'>
                    </div>
                </div>

                <div class="form-group">
                    <label for='department_id'>Department</label>
                    <select name='department_id' id='department_id'>
                        <option value=''>-- Select Department --</option>
                        <?php foreach ($departments as $department): ?>
                            <option value='<?php echo (int)$department['id']; ?>' <?php echo (string)$department_id === (string)$department['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($department['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for='salary_grade_id'>Salary Grade</label>
                    <select name='salary_grade_id' id='salary_grade_id'>
                        <option value=''>-- Select Salary Grade --</option>
                        <?php foreach ($salaryGrades as $grade): ?>
                            <option value='<?php echo (int)$grade['id']; ?>' <?php echo (string)$salary_grade_id === (string)$grade['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($grade['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for='status'>Status</label>
                    <select name='status' id='status'>
                        <option value='active' <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value='inactive' <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class='form-actions'>
            <button type='submit' class='btn btn-primary'>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Save Employee
            </button>
            <a href='employees.php' class='btn btn-secondary'>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Cancel
            </a>
        </div>
    </form>
</div>

<?php
include __DIR__ . '/includes/footer.php';
?>