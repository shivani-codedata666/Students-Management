<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>Student Management System</h2>
            <a href="add.php" class="btn">+ Add Student</a>
        </header>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM students ORDER BY id DESC");
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()){
                        $id = (int)$row['id'];
                        echo "<tr>
                            <td>{$id}</td>
                            <td>".htmlspecialchars($row['name'])."</td>
                            <td>".htmlspecialchars($row['email'])."</td>
                            <td>".htmlspecialchars($row['course'])."</td>
                            <td class='actions'>
                                <a class='link' href='edit.php?id={$id}'>Edit</a>
                                <a class='link danger' href='delete.php?id={$id}' onclick='return confirm("Are you sure?")'>Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No students found. Click "Add Student" to create one.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <script src="script.js"></script>
</body>
</html>
