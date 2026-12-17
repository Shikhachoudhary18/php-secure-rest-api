<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/Database.php';

class TaskController
{
    private PDO $db;
    private string $apiToken = 'sample_secure_token_2026';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function authenticate(): void
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        if ($authHeader !== 'Bearer ' . $this->apiToken) {
            $this->sendResponse(401, ['status' => 'error', 'message' => 'Unauthorized access']);
        }
    }

    public function handleRequest(): void
    {
        $this->authenticate();
        $method = $_SERVER['REQUEST_METHOD'];
        $action = $_GET['action'] ?? '';

        if ($method === 'GET' && $action === 'list') {
            $stmt = $this->db->query('SELECT id, title, status, created_at FROM tasks ORDER BY id DESC');
            $this->sendResponse(200, ['status' => 'success', 'data' => $stmt->fetchAll()]);
        }

        if ($method === 'POST' && $action === 'create') {
            $input = json_decode(file_get_contents('php://input'), true);
            $title = trim(htmlspecialchars($input['title'] ?? '', ENT_QUOTES, 'UTF-8'));

            if ($title === '') {
                $this->sendResponse(400, ['status' => 'error', 'message' => 'Task title is required']);
            }

            $stmt = $this->db->prepare('INSERT INTO tasks (title, status) VALUES (:title, :status)');
            $stmt->execute([':title' => $title, ':status' => 'pending']);

            $this->sendResponse(201, [
                'status'  => 'success',
                'message' => 'Task created successfully',
                'task_id' => $this->db->lastInsertId()
            ]);
        }

        $this->sendResponse(404, ['status' => 'error', 'message' => 'Endpoint not found']);
    }

    private function sendResponse(int $statusCode, array $payload): void
    {
        http_response_code($statusCode);
        echo json_encode($payload, JSON_PRETTY_PRINT);
        exit;
    }
}

try {
    $database = new Database();
    $controller = new TaskController($database->getConnection());
    $controller->handleRequest();
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Internal server error']);
}
