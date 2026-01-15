<?php

require_once __DIR__ . '/../core/Database.php';

class Student
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
        $this->ensureTable();
    }

    private function ensureTable()
    {
        $this->pdo->exec(
            'CREATE TABLE IF NOT EXISTS students (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(150) NOT NULL,
                email VARCHAR(150) NOT NULL
            )'
        );

        $count = $this->pdo->query('SELECT COUNT(*) AS count FROM students')->fetch();
        if ((int) $count['count'] === 0) {
            $stmt = $this->pdo->prepare('INSERT INTO students (name, email) VALUES (?, ?)');
            $stmt->execute(['Amina Saleh', 'amina@example.com']);
            $stmt->execute(['Omar Nasser', 'omar@example.com']);
        }
    }

    public function all()
    {
        return $this->pdo->query('SELECT * FROM students ORDER BY id')->fetchAll();
    }

    public function create($name, $email)
    {
        $stmt = $this->pdo->prepare('INSERT INTO students (name, email) VALUES (?, ?)');
        $stmt->execute([$name, $email]);
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM students WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
