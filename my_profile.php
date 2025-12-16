<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

// Get the logged-in user's employee information
$employee = null;
if (isset($_SESSION['user']['employee_id']) && $_SESSION['user']['employee_id']) {
    $stmt = $pdo->prepare('
        SELECT e.*, d.name AS department_name, sg.name AS salary_grade_name
        FROM employees e
        LEFT JOIN departments d ON e.department_id = d.id
        LEFT JOIN salary_grades sg ON e.salary_grade_id = sg.id
        WHERE e.id = ?
    ');
    $stmt->execute([$_SESSION['user']['employee_id']]);
    $employee = $stmt->fetch();
}

include __DIR__ . '/includes/header.php';
?>

<h1>My Profile</h1>

<?php if ($employee): ?>
<div class='profile-card'>
    <div class='profile-header'>
        <div class='profile-avatar'>
            <?php 
            $initials = strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'], 0, 1));
            echo $initials;
            ?>
        </div>
        <div class='profile-name'>
            <h2><?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?php echo htmlspecialchars($employee['position'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </div>

    <div class='profile-details'>
        <div class='detail-section'>
            <h3>Personal Information</h3>
            <div class='detail-grid'>
                <div class='detail-item'>
                    <label>Email</label>
                    <p><?php echo htmlspecialchars($employee['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class='detail-item'>
                    <label>Phone</label>
                    <p><?php echo htmlspecialchars($employee['phone'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class='detail-item'>
                    <label>Address</label>
                    <p><?php
                        $addressValue = $employee['address'] ?? '';
                        if ($addressValue !== '') {
                            echo nl2br(htmlspecialchars($addressValue, ENT_QUOTES, 'UTF-8'));
                        } else {
                            echo 'Not specified';
                        }
                    ?></p>
                </div>
            </div>
        </div>

        <div class='detail-section'>
            <h3>Job Information</h3>
            <div class='detail-grid'>
                <div class='detail-item'>
                    <label>Position</label>
                    <p><?php echo htmlspecialchars($employee['position'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class='detail-item'>
                    <label>Department</label>
                    <p><?php echo htmlspecialchars($employee['department_name'] ?? 'Not assigned', ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class='detail-item'>
                    <label>Salary Grade</label>
                    <p><?php echo htmlspecialchars($employee['salary_grade_name'] ?? 'Not assigned', ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class='detail-item'>
                    <label>Salary</label>
                    <p><?php 
                        if ($employee['salary']) {
                            echo '$' . number_format($employee['salary'], 2);
                        } else {
                            echo 'Not specified';
                        }
                    ?></p>
                </div>
            </div>
        </div>

        <div class='detail-section'>
            <h3>Status</h3>
            <div class='status-badge <?php echo $employee['status']; ?>'>
                <?php echo ucfirst(htmlspecialchars($employee['status'], ENT_QUOTES, 'UTF-8')); ?>
            </div>
        </div>
    </div>
</div>

<style>
.profile-card {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
    max-width: 800px;
    margin: 0 auto;
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e5e7eb;
}

.profile-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 600;
}

.profile-name h2 {
    margin: 0;
    color: #1f2937;
    font-size: 1.5rem;
}

.profile-name p {
    margin: 0.25rem 0 0 0;
    color: #6b7280;
}

.detail-section {
    margin-bottom: 2rem;
}

.detail-section h3 {
    margin: 0 0 1rem 0;
    color: #374151;
    font-size: 1.1rem;
    font-weight: 600;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.detail-item {
    padding: 1rem;
    background: #f9fafb;
    border-radius: 8px;
}

.detail-item label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.25rem;
    font-size: 0.9rem;
}

.detail-item p {
    margin: 0;
    color: #1f2937;
    font-size: 1rem;
}

.project-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.project-tag {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background: #dbeafe;
    color: #1e40af;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
}

.status-badge {
    display: inline-block;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}

.status-badge.active {
    background: #dcfce7;
    color: #166534;
}

.status-badge.inactive {
    background: #fee2e2;
    color: #991b1b;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .detail-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php else: ?>
<div class='alert alert-error'>
    Your account is not linked to an employee record. Please contact your administrator.
</div>
<?php endif; ?>

<?php
include __DIR__ . '/includes/footer.php';
