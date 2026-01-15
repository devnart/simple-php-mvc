<?php
?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>
    <p>
        <a href="/">Back home</a> |
        <a href="/students/add">Add student</a>
    </p>

    <?php if (empty($students)) : ?>
        <p>No students yet.</p>
    <?php else : ?>
        <ul>
            <?php foreach ($students as $student) : ?>
                <li>
                    <a href="/student?id=<?php echo urlencode($student['id']); ?>">
                        <?php echo htmlspecialchars($student['name']); ?>
                    </a>
                    (<?php echo htmlspecialchars($student['email']); ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
