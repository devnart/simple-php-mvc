<?php
?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student</title>
</head>
<body>
    <h1>Student</h1>
    <p>
        <a href="/students">Back to list</a> |
        <a href="/">Back home</a>
    </p>

    <?php if (empty($student)) : ?>
        <p>Student not found.</p>
    <?php else : ?>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
    <?php endif; ?>
</body>
</html>
