<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "OPTIONS") {
    http_response_code(200);
    exit;
}

// GET - Fetch all tasks
if ($method === "GET") {

    $result = $conn->query(
        "SELECT * FROM tasks ORDER BY created_at DESC"
    );

    $tasks = [];

    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }

    echo json_encode($tasks);
    exit;
}

// POST - Create task
if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    $title = trim($data["title"] ?? "");
    $description = trim($data["description"] ?? "");
    $category = $data["category"] ?? "Personal";
    $priority = $data["priority"] ?? "Medium";
    $due_date = $data["due_date"] ?? null;

    if ($title === "") {
        http_response_code(400);
        echo json_encode(["error" => "Task title is required"]);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO tasks (title, description, category, priority, due_date)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $title,
        $description,
        $category,
        $priority,
        $due_date
    );

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            "message" => "Task created successfully",
            "id" => $conn->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Unable to create task"]);
    }

    $stmt->close();
    exit;
}

// PUT - Update task
if ($method === "PUT") {

    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$id || !is_array($data)) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid task ID or data"]);
        exit;
    }

    if (isset($data["status"])) {

        $status = $data["status"];

        if (!in_array($status, ["Pending", "Completed"], true)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid status"]);
            exit;
        }

        $stmt = $conn->prepare(
            "UPDATE tasks SET status = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $status, $id);

    } else {

        $title = trim($data["title"] ?? "");
        $description = trim($data["description"] ?? "");
        $category = $data["category"] ?? "Personal";
        $priority = $data["priority"] ?? "Medium";
        $due_date = $data["due_date"] ?? null;

        if ($title === "") {
            http_response_code(400);
            echo json_encode(["error" => "Task title is required"]);
            exit;
        }

        if (!in_array($priority, ["Low", "Medium", "High"], true)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid priority"]);
            exit;
        }

        $stmt = $conn->prepare(
            "UPDATE tasks
             SET title = ?, description = ?, category = ?,
                 priority = ?, due_date = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssssi",
            $title,
            $description,
            $category,
            $priority,
            $due_date,
            $id
        );
    }

    if ($stmt->execute()) {
        if ($stmt->affected_rows >= 0) {
            echo json_encode(["message" => "Task updated successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Unable to update task"]);
        }
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Unable to update task"]);
    }

    $stmt->close();
    exit;
}

// DELETE - Remove task
if ($method === "DELETE") {

    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "Valid task ID is required"]);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(["message" => "Task deleted successfully"]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Task not found"]);
        }
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Unable to delete task"]);
    }

    $stmt->close();
    exit;
}

// Unsupported method
http_response_code(405);
echo json_encode(["error" => "Method not allowed"]);

?>