
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration
$host = 'localhost';
$dbname = 'your_database_name';
$username = 'your_username';
$password = 'your_password';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_GET['id']) ? $_GET['id'] : null;

switch ($method) {
    case 'GET':
        if ($request) {
            getLeaveType($pdo, $request);
        } else {
            getLeaveTypes($pdo);
        }
        break;
    
    case 'POST':
        createLeaveType($pdo);
        break;
    
    case 'PUT':
        updateLeaveType($pdo, $request);
        break;
    
    case 'DELETE':
        deleteLeaveType($pdo, $request);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getLeaveTypes($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM tblleavetype ORDER BY LEAVETYPE");
        $leaveTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($leaveTypes);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch leave types: ' . $e->getMessage()]);
    }
}

function getLeaveType($pdo, $id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM tblleavetype WHERE LEAVTID = ?");
        $stmt->execute([$id]);
        $leaveType = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($leaveType) {
            echo json_encode($leaveType);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Leave type not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch leave type: ' . $e->getMessage()]);
    }
}

function createLeaveType($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['LEAVETYPE']) || empty(trim($input['LEAVETYPE']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Leave type name is required']);
            return;
        }
        
        $stmt = $pdo->prepare("INSERT INTO tblleavetype (LEAVETYPE, LEAVEDETAILS) VALUES (?, ?)");
        $stmt->execute([
            trim($input['LEAVETYPE']),
            trim($input['LEAVEDETAILS'] ?? '')
        ]);
        
        $newId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'id' => $newId, 'message' => 'Leave type created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create leave type: ' . $e->getMessage()]);
    }
}

function updateLeaveType($pdo, $id) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['LEAVETYPE']) || empty(trim($input['LEAVETYPE']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Leave type name is required']);
            return;
        }
        
        $stmt = $pdo->prepare("UPDATE tblleavetype SET LEAVETYPE = ?, LEAVEDETAILS = ? WHERE LEAVTID = ?");
        $result = $stmt->execute([
            trim($input['LEAVETYPE']),
            trim($input['LEAVEDETAILS'] ?? ''),
            $id
        ]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Leave type updated successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Leave type not found or no changes made']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update leave type: ' . $e->getMessage()]);
    }
}

function deleteLeaveType($pdo, $id) {
    try {
        // Check if leave type is used in leave applications
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tblleave WHERE LEAVETYPEID = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Cannot delete leave type. It has associated leave applications.']);
            return;
        }
        
        $stmt = $pdo->prepare("DELETE FROM tblleavetype WHERE LEAVTID = ?");
        $result = $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Leave type deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Leave type not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete leave type: ' . $e->getMessage()]);
    }
}
?>
