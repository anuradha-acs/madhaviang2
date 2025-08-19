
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
            getEmployee($pdo, $request);
        } else {
            getEmployees($pdo);
        }
        break;
    
    case 'POST':
        createEmployee($pdo);
        break;
    
    case 'PUT':
        updateEmployee($pdo, $request);
        break;
    
    case 'DELETE':
        deleteEmployee($pdo, $request);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getEmployees($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT e.EMPLOYEEID, e.FNAME, e.LNAME, e.MNAME, e.ADDRESS, 
                   e.EmpNo, e.CONTACTNO, e.DATEHIRED, e.POSITION,
                   d.DEPARTMENT, c.COMPANY
            FROM tblemployee e
            LEFT JOIN tbldepartment d ON e.DEPARTMENTID = d.DEPARTMENTID
            LEFT JOIN tblcompany c ON d.COMPID = c.COMPID
            ORDER BY e.LNAME, e.FNAME
        ");
        $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($employees);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch employees: ' . $e->getMessage()]);
    }
}

function getEmployee($pdo, $id) {
    try {
        $stmt = $pdo->prepare("
            SELECT e.EMPLOYEEID, e.FNAME, e.LNAME, e.MNAME, e.ADDRESS, 
                   e.EmpNo, e.CONTACTNO, e.DATEHIRED, e.POSITION, e.DEPARTMENTID,
                   d.DEPARTMENT, c.COMPANY, c.COMPID
            FROM tblemployee e
            LEFT JOIN tbldepartment d ON e.DEPARTMENTID = d.DEPARTMENTID
            LEFT JOIN tblcompany c ON d.COMPID = c.COMPID
            WHERE e.EMPLOYEEID = ?
        ");
        $stmt->execute([$id]);
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($employee) {
            echo json_encode($employee);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Employee not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch employee: ' . $e->getMessage()]);
    }
}

function createEmployee($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['FNAME', 'LNAME', 'DEPARTMENTID', 'POSITION'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty(trim($input[$field]))) {
                http_response_code(400);
                echo json_encode(['error' => ucfirst(strtolower($field)) . ' is required']);
                return;
            }
        }
        
        // Generate employee number
        $stmt = $pdo->query("SELECT MAX(CAST(SUBSTRING(EmpNo, 4) AS UNSIGNED)) as max_num FROM tblemployee WHERE EmpNo LIKE 'EMP%'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $nextNum = ($result['max_num'] ?? 0) + 1;
        $empNo = 'EMP' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
        
        $stmt = $pdo->prepare("
            INSERT INTO tblemployee (FNAME, LNAME, MNAME, ADDRESS, EmpNo, CONTACTNO, DATEHIRED, POSITION, DEPARTMENTID) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            trim($input['FNAME']),
            trim($input['LNAME']),
            trim($input['MNAME'] ?? ''),
            trim($input['ADDRESS'] ?? ''),
            $empNo,
            trim($input['CONTACTNO'] ?? ''),
            $input['DATEHIRED'] ?? date('Y-m-d'),
            trim($input['POSITION']),
            $input['DEPARTMENTID']
        ]);
        
        $newId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'id' => $newId, 'empNo' => $empNo, 'message' => 'Employee created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create employee: ' . $e->getMessage()]);
    }
}

function updateEmployee($pdo, $id) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['FNAME', 'LNAME', 'DEPARTMENTID', 'POSITION'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty(trim($input[$field]))) {
                http_response_code(400);
                echo json_encode(['error' => ucfirst(strtolower($field)) . ' is required']);
                return;
            }
        }
        
        $stmt = $pdo->prepare("
            UPDATE tblemployee 
            SET FNAME = ?, LNAME = ?, MNAME = ?, ADDRESS = ?, CONTACTNO = ?, DATEHIRED = ?, POSITION = ?, DEPARTMENTID = ?
            WHERE EMPLOYEEID = ?
        ");
        
        $result = $stmt->execute([
            trim($input['FNAME']),
            trim($input['LNAME']),
            trim($input['MNAME'] ?? ''),
            trim($input['ADDRESS'] ?? ''),
            trim($input['CONTACTNO'] ?? ''),
            $input['DATEHIRED'] ?? date('Y-m-d'),
            trim($input['POSITION']),
            $input['DEPARTMENTID'],
            $id
        ]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Employee updated successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Employee not found or no changes made']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update employee: ' . $e->getMessage()]);
    }
}

function deleteEmployee($pdo, $id) {
    try {
        // Check if employee has leave applications
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tblleave WHERE EMPLOYEEID = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Cannot delete employee. They have associated leave applications.']);
            return;
        }
        
        $stmt = $pdo->prepare("DELETE FROM tblemployee WHERE EMPLOYEEID = ?");
        $result = $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Employee deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Employee not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete employee: ' . $e->getMessage()]);
    }
}
?>
