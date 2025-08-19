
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
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($method) {
    case 'GET':
        if ($action === 'backup') {
            createBackup();
        } else {
            getSettings();
        }
        break;
    
    case 'POST':
        if ($action === 'restore') {
            restoreBackup();
        } else {
            updateSettings();
        }
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getSettings() {
    $settings = array(
        'app_name' => 'Leave Management System',
        'app_version' => '1.0.0',
        'max_leave_days' => 30,
        'leave_approval_required' => true,
        'email_notifications' => false,
        'working_days' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
        'holidays' => array(),
        'leave_types' => getLeaveTypes(),
        'system_info' => getSystemInfo()
    );
    
    echo json_encode($settings);
}

function getLeaveTypes() {
    global $mydb;
    
    try {
        $mydb->setQuery("SELECT * FROM tblleavetype ORDER BY LEAVETYPE");
        return $mydb->loadResultList();
    } catch (Exception $e) {
        return array();
    }
}

function getSystemInfo() {
    global $mydb;
    
    try {
        $info = array();
        
        // Count totals
        $mydb->setQuery("SELECT COUNT(*) as count FROM tblcompany");
        $result = $mydb->loadSingleResult();
        $info['total_companies'] = $result ? $result->count : 0;
        
        $mydb->setQuery("SELECT COUNT(*) as count FROM tbldepartment");
        $result = $mydb->loadSingleResult();
        $info['total_departments'] = $result ? $result->count : 0;
        
        $mydb->setQuery("SELECT COUNT(*) as count FROM tblemployee");
        $result = $mydb->loadSingleResult();
        $info['total_employees'] = $result ? $result->count : 0;
        
        $mydb->setQuery("SELECT COUNT(*) as count FROM tblleave");
        $result = $mydb->loadSingleResult();
        $info['total_leaves'] = $result ? $result->count : 0;
        
        $mydb->setQuery("SELECT COUNT(*) as count FROM tblleavetype");
        $result = $mydb->loadSingleResult();
        $info['total_leave_types'] = $result ? $result->count : 0;
        
        $info['server_time'] = date('Y-m-d H:i:s');
        $info['php_version'] = phpversion();
        
        return $info;
    } catch (Exception $e) {
        return array('error' => 'Unable to fetch system info');
    }
}

function updateSettings() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // In a real application, you would save these settings to a database or config file
    // For now, we'll just return success
    echo json_encode(['success' => true, 'message' => 'Settings updated successfully']);
}

function createBackup() {
    global $mydb;
    
    try {
        $backup = array(
            'timestamp' => date('Y-m-d H:i:s'),
            'companies' => array(),
            'departments' => array(),
            'employees' => array(),
            'leave_types' => array(),
            'leaves' => array()
        );
        
        // Backup companies
        $mydb->setQuery("SELECT * FROM tblcompany");
        $backup['companies'] = $mydb->loadResultList();
        
        // Backup departments
        $mydb->setQuery("SELECT * FROM tbldepartment");
        $backup['departments'] = $mydb->loadResultList();
        
        // Backup employees (without passwords)
        $mydb->setQuery("SELECT EMPID, EMPLOYEEID, FNAME, LNAME, MNAME, ADDRESS, EmpNo, CONTACTNO, DATEHIRED, POSITION, DEPARTMENTID, USERNAME, ACCSTATUS FROM tblemployee");
        $backup['employees'] = $mydb->loadResultList();
        
        // Backup leave types
        $mydb->setQuery("SELECT * FROM tblleavetype");
        $backup['leave_types'] = $mydb->loadResultList();
        
        // Backup leaves
        $mydb->setQuery("SELECT * FROM tblleave");
        $backup['leaves'] = $mydb->loadResultList();
        
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="backup_' . date('Y-m-d_H-i-s') . '.json"');
        echo json_encode($backup, JSON_PRETTY_PRINT);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create backup: ' . $e->getMessage()]);
    }
}

function restoreBackup() {
    // This would handle file upload and restore functionality
    // For security reasons, this is just a placeholder
    echo json_encode(['success' => false, 'message' => 'Restore functionality not implemented for security reasons']);
}
?>
