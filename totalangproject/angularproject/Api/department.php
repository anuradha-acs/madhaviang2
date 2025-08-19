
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
