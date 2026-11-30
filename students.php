<?php
require "config.php";
header("Content-Type: application/json; charset=UTF-8");

$method    = $_SERVER["REQUEST_METHOD"];
$id        = isset($_GET["id"]) ? (int) $_GET["id"] : null;
$programme = $_GET["programme"] ?? null;
$input     = json_decode(file_get_contents("php://input"), true);

function findStudent($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

switch ($method) {
    case "GET":
        if ($id) {
            $row = findStudent($pdo, $id);
            if (!$row) {
                http_response_code(404);
                echo json_encode(["error" => "Student not found"]);
                break;
            }
            echo json_encode($row);
            break;
        }
        if ($programme) {
            $stmt = $pdo->prepare("SELECT * FROM students WHERE programme = ?");
            $stmt->execute([$programme]);
            echo json_encode($stmt->fetchAll());
            break;
        }
        $rows = $pdo->query("SELECT * FROM students")->fetchAll();
        echo json_encode($rows);
        break;

    case "POST":
        if (empty($input["name"]) || empty($input["programme"])) {
            http_response_code(400);
            echo json_encode(["error" => "name and programme are required"]);
            break;
        }
        $stmt = $pdo->prepare(
            "INSERT INTO students (name, programme, email, phone) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $input["name"],
            $input["programme"],
            $input["email"] ?? null,
            $input["phone"] ?? null
        ]);
        http_response_code(201);
        echo json_encode([
            "id" => (int) $pdo->lastInsertId(),
            "message" => "Student created"
        ]);
        break;

    case "PUT":
        if (!findStudent($pdo, $id)) {
            http_response_code(404);
            echo json_encode(["error" => "Student not found"]);
            break;
        }
        if (empty($input["name"]) || empty($input["programme"])) {
            http_response_code(400);
            echo json_encode(["error" => "name and programme are required"]);
            break;
        }
        $stmt = $pdo->prepare(
            "UPDATE students SET name = ?, programme = ?, email = ?, phone = ? WHERE id = ?"
        );
        $stmt->execute([
            $input["name"],
            $input["programme"],
            $input["email"] ?? null,
            $input["phone"] ?? null,
            $id
        ]);
        echo json_encode(["message" => "Student updated"]);
        break;

    case "DELETE":
        if (!findStudent($pdo, $id)) {
            http_response_code(404);
            echo json_encode(["error" => "Student not found"]);
            break;
        }
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
        http_response_code(204);
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
}