<?php include 'db.php'; 
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if(!$student){
    die("Student not found.");
}

if(isset($_POST['update'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $stmt2 = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt2->bind_param("sssi", $name, $email, $course, $id);
    if ($stmt2->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Update failed: " . $conn->error;
    }
    $stmt2->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container small">
        <h2>Edit Student</h2>
        <?php if (isset($error)) { echo "<p class='error'>{$error}</p>"; } ?>
        <form method="POST">
            <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
            <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
            <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>
            <div class="row">
                <button type="submit" name="update" class="btn">Update</button>
                <a href="index.php" class="btn ghost">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
