<?php
include 'db.php';
$message = '';
$error = false;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('Invalid student ID.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $gender = $_POST['gender'] ?? '';

    if ($name === '' || $email === '' || $course === '' || $gender === '') {
        $message = 'Please fill in all fields.';
        $error = true;
    } else {
        $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, course = ?, gender = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param('ssssi', $name, $email, $course, $gender, $id);
            if ($stmt->execute()) {
                $message = 'Student updated successfully.';
                $error = false;
            } else {
                $message = 'Error updating student: ' . $stmt->error;
                $error = true;
            }
            $stmt->close();
        } else {
            $message = 'Database error: ' . $conn->error;
            $error = true;
        }
    }
}

$stmt = $conn->prepare("SELECT id, name, email, course, gender FROM students WHERE id = ? LIMIT 1");
if ($stmt) {
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
    if (!$student) {
        die('Student not found.');
    }
} else {
    die('Database error: ' . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Student</h1>
        <?php if ($message !== ''): ?>
            <div class="message <?php echo $error ? 'error' : 'success'; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="post" action="?id=<?php echo urlencode($id); ?>">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($student['name']); ?>">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>">
            </div>

            <div class="form-group">
                <label for="course">Course</label>
                <input type="text" id="course" name="course" value="<?php echo htmlspecialchars($student['course']); ?>">
            </div>

            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <option value="">-- Select --</option>
                    <option value="Male" <?php echo ($student['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($student['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo ($student['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit">Update Student</button>
            </div>
        </form>

        <p><a href="index.php">Back to list</a></p>
    </div>
</body>
</html>