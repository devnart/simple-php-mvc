<?php
?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
</head>
<body>
    <h1>Add Student</h1>
    <p>
        <a href="/students">Back to list</a> |
        <a href="/">Back home</a>
    </p>

    <form method="post" action="/students">
        <p>
            <label>
                Name:
                <input type="text" name="name" required>
            </label>
        </p>
        <p>
            <label>
                Email:
                <input type="email" name="email" required>
            </label>
        </p>
        <p>
            <button type="submit">Add</button>
        </p>
    </form>
</body>
</html>
