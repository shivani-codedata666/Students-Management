<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container small">
        <h2>Add Student</h2>
        <form name="studentForm" method="POST" onsubmit="return validateForm();">
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="course" placeholder="Course" required>
            <div class="row">
                <button type="submit" name="submit" class="btn">Save</button>
                <a href="index.php" class="btn ghost">Back</a>
            </div>
        </form>
        <?php
        if(isset($_POST['submit'])){
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $course = trim($_POST['course']);

            // Basic validation
            if ($name !== "" && $email !== "" && $course !== "") {
                // Use prepared statements to avoid SQL injection
                $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $course);
                if ($stmt->execute()) {
                    echo "<p class='success'>✅ Student Added Successfully!</p>";
                } else {
                    echo "<p class='error'>❌ Error: " . $conn->error . "</p>";
                }
                $stmt->close();
            } else {
                echo "<p class='error'>❌ Please fill all fields.</p>";
            }
        }
        ?>
    </div>
    <script src="script.js"></script>
</body>
</html>
