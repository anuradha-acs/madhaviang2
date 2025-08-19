
<?php
require_once('include/initialize.php');

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_GET['id']) ? $_GET['id'] : null;
$action = isset($_GET['action']) ? $_GET['action'] : null;

switch ($method) {
    case 'GET':
        if ($request) {
            getUser($request);
        } else {
            getUsers();
        }
        break;
    
    case 'POST':
        if ($action === 'change-password' && $request) {
            changePassword($request);
        } elseif ($action === 'toggle-status' && $request) {
            toggleUserStatus($request);
        } else {
            createUser();
        }
        break;
    
    case 'PUT':
        updateUser($request);
        break;
    
    case 'DELETE':
        deleteUser($request);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getUsers() {
    global $mydb;
    
    try {
        $mydb->setQuery("SELECT e.EMPID, e.EMPLOYEEID, e.FNAME, e.LNAME, e.USERNAME, 
                               e.POSITION, e.ACCSTATUS, e.DATEHIRED,
                               d.DEPARTMENT, c.COMPANY
                        FROM tblemployee e
                        LEFT JOIN tbldepartment d ON e.DEPARTMENTID = d.DEPARTMENTID
                        LEFT JOIN tblcompany c ON d.COMPID = c.COMPID
                        ORDER BY e.LNAME, e.FNAME");
        
        $users = $mydb->loadResultList();
        echo json_encode($users);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch users: ' . $e->getMessage()]);
    }
}

function getUser($id) {
    global $mydb;
    
    try {
        $mydb->setQuery("SELECT e.*, d.DEPARTMENT, c.COMPANY, c.COMPID
                        FROM tblemployee e
                        LEFT JOIN tbldepartment d ON e.DEPARTMENTID = d.DEPARTMENTID
                        LEFT JOIN tblcompany c ON d.COMPID = c.COMPID
                        WHERE e.EMPID = {$id}");
        
        $user = $mydb->loadSingleResult();
        
        if ($user) {
            echo json_encode($user);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch user: ' . $e->getMessage()]);
    }
}

function createUser() {
    global $mydb;
    
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required = ['FNAME', 'LNAME', 'USERNAME', 'USERPASS', 'DEPARTMENTID', 'POSITION'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty(trim($input[$field]))) {
                http_response_code(400);
                echo json_encode(['error' => ucfirst(strtolower($field)) . ' is required']);
                return;
            }
        }
        
        // Check if username already exists
        $username = $mydb->escape_value($input['USERNAME']);
        $mydb->setQuery("SELECT EMPID FROM tblemployee WHERE USERNAME = {$username}");
        $existing = $mydb->loadSingleResult();
        
        if ($existing) {
            http_response_code(400);
            echo json_encode(['error' => 'Username already exists']);
            return;
        }
        
        // Hash password
        $hashedPassword = sha1($input['USERPASS']);
        
        // Generate employee number
        $mydb->setQuery("SELECT MAX(CAST(SUBSTRING(EmpNo, 4) AS UNSIGNED)) as max_num FROM tblemployee WHERE EmpNo LIKE 'EMP%'");
        $result = $mydb->loadSingleResult();
        $nextNum = ($result ? $result->max_num : 0) + 1;
        $empNo = 'EMP' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
        
        $fname = $mydb->escape_value($input['FNAME']);
        $lname = $mydb->escape_value($input['LNAME']);
        $mname = $mydb->escape_value($input['MNAME'] ?? '');
        $address = $mydb->escape_value($input['ADDRESS'] ?? '');
        $contactno = $mydb->escape_value($input['CONTACTNO'] ?? '');
        $position = $mydb->escape_value($input['POSITION']);
        $departmentid = (int)$input['DEPARTMENTID'];
        $datehired = $input['DATEHIRED'] ?? date('Y-m-d');
        
        $mydb->setQuery("INSERT INTO tblemployee 
                        (FNAME, LNAME, MNAME, ADDRESS, EmpNo, CONTACTNO, DATEHIRED, POSITION, DEPARTMENTID, USERNAME, USERPASS, ACCSTATUS) 
                        VALUES ({$fname}, {$lname}, {$mname}, {$address}, '{$empNo}', {$contactno}, '{$datehired}', {$position}, {$departmentid}, {$username}, '{$hashedPassword}', 'Active')");
        
        if ($mydb->executeQuery()) {
            echo json_encode(['success' => true, 'empNo' => $empNo, 'message' => 'User created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create user']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create user: ' . $e->getMessage()]);
    }
}

function updateUser($id) {
    global $mydb;
    
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required = ['FNAME', 'LNAME', 'USERNAME', 'DEPARTMENTID', 'POSITION'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty(trim($input[$field]))) {
                http_response_code(400);
                echo json_encode(['error' => ucfirst(strtolower($field)) . ' is required']);
                return;
            }
        }
        
        $fname = $mydb->escape_value($input['FNAME']);
        $lname = $mydb->escape_value($input['LNAME']);
        $mname = $mydb->escape_value($input['MNAME'] ?? '');
        $address = $mydb->escape_value($input['ADDRESS'] ?? '');
        $contactno = $mydb->escape_value($input['CONTACTNO'] ?? '');
        $position = $mydb->escape_value($input['POSITION']);
        $departmentid = (int)$input['DEPARTMENTID'];
        $username = $mydb->escape_value($input['USERNAME']);
        
        $mydb->setQuery("UPDATE tblemployee 
                        SET FNAME = {$fname}, LNAME = {$lname}, MNAME = {$mname}, 
                            ADDRESS = {$address}, CONTACTNO = {$contactno}, 
                            POSITION = {$position}, DEPARTMENTID = {$departmentid}, 
                            USERNAME = {$username}
                        WHERE EMPID = {$id}");
        
        if ($mydb->executeQuery()) {
            echo json_encode(['success' => true, 'message' => 'User updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update user']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update user: ' . $e->getMessage()]);
    }
}

function changePassword($id) {
    global $mydb;
    
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['newPassword']) || empty($input['newPassword'])) {
            http_response_code(400);
            echo json_encode(['error' => 'New password is required']);
            return;
        }
        
        $hashedPassword = sha1($input['newPassword']);
        
        $mydb->setQuery("UPDATE tblemployee SET USERPASS = '{$hashedPassword}' WHERE EMPID = {$id}");
        
        if ($mydb->executeQuery()) {
            echo json_encode(['success' => true, 'message' => 'Password changed successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to change password']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to change password: ' . $e->getMessage()]);
    }
}

function toggleUserStatus($id) {
    global $mydb;
    
    try {
        $mydb->setQuery("UPDATE tblemployee 
                        SET ACCSTATUS = CASE 
                            WHEN ACCSTATUS = 'Active' THEN 'Inactive' 
                            ELSE 'Active' 
                        END 
                        WHERE EMPID = {$id}");
        
        if ($mydb->executeQuery()) {
            echo json_encode(['success' => true, 'message' => 'User status updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update user status']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update user status: ' . $e->getMessage()]);
    }
}

function deleteUser($id) {
    global $mydb;
    
    try {
        // Check if user has leave applications
        $mydb->setQuery("SELECT COUNT(*) as count FROM tblleave WHERE EMPLOYEEID = (SELECT EMPLOYEEID FROM tblemployee WHERE EMPID = {$id})");
        $result = $mydb->loadSingleResult();
        
        if ($result && $result->count > 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Cannot delete user. They have associated leave applications.']);
            return;
        }
        
        $mydb->setQuery("DELETE FROM tblemployee WHERE EMPID = {$id}");
        
        if ($mydb->executeQuery()) {
            echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete user']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete user: ' . $e->getMessage()]);
    }
}
?>
