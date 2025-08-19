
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
            getCompany($_GET['id']);
        } else {
            getCompanies();
        }
        break;
    case 'POST':
        createCompany();
        break;
    case 'PUT':
        updateCompany($_GET['id']);
        break;
    case 'DELETE':
        deleteCompany($_GET['id']);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getCompanies() {
    global $mydb;
    $mydb->setQuery("SELECT * FROM tblcompany ORDER BY COMPANY");
    $companies = $mydb->loadResultList();
    echo json_encode($companies);
}

function getCompany($id) {
    global $mydb;
    $mydb->setQuery("SELECT * FROM tblcompany WHERE COMPID = $id");
    $company = $mydb->loadSingleResult();
    echo json_encode($company);
}

function createCompany() {
    global $mydb;
    $data = json_decode(file_get_contents('php://input'), true);
    
    $company = $mydb->escape_value($data['COMPANY']);
    
    $mydb->setQuery("INSERT INTO tblcompany (COMPANY) VALUES ('$company')");
    $result = $mydb->executeQuery();
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Company created successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create company']);
    }
}

function updateCompany($id) {
    global $mydb;
    $data = json_decode(file_get_contents('php://input'), true);
    
    $company = $mydb->escape_value($data['COMPANY']);
    
    $mydb->setQuery("UPDATE tblcompany SET COMPANY = '$company' WHERE COMPID = $id");
    $result = $mydb->executeQuery();
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Company updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update company']);
    }
}

function deleteCompany($id) {
    global $mydb;
    $mydb->setQuery("DELETE FROM tblcompany WHERE COMPID = $id");
    $result = $mydb->executeQuery();
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Company deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete company']);
    }
}
?>
