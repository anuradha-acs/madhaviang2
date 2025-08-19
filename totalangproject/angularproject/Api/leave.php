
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
$action = isset($_GET['action']) ? $_GET['action'] : null;

switch ($method) {
    case 'GET':
        if ($request) {
            getLeave($pdo, $request);
        } else {
            getLeaves($pdo);
        }
        break;
    
    case 'POST':
        if ($action === 'approve' && $request) {
            approveLeave($pdo, $request);
        } elseif ($action === 'reject' && $request) {
            rejectLeave($pdo, $request);
        } else {
            createLeave($pdo);
        }
        break;
    
    case 'PUT':
        updateLeave($pdo, $request);
        break;
    
    case 'DELETE':
        deleteLeave($pdo, $request);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getLeaves($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT l.LEAVEID, l.EMPLOYEEID, l.STARTDATE, l.ENDDATE, l.NUMOFDAYS, 
                   l.REASON, l.LEAVESTATUS, l.DATEAPPLIED,
                   e.FNAME, e.LNAME, e.EmpNo,
                   lt.LEAVETYPE
            FROM tblleave l
            LEFT JOIN tblemployee e ON l.EMPLOYEEID = e.EMPLOYEEID
            LEFT JOIN tblleavetype lt ON l.LEAVETYPEID = lt.LEAVTID
            ORDER BY l.DATEAPPLIED DESC
        ");
        $leaves = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($leaves);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch leaves: ' . $e->getMessage()]);
    }
}

function getLeave($pdo, $id) {
    try {
        $stmt = $pdo->prepare("
            SELECT l.LEAVEID, l.EMPLOYEEID, l.LEAVETYPEID, l.STARTDATE, l.ENDDATE, 
                   l.NUMOFDAYS, l.REASON, l.LEAVESTATUS, l.DATEAPPLIED,
                   e.FNAME, e.LNAME, e.EmpNo,
                   lt.LEAVETYPE
            FROM tblleave l
            LEFT JOIN tblemployee e ON l.EMPLOYEEID = e.EMPLOYEEID
            LEFT JOIN tblleavetype lt ON l.LEAVETYPEID = lt.LEAVTID
            WHERE l.LEAVEID = ?
        ");
        $stmt->execute([$id]);
        $leave = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($leave) {
            echo json_encode($leave);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Leave application not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch leave: ' . $e->getMessage()]);
    }
}

function createLeave($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required = ['EMPLOYEEID', 'LEAVETYPEID', 'STARTDATE', 'ENDDATE', 'REASON'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty($input[$field])) {
                http_response_code(400);
                echo json_encode(['error' => ucfirst(strtolower($field)) . ' is required']);
                return;
            }
        }
        
        // Calculate number of days
        $startDate = new DateTime($input['STARTDATE']);
        $endDate = new DateTime($input['ENDDATE']);
        $numOfDays = $startDate->diff($endDate)->days + 1;
        
        $stmt = $pdo->prepare("
            INSERT INTO tblleave (EMPLOYEEID, LEAVETYPEID, STARTDATE, ENDDATE, NUMOFDAYS, REASON, LEAVESTATUS, DATEAPPLIED) 
            VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())
        ");
        
        $stmt->execute([
            $input['EMPLOYEEID'],
            $input['LEAVETYPEID'],
            $input['STARTDATE'],
            $input['ENDDATE'],
            $numOfDays,
            trim($input['REASON'])
        ]);
        
        $newId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'id' => $newId, 'message' => 'Leave application submitted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create leave application: ' . $e->getMessage()]);
    }
}

function updateLeave($pdo, $id) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required = ['EMPLOYEEID', 'LEAVETYPEID', 'STARTDATE', 'ENDDATE', 'REASON'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty($input[$field])) {
                http_response_code(400);
                echo json_encode(['error' => ucfirst(strtolower($field)) . ' is required']);
                return;
            }
        }
        
        // Calculate number of days
        $startDate = new DateTime($input['STARTDATE']);
        $endDate = new DateTime($input['ENDDATE']);
        $numOfDays = $startDate->diff($endDate)->days + 1;
        
        $stmt = $pdo->prepare("
            UPDATE tblleave 
            SET EMPLOYEEID = ?, LEAVETYPEID = ?, STARTDATE = ?, ENDDATE = ?, NUMOFDAYS = ?, REASON = ?
            WHERE LEAVEID = ?
        ");
        
        $result = $stmt->execute([
            $input['EMPLOYEEID'],
            $input['LEAVETYPEID'],
            $input['STARTDATE'],
            $input['ENDDATE'],
            $numOfDays,
            trim($input['REASON']),
            $id
        ]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Leave application updated successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Leave application not found or no changes made']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update leave application: ' . $e->getMessage()]);
    }
}

function approveLeave($pdo, $id) {
    try {
        $stmt = $pdo->prepare("UPDATE tblleave SET LEAVESTATUS = 'Approved' WHERE LEAVEID = ?");
        $result = $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Leave application approved successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Leave application not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to approve leave: ' . $e->getMessage()]);
    }
}

function rejectLeave($pdo, $id) {
    try {
        $stmt = $pdo->prepare("UPDATE tblleave SET LEAVESTATUS = 'Rejected' WHERE LEAVEID = ?");
        $result = $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Leave application rejected successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Leave application not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to reject leave: ' . $e->getMessage()]);
    }
}

function deleteLeave($pdo, $id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM tblleave WHERE LEAVEID = ?");
        $result = $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Leave application deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Leave application not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete leave application: ' . $e->getMessage()]);
    }
}
?>
