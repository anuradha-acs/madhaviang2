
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
            // Get single company
            getCompany($pdo, $request);
        } else {
            // Get all companies
            getCompanies($pdo);
        }
        break;
    
    case 'POST':
        // Create new company
        createCompany($pdo);
        break;
    
    case 'PUT':
        // Update company
        updateCompany($pdo, $request);
        break;
    
    case 'DELETE':
        // Delete company
        deleteCompany($pdo, $request);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getCompanies($pdo) {
    try {
        $stmt = $pdo->query("SELECT COMPID, COMPANY FROM tblcompany ORDER BY COMPANY");
        $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($companies);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch companies: ' . $e->getMessage()]);
    }
}

function getCompany($pdo, $id) {
    try {
        $stmt = $pdo->prepare("SELECT COMPID, COMPANY FROM tblcompany WHERE COMPID = ?");
        $stmt->execute([$id]);
        $company = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($company) {
            echo json_encode($company);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Company not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch company: ' . $e->getMessage()]);
    }
}

function createCompany($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['COMPANY']) || empty(trim($input['COMPANY']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Company name is required']);
            return;
        }
        
        $stmt = $pdo->prepare("INSERT INTO tblcompany (COMPANY) VALUES (?)");
        $stmt->execute([trim($input['COMPANY'])]);
        
        $newId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'id' => $newId, 'message' => 'Company created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create company: ' . $e->getMessage()]);
    }
}

function updateCompany($pdo, $id) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['COMPANY']) || empty(trim($input['COMPANY']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Company name is required']);
            return;
        }
        
        $stmt = $pdo->prepare("UPDATE tblcompany SET COMPANY = ? WHERE COMPID = ?");
        $result = $stmt->execute([trim($input['COMPANY']), $id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Company updated successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Company not found or no changes made']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update company: ' . $e->getMessage()]);
    }
}

function deleteCompany($pdo, $id) {
    try {
        // Check if company has departments
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tbldepartment WHERE COMPID = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Cannot delete company. It has associated departments.']);
            return;
        }
        
        $stmt = $pdo->prepare("DELETE FROM tblcompany WHERE COMPID = ?");
        $result = $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Company deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Company not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete company: ' . $e->getMessage()]);
    }
}
?>
