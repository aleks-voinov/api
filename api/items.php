<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header("Content-Type: application/json");

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "api");

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Get HTTP method and input
$method = $_SERVER["REQUEST_METHOD"];
$id = $_GET["id"] ?? null;
$limit = $_GET["limit"] ?? null;

switch ($method) {

    // GET
    case "GET":
        if ($id) {
            // Get by ID
            $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows === 0) {
                http_response_code(404);
                echo json_encode(["error" => "Item not found"]);
            } else {
                echo json_encode($res->fetch_assoc());
            }
        } else {
            // Get all or with limit
            if ($limit && is_numeric($limit)) {
                $stmt = $conn->prepare("SELECT * FROM products LIMIT ?");
                $stmt->bind_param("i", $limit);
                $stmt->execute();
                $res = $stmt->get_result();
                echo json_encode($res->fetch_all(MYSQLI_ASSOC));
            } else {
                $res = $conn->query("SELECT * FROM products");
                echo json_encode($res->fetch_all(MYSQLI_ASSOC));
            }
        }
        break;

    // POST
    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["title"], $data["price"], $data["description"])) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid body"]);
            exit;
        }

        $stmt = $conn->prepare(
            "INSERT INTO products (title, price, description, category, image_url)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "sdsss",
            $data["title"],
            $data["price"],
            $data["description"],
            $data["category"],
            $data["image_url"] 
        );

        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(["id" => $stmt->insert_id]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "DB error"]);
        }
        break;

    // PUT
    case "PUT":
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID required"]);
            exit;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $stmt = $conn->prepare(
            "UPDATE products SET title=?, price=?, description=?, category=?, image_url=? WHERE id=?"
        );
        $stmt->bind_param(
            "sdsssi",
            $data["title"],
            $data["price"],
            $data["description"],
            $data["category"] ,
            $data["image_url"],
            $id
        );
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            http_response_code(404);
            echo json_encode(["error" => "Item not found"]);
        } else {
            echo json_encode(["message" => "Item updated"]);
        }
        break;

    // DELETE
    case "DELETE":
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID required"]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            http_response_code(404);
            echo json_encode(["error" => "Item not found"]);
        } else {
            echo json_encode(["message" => "Item deleted"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
}
?>
