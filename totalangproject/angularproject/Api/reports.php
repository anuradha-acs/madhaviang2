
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

if ($method == 'GET') {
    switch ($action) {
        case 'leave-summary':
            getLeavesSummary();
            break;
        case 'department-stats':
            getDepartmentStats();
            break;
        case 'monthly-leaves':
            getMonthlyLeaves();
            break;
        default:
            getAllReports();
            break;
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

function getAllReports() {
    global $mydb;
    
    try {
        // Summary statistics
        $stats = array();
        
        // Total leaves by status
        $mydb->setQuery("SELECT LEAVESTATUS, COUNT(*) as count FROM tblleave GROUP BY LEAVESTATUS");
        $leaveStats = $mydb->loadResultList();
        $stats['leavesByStatus'] = $leaveStats;
        
        // Leaves by department
        $mydb->setQuery("SELECT d.DEPARTMENT, COUNT(l.LEAVEID) as count 
                        FROM tbldepartment d 
                        LEFT JOIN tblemployee e ON d.DEPARTMENTID = e.DEPARTMENTID 
                        LEFT JOIN tblleave l ON e.EMPLOYEEID = l.EMPLOYEEID 
                        GROUP BY d.DEPARTMENTID, d.DEPARTMENT");
        $deptStats = $mydb->loadResultList();
        $stats['leavesByDepartment'] = $deptStats;
        
        echo json_encode($stats);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function getLeavesSummary() {
    global $mydb;
    
    try {
        $year = isset($_GET['year']) ? $_GET['year'] : date('Y');
        
        $mydb->setQuery("SELECT 
                            MONTH(STARTDATE) as month,
                            COUNT(*) as total_leaves,
                            SUM(CASE WHEN LEAVESTATUS = 'Approved' THEN 1 ELSE 0 END) as approved,
                            SUM(CASE WHEN LEAVESTATUS = 'Pending' THEN 1 ELSE 0 END) as pending,
                            SUM(CASE WHEN LEAVESTATUS = 'Rejected' THEN 1 ELSE 0 END) as rejected
                        FROM tblleave 
                        WHERE YEAR(STARTDATE) = {$year}
                        GROUP BY MONTH(STARTDATE)
                        ORDER BY MONTH(STARTDATE)");
        
        $summary = $mydb->loadResultList();
        echo json_encode($summary);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function getDepartmentStats() {
    global $mydb;
    
    try {
        $mydb->setQuery("SELECT 
                            d.DEPARTMENT,
                            COUNT(e.EMPLOYEEID) as total_employees,
                            COUNT(l.LEAVEID) as total_leaves,
                            AVG(l.NUMOFDAYS) as avg_leave_days
                        FROM tbldepartment d
                        LEFT JOIN tblemployee e ON d.DEPARTMENTID = e.DEPARTMENTID
                        LEFT JOIN tblleave l ON e.EMPLOYEEID = l.EMPLOYEEID
                        GROUP BY d.DEPARTMENTID, d.DEPARTMENT
                        ORDER BY d.DEPARTMENT");
        
        $stats = $mydb->loadResultList();
        echo json_encode($stats);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function getMonthlyLeaves() {
    global $mydb;
    
    try {
        $year = isset($_GET['year']) ? $_GET['year'] : date('Y');
        
        $mydb->setQuery("SELECT 
                            MONTHNAME(STARTDATE) as month_name,
                            MONTH(STARTDATE) as month_number,
                            COUNT(*) as leave_count,
                            SUM(NUMOFDAYS) as total_days
                        FROM tblleave 
                        WHERE YEAR(STARTDATE) = {$year}
                        GROUP BY MONTH(STARTDATE), MONTHNAME(STARTDATE)
                        ORDER BY MONTH(STARTDATE)");
        
        $monthlyData = $mydb->loadResultList();
        echo json_encode($monthlyData);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}
?>
