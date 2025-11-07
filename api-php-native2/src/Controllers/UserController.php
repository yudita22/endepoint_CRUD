<?php
namespace Src\Controllers;

use Config\Database;
use PDO;

class UserController
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // ✅ GET /users
    public function index()
    {
        $stmt = $this->conn->query("SELECT * FROM users");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    // ✅ GET /users/{id}
    public function show($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'data' => $data ?: null
        ]);
    }

    // ✅ POST /users
    public function store()
    {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['name'], $input['email'], $input['password'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ]);
            return;
        }

        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([
            $input['name'],
            $input['email'],
            $input['password']
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'User berhasil dibuat',
            'data' => $input
        ]);
    }

    // ✅ PUT /users/{id}
    public function update($id)
    {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['name'], $input['email'], $input['password'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Data tidak lengkap untuk update'
            ]);
            return;
        }

        $stmt = $this->conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
        $stmt->execute([
            $input['name'],
            $input['email'],
            $input['password'],
            $id
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'User berhasil diperbarui',
            'data' => array_merge(['id' => $id], $input)
        ]);
    }

    // ✅ DELETE /users/{id}
    public function destroy($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode([
            'success' => true,
            'message' => "User dengan ID $id berhasil dihapus"
        ]);
    }
}