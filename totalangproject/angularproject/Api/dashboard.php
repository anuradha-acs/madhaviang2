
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

if ($method == 'GET') {
    getDashboardStats();
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

function getDashboardStats() {
    global $mydb;
    
    try {
        // Get total companies
        $mydb->setQuery("SELECT COUNT(*) as total FROM tblcompany");
        $companyResult = $mydb->loadSingleResult();
        $totalCompanies = $companyResult ? $companyResult->total : 0;
        
        // Get total departments
        $mydb->setQuery("SELECT COUNT(*) as total FROM tbldepartment");
        $deptResult = $mydb->loadSingleResult();
        $totalDepartments = $deptResult ? $deptResult->total : 0;
        
        // Get total employees
        $mydb->setQuery("SELECT COUNT(*) as total FROM tblemployee");
        $empResult = $mydb->loadSingleResult();
        $totalEmployees = $empResult ? $empResult->total : 0;
        
        // Get total leave requests
        $mydb->setQuery("SELECT COUNT(*) as total FROM tblleave");
        $leaveResult = $mydb->loadSingleResult();
        $totalLeaves = $leaveResult ? $leaveResult->total : 0;
        
        // Get pending leave requests
        $mydb->setQuery("SELECT COUNT(*) as total FROM tblleave WHERE STATUS = 'Pending'");
        $pendingResult = $mydb->loadSingleResult();
        $pendingLeaves = $pendingResult ? $pendingResult->total : 0;
        
        // Get approved leave requests
        $mydb->setQuery("SELECT COUNT(*) as total FROM tblleave WHERE STATUS = 'Approved'");
        $approvedResult = $mydb->loadSingleResult();
        $approvedLeaves = $approvedResult ? $approvedResult->total : 0;
        
        // Get recent leaves
        $mydb->setQuery("SELECT l.*, e.EMPNAME FROM tblleave l 
                        LEFT JOIN tblemployee e ON l.EMPID = e.EMPID 
                        ORDER BY l.LEAVEID DESC LIMIT 5");
        $recentLeaves = $mydb->loadResultList();
        
        echo json_encode([
            'totalCompanies' => $totalCompanies,
            'totalDepartments' => $totalDepartments,
            'totalEmployees' => $totalEmployees,
            'totalLeaves' => $totalLeaves,
            'pendingLeaves' => $pendingLeaves,
            'approvedLeaves' => $approvedLeaves,
            'recentLeaves' => $recentLeaves
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}
?>
