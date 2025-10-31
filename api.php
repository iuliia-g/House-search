<?php
// api.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *"); // during dev OK; restrict in production
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// handle preflight
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once 'db_config.php'; // includes $conn

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"), true);

// respond and exit
function respond($data, $status=200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

try {
    if ($method === 'GET') {
        // Build query with optional filters
        $sql = "SELECT * FROM talot WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($_GET['katu'])) {
            $sql .= " AND katu LIKE ?";
            $params[] = "%" . $_GET['katu'] . "%";
            $types .= "s";
        }
        if (isset($_GET['makuuhuoneet']) && $_GET['makuuhuoneet'] !== '') {
            $sql .= " AND makuuhuoneet = ?";
            $params[] = intval($_GET['makuuhuoneet']);
            $types .= "i";
        }
        if (isset($_GET['kylpyhuoneet']) && $_GET['kylpyhuoneet'] !== '') {
            $sql .= " AND kylpyhuoneet = ?";
            $params[] = intval($_GET['kylpyhuoneet']);
            $types .= "i";
        }

        $stmt = $conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res->fetch_all(MYSQLI_ASSOC);
        respond($rows);
    }

    if ($method === 'POST') {
        // add new house
        $katu = trim($input['katu'] ?? '');
        $mak = intval($input['makuuhuoneet'] ?? 0);
        $kyl = intval($input['kylpyhuoneet'] ?? 0);

        // basic validation
        if ($katu === '' || $mak <= 0 || $kyl <= 0) {
            respond(["error" => "Invalid input"], 400);
        }

        $stmt = $conn->prepare("INSERT INTO talot (katu, makuuhuoneet, kylpyhuoneet) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $katu, $mak, $kyl);
        $ok = $stmt->execute();
        if ($ok) {
            respond(["success" => true, "id" => $stmt->insert_id], 201);
        } else {
            respond(["error" => "Insert failed"], 500);
        }
    }

    if ($method === 'PUT') {
        // update existing house
        $id = intval($input['id'] ?? 0);
        $katu = trim($input['katu'] ?? '');
        $mak = intval($input['makuuhuoneet'] ?? 0);
        $kyl = intval($input['kylpyhuoneet'] ?? 0);

        if ($id <= 0 || $katu === '' || $mak <= 0 || $kyl <= 0) {
            respond(["error" => "Invalid input"], 400);
        }

        $stmt = $conn->prepare("UPDATE talot SET katu = ?, makuuhuoneet = ?, kylpyhuoneet = ? WHERE id = ?");
        $stmt->bind_param("siii", $katu, $mak, $kyl, $id);
        $ok = $stmt->execute();
        respond(["success" => $ok, "affected" => $stmt->affected_rows]);
    }

    if ($method === 'DELETE') {
        // delete by query param id (
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            respond(["error" => "Invalid id"], 400);
        }
        $stmt = $conn->prepare("DELETE FROM talot WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        respond(["success" => $ok, "affected" => $stmt->affected_rows]);
    }

    respond(["error" => "Unsupported method"], 405);
} catch (Exception $e) {
    error_log("API error: " . $e->getMessage());
    respond(["error" => "Server error"], 500);
}
?>
