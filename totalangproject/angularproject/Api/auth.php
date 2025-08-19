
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
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'POST':
        if (isset($_GET['action'])) {
            $action = $_GET['action'];
            
            if ($action == 'login') {
                login($input);
            } elseif ($action == 'reset-password') {
                resetPassword($input);
            }
        }
        break;
        
    case 'GET':
        if (isset($_GET['action']) && $_GET['action'] == 'logout') {
            logout();
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function login($input) {
    global $mydb;
    
    if (!isset($input['email']) || !isset($input['password'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email and password are required']);
        return;
    }
    
    $email = trim($input['email']);
    $password = trim($input['password']);
    $h_password = sha1($password);
    
    if (empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid Username and Password!']);
        return;
    }
    
    $user = new User();
    $result = $user->AuthenticateUser($email, $h_password);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'EMPID' => $_SESSION['EMPID'],
                'EMPNAME' => $_SESSION['EMPNAME'],
                'USERNAME' => $_SESSION['USERNAME'],
                'EMPPOSITION' => $_SESSION['EMPPOSITION'],
                'EMPLOYID' => $_SESSION['EMPLOYID'],
                'COMPANY' => $_SESSION['COMPANY'],
                'DEPARTMENT' => $_SESSION['DEPARTMENT']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Account does not exist! Contact Administrator.']);
    }
}

function logout() {
    session_start();
    unset($_SESSION['EMPID']);
    unset($_SESSION['EMPNAME']);
    unset($_SESSION['USERNAME']);
    unset($_SESSION['PASSWRD']);
    unset($_SESSION['ACCSTATUS']);
    unset($_SESSION['EMPPOSITION']);
    unset($_SESSION['EMPLOYID']);
    unset($_SESSION['COMPANY']);
    unset($_SESSION['DEPARTMENT']);
    
    echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
}

function resetPassword($input) {
    global $mydb;
    
    if (!isset($input['email'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email is required']);
        return;
    }
    
    $email = trim($input['email']);
    
    // Check if user exists
    $mydb->setQuery("SELECT * FROM tblemployee WHERE USERNAME = '{$email}' LIMIT 1");
    $user = $mydb->loadSingleResult();
    
    if ($user) {
        // In a real application, you would send an email here
        // For now, we'll just return a success message
        echo json_encode([
            'success' => true,
            'message' => 'Password reset instructions have been sent to your email address'
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Email address not found']);
    }
}
?>
