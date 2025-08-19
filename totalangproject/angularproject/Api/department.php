
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

require_once('../../../Api/include/initialize.php');

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getDepartment($_GET['id']);
        } else {
            getDepartments();
        }
        break;
    case 'POST':
        createDepartment();
        break;
    case 'PUT':
        updateDepartment($_GET['id']);
        break;
    case 'DELETE':
        deleteDepartment($_GET['id']);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getDepartments() {
    global $mydb;
    $mydb->setQuery("SELECT * FROM tbldepts ORDER BY DEPTNAME");
    $departments = $mydb->loadResultList();
    echo json_encode($departments);
}

function getDepartment($id) {
    global $mydb;
    $mydb->setQuery("SELECT * FROM tbldepts WHERE DEPTID = $id");
    $department = $mydb->loadSingleResult();
    echo json_encode($department);
}

function createDepartment() {
    global $mydb;
    $data = json_decode(file_get_contents('php://input'), true);
    
    $deptname = $mydb->escape_value($data['DEPTNAME']);
    $deptshortname = $mydb->escape_value($data['DEPTSHORTNAME']);
    
    $mydb->setQuery("INSERT INTO tbldepts (DEPTNAME, DEPTSHORTNAME) VALUES ('$deptname', '$deptshortname')");
    $result = $mydb->executeQuery();
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Department created successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create department']);
    }
}

function updateDepartment($id) {
    global $mydb;
    $data = json_decode(file_get_contents('php://input'), true);
    
    $deptname = $mydb->escape_value($data['DEPTNAME']);
    $deptshortname = $mydb->escape_value($data['DEPTSHORTNAME']);
    
    $mydb->setQuery("UPDATE tbldepts SET DEPTNAME = '$deptname', DEPTSHORTNAME = '$deptshortname' WHERE DEPTID = $id");
    $result = $mydb->executeQuery();
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Department updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update department']);
    }
}

function deleteDepartment($id) {
    global $mydb;
    $mydb->setQuery("DELETE FROM tbldepts WHERE DEPTID = $id");
    $result = $mydb->executeQuery();
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Department deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete department']);
    }
}
?>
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
            getDepartment($pdo, $request);
        } else {
            getDepartments($pdo);
        }
        break;
    
    case 'POST':
        createDepartment($pdo);
        break;
    
    case 'PUT':
        updateDepartment($pdo, $request);
        break;
    
    case 'DELETE':
        deleteDepartment($pdo, $request);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getDepartments($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT d.DEPARTMENTID, d.DEPARTMENT, d.COMPID, c.COMPANY
            FROM tbldepartment d
            LEFT JOIN tblcompany c ON d.COMPID = c.COMPID
            ORDER BY d.DEPARTMENT
        ");
        $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($departments);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch departments: ' . $e->getMessage()]);
    }
}

function getDepartment($pdo, $id) {
    try {
        $stmt = $pdo->prepare("
            SELECT d.DEPARTMENTID, d.DEPARTMENT, d.COMPID, c.COMPANY
            FROM tbldepartment d
            LEFT JOIN tblcompany c ON d.COMPID = c.COMPID
            WHERE d.DEPARTMENTID = ?
        ");
        $stmt->execute([$id]);
        $department = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($department) {
            echo json_encode($department);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Department not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch department: ' . $e->getMessage()]);
    }
}

function createDepartment($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['DEPARTMENT']) || empty(trim($input['DEPARTMENT']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Department name is required']);
            return;
        }
        
        if (!isset($input['COMPID']) || empty($input['COMPID'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Company is required']);
            return;
        }
        
        $stmt = $pdo->prepare("INSERT INTO tbldepartment (DEPARTMENT, COMPID) VALUES (?, ?)");
        $stmt->execute([trim($input['DEPARTMENT']), $input['COMPID']]);
        
        $newId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'id' => $newId, 'message' => 'Department created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create department: ' . $e->getMessage()]);
    }
}

function updateDepartment($pdo, $id) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['DEPARTMENT']) || empty(trim($input['DEPARTMENT']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Department name is required']);
            return;
        }
        
        if (!isset($input['COMPID']) || empty($input['COMPID'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Company is required']);
            return;
        }
        
        $stmt = $pdo->prepare("UPDATE tbldepartment SET DEPARTMENT = ?, COMPID = ? WHERE DEPARTMENTID = ?");
        $result = $stmt->execute([trim($input['DEPARTMENT']), $input['COMPID'], $id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Department updated successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Department not found or no changes made']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update department: ' . $e->getMessage()]);
    }
}

function deleteDepartment($pdo, $id) {
    try {
        // Check if department has employees
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tblemployee WHERE DEPARTMENTID = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Cannot delete department. It has associated employees.']);
            return;
        }
        
        $stmt = $pdo->prepare("DELETE FROM tbldepartment WHERE DEPARTMENTID = ?");
        $result = $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Department deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Department not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete department: ' . $e->getMessage()]);
    }
}
?>
