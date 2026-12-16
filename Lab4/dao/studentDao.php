<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . '/../config/models/student.php';

class StudentDAO
{
    private mysqli $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

  
    private function mapRow(array $row): Student
    {
        $student = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $student->id = $row["id"];
        $student->createdAt = $row["created_at"];
        return $student;
    }


    public function getAll()
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $this->mapRow($row);
        }
        return $students;
    }


    public function getById(int $id)
    {
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? $this->mapRow($row) : null;
    }

  
    public function codeExists(string $code, int $excludeId = 0): bool
    {
        $sql = "SELECT id FROM students WHERE studentcode = ? AND id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $code, $excludeId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function insert(Student $student)
    {
        $sql = "INSERT INTO students(studentcode, fullname, phone, gender) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $student->studentCode, $student->fullName, $student->phone, $student->gender);
        return $stmt->execute();
    }

  
    public function update(Student $student)
    {
        $sql = "UPDATE students SET studentcode = ?, fullname = ?, phone = ?, gender = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $student->studentCode, $student->fullName, $student->phone, $student->gender, $student->id);
        return $stmt->execute();
    }

    public function delete(int $id)
    {
        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}