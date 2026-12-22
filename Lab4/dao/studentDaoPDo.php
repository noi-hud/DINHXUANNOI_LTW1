<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAOPDO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function mapRow(array $row): Student
    {
        $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $s->id = (int)$row["id"];
        $s->createdAt = $row["created_at"];
        return $s;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM students ORDER BY id DESC");
        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->mapRow($row);
        }
        return $students;
    }

    public function getById(int $id): ?Student
    {
        $stmt = $this->conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    public function search(string $keyword): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM students WHERE fullname LIKE :kw ORDER BY id DESC");
        $stmt->execute([":kw" => "%" . $keyword . "%"]);
        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->mapRow($row);
        }
        return $students;
    }

    public function insert(Student $s): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO students (studentcode, fullname, phone, gender)
                                      VALUES (:code, :name, :phone, :gender)");
        return $stmt->execute([
            ":code" => $s->studentcode, ":name" => $s->fullname,
            ":phone" => $s->phone, ":gender" => $s->gender,
        ]);
    }

    public function update(Student $s): bool
    {
        $stmt = $this->conn->prepare("UPDATE students SET studentcode = :code, fullname = :name,
                                      phone = :phone, gender = :gender WHERE id = :id");
        return $stmt->execute([
            ":code" => $s->studentcode, ":name" => $s->fullname,
            ":phone" => $s->phone, ":gender" => $s->gender, ":id" => $s->id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM students WHERE id = :id");
        return $stmt->execute([":id" => $id]);
    }
}