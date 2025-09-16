<?php
// index.php
session_start();

// Helper to safely escape output
function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }

// Initialize students array in session
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

// Optional: Clear all (handy for testing)
if (isset($_GET['reset']) && $_GET['reset'] === '1') {
    $_SESSION['students'] = [];
    header("Location: index.php");
    exit;
}

$errors = [];
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect & trim inputs
    $student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
    $full_name  = isset($_POST['full_name'])  ? trim($_POST['full_name'])  : '';
    $email      = isset($_POST['email'])      ? trim($_POST['email'])      : '';
    $course     = isset($_POST['course'])     ? trim($_POST['course'])     : '';
    $year_level = isset($_POST['year_level']) ? trim($_POST['year_level']) : '';

    // Validation
    if ($student_id === '' || $full_name === '' || $email === '' || $course === '' || $year_level === '') {
        $errors[] = "All fields are required.";
    }
    if ($student_id !== '' && !ctype_digit($student_id)) {
        $errors[] = "Student ID must be numeric.";
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email must be a valid format.";
    }
    if ($year_level !== '' && (!ctype_digit($year_level) || (int)$year_level < 1 || (int)$year_level > 4)) {
        $errors[] = "Year level must be between 1 and 4.";
    }

    // Prevent duplicate Student ID (optional but useful)
    if (empty($errors) && $student_id !== '') {
        foreach ($_SESSION['students'] as $s) {
            if ((string)$s['student_id'] === (string)$student_id) {
                $errors[] = "A student with ID {$student_id} is already registered.";
                break;
            }
        }
    }

    // Store if valid
    if (empty($errors)) {
        $_SESSION['students'][] = [
            'student_id' => $student_id,
            'full_name'  => $full_name,
            'email'      => $email,
            'course'     => $course,
            'year_level' => (int)$year_level,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $success = "Student registered successfully.";
        // Clear sticky POST values after success
        $_POST = [];
    }
}

// Handle search
$searchQuery   = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchResults = [];
if ($searchQuery !== '') {
    foreach ($_SESSION['students'] as $s) {
        if (
            stripos((string)$s['student_id'], $searchQuery) !== false ||
            stripos($s['full_name'], $searchQuery) !== false
        ) {
            $searchResults[] = $s;
        }
    }
}

// Decide which list to show
$studentsToShow = ($searchQuery !== '') ? $searchResults : $_SESSION['students'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Student Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 10px; }
        label { display: inline-block; width: 120px; }
        input, select { width: 220px; padding: 6px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .error { color: #b00020; margin-bottom: 10px; }
        .success { color: #1b5e20; margin-bottom: 10px; }
        .actions { margin-top: 10px; }
        .muted { color: #666; }
    </style>
</head>
<body>
    <h1>Student Management System</h1>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <strong>There <?=(count($errors)===1?'is':'are')?> <?=count($errors)?> error<?=(count($errors)===1?'':'s')?>:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?=e($err)?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success"><?=e($success)?></div>
    <?php endif; ?>

    <!-- Registration Form -->
    <h2>Register New Student</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="student_id">Student ID:</label>
            <input id="student_id" name="student_id" type="text" value="<?=e($_POST['student_id'] ?? '')?>" required />
        </div>
        <div class="form-group">
            <label for="full_name">Full Name:</label>
            <input id="full_name" name="full_name" type="text" value="<?=e($_POST['full_name'] ?? '')?>" required />
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input id="email" name="email" type="email" value="<?=e($_POST['email'] ?? '')?>" required />
        </div>
        <div class="form-group">
            <label for="course">Course:</label>
            <input id="course" name="course" type="text" value="<?=e($_POST['course'] ?? '')?>" required />
        </div>
        <div class="form-group">
            <label for="year_level">Year Level:</label>
            <select id="year_level" name="year_level" required>
                <option value="">-- Select --</option>
                <?php for ($i=1; $i<=4; $i++): ?>
                    <option value="<?=$i?>" <?= (isset($_POST['year_level']) && (int)$_POST['year_level'] === $i) ? 'selected' : '' ?>>
                        <?=$i?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <button type="submit">Register Student</button>
        <div class="actions">
            <a href="?reset=1" onclick="return confirm('Clear all registered students?')">Clear All Students</a>
        </div>
    </form>

    <!-- Search Form -->
    <h2>Search Students</h2>
    <form method="GET" action="">
        <div class="form-group">
            <label for="search">Name or ID:</label>
            <input id="search" name="search" type="text" value="<?=e($searchQuery)?>" placeholder="e.g., 20250123 or Juan Dela Cruz" />
        </div>
        <button type="submit">Search</button>
        <?php if ($searchQuery !== ''): ?>
            <a class="actions" href="index.php" style="margin-left:10px;">Clear Search</a>
        <?php endif; ?>
    </form>

    <!-- Students Table -->
    <h2>Registered Students</h2>
    <?php if (empty($studentsToShow)): ?>
        <p class="muted">
            <?= $searchQuery !== '' ? 'No students matched your search.' : 'No students registered yet.' ?>
        </p>
    <?php else: ?>
        <p class="muted">
            Showing <?=count($studentsToShow)?> of <?=count($_SESSION['students'])?> total student(s)<?= $searchQuery !== '' ? " for search: “".e($searchQuery)."”" : "" ?>.
        </p>
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Year Level</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($studentsToShow as $s): ?>
                    <tr>
                        <td><?=e($s['student_id'])?></td>
                        <td><?=e($s['full_name'])?></td>
                        <td><?=e($s['email'])?></td>
                        <td><?=e($s['course'])?></td>
                        <td><?=e($s['year_level'])?></td>
                        <td><?=e($s['created_at'])?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
