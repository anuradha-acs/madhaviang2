<?php
require_once 'include/initialize.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

// Create PDO connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getUser($pdo, $_GET['id']);
        } else {
            getUsers($pdo);
        }
        break;
    case 'POST':
        createUser($pdo);
        break;
    case 'PUT':
        updateUser($pdo, $_GET['id']);
        break;
    case 'DELETE':
        deleteUser($pdo, $_GET['id']);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getUsers($pdo) {
    try {
        // Check if tblusers table exists, if not use tblemployee for now
        $stmt = $pdo->query("SHOW TABLES LIKE 'tblusers'");
        if ($stmt->rowCount() == 0) {
            // Use tblemployee as fallback
            $stmt = $pdo->query("SELECT EMPLOYEEID as id, FNAME as username, EMAIL as email, 'user' as role, 'active' as status, DATECREATED as created_date FROM tblemployee ORDER BY DATECREATED DESC");
        } else {
            $stmt = $pdo->query("SELECT * FROM tblusers ORDER BY created_date DESC");
        }
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch users: ' . $e->getMessage()]);
    }
}

function getUser($pdo, $id) {
    try {
        // Check if tblusers table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'tblusers'");
        if ($stmt->rowCount() == 0) {
            $stmt = $pdo->prepare("SELECT EMPLOYEEID as id, FNAME as username, EMAIL as email, 'user' as role, 'active' as status, DATECREATED as created_date FROM tblemployee WHERE EMPLOYEEID = ?");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM tblusers WHERE id = ?");
        }
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            echo json_encode($user);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch user: ' . $e->getMessage()]);
    }
}

function createUser($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['username']) || empty(trim($input['username']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Username is required']);
            return;
        }

        if (!isset($input['password']) || empty(trim($input['password']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Password is required']);
            return;
        }

        if (!isset($input['email']) || empty(trim($input['email']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Email is required']);
            return;
        }

        // Create tblusers table if it doesn't exist
        $createTableSQL = "CREATE TABLE IF NOT EXISTS tblusers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            role ENUM('admin', 'user', 'manager') DEFAULT 'user',
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($createTableSQL);

        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM tblusers WHERE username = ? OR email = ?");
        $stmt->execute([trim($input['username']), trim($input['email'])]);
        if ($stmt->fetch()) {
            http_response_code(400);
            echo json_encode(['error' => 'Username or email already exists']);
            return;
        }

        $hashedPassword = password_hash(trim($input['password']), PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO tblusers (username, password, email, role, status, created_date) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            trim($input['username']),
            $hashedPassword,
            trim($input['email']),
            trim($input['role'] ?? 'user'),
            trim($input['status'] ?? 'active')
        ]);

        $newId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'id' => $newId, 'message' => 'User created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create user: ' . $e->getMessage()]);
    }
}

function updateUser($pdo, $id) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['username']) || empty(trim($input['username']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Username is required']);
            return;
        }

        if (!isset($input['email']) || empty(trim($input['email']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Email is required']);
            return;
        }

        // Check if username or email already exists for other users
        $stmt = $pdo->prepare("SELECT id FROM tblusers WHERE (username = ? OR email = ?) AND id != ?");
        $stmt->execute([trim($input['username']), trim($input['email']), $id]);
        if ($stmt->fetch()) {
            http_response_code(400);
            echo json_encode(['error' => 'Username or email already exists']);
            return;
        }

        $updateFields = [
            'username = ?',
            'email = ?',
            'role = ?',
            'status = ?'
        ];
        $params = [
            trim($input['username']),
            trim($input['email']),
            trim($input['role'] ?? 'user'),
            trim($input['status'] ?? 'active')
        ];

        // Only update password if provided
        if (!empty($input['password'])) {
            $updateFields[] = 'password = ?';
            $params[] = password_hash(trim($input['password']), PASSWORD_DEFAULT);
        }

        $params[] = $id;

        $sql = "UPDATE tblusers SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        echo json_encode(['success' => true, 'message' => 'User updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update user: ' . $e->getMessage()]);
    }
}

function deleteUser($pdo, $id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM tblusers WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete user: ' . $e->getMessage()]);
    }
}
?>