<?php
require_once 'include/initialize.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

// Create PDO connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        getDashboardStats($pdo);
        break;
    case 'POST':
        generateReport($pdo);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getDashboardStats($pdo) {
    try {
        // Get total counts
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM tblcompany");
        $totalCompanies = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        $stmt = $pdo->query("SELECT COUNT(*) as count FROM tbldepartment");
        $totalDepartments = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        $stmt = $pdo->query("SELECT COUNT(*) as count FROM tblemployee");
        $totalEmployees = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        $stmt = $pdo->query("SELECT COUNT(*) as count FROM tblleave");
        $totalLeaves = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        $stmt = $pdo->query("SELECT COUNT(*) as count FROM tblleave WHERE LEAVESTATUS = 'Pending'");
        $pendingLeaves = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        $stmt = $pdo->query("SELECT COUNT(*) as count FROM tblleave WHERE LEAVESTATUS = 'Approved'");
        $approvedLeaves = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        // Get recent leaves
        $stmt = $pdo->query("SELECT l.*, e.FNAME, e.LNAME FROM tblleave l 
                            LEFT JOIN tblemployee e ON l.EMPLOYEEID = e.EMPLOYEEID 
                            ORDER BY l.LEAVEID DESC LIMIT 5");
        $recentLeaves = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

function generateReport($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        $reportType = $input['type'] ?? 'employee';
        $dateFrom = $input['dateFrom'] ?? '';
        $dateTo = $input['dateTo'] ?? '';
        $companyId = $input['companyId'] ?? '';
        $departmentId = $input['departmentId'] ?? '';

        $whereConditions = [];
        $params = [];

        if (!empty($dateFrom)) {
            $whereConditions[] = "DATE(l.DATEAPPLIED) >= ?";
            $params[] = $dateFrom;
        }

        if (!empty($dateTo)) {
            $whereConditions[] = "DATE(l.DATEAPPLIED) <= ?";
            $params[] = $dateTo;
        }

        if (!empty($companyId)) {
            $whereConditions[] = "e.COMPANYID = ?";
            $params[] = $companyId;
        }

        if (!empty($departmentId)) {
            $whereConditions[] = "e.DEPARTMENTID = ?";
            $params[] = $departmentId;
        }

        $whereClause = !empty($whereConditions) ? ' WHERE ' . implode(' AND ', $whereConditions) : '';

        switch ($reportType) {
            case 'employee':
                $sql = "SELECT e.EMPLOYEEID, e.FNAME, e.LNAME, e.EMPNO, 
                               c.COMPANYNAME, d.DEPARTMENT, 
                               COUNT(l.LEAVEID) as TOTAL_LEAVES,
                               SUM(CASE WHEN l.LEAVESTATUS = 'Approved' THEN 1 ELSE 0 END) as APPROVED_LEAVES,
                               SUM(CASE WHEN l.LEAVESTATUS = 'Pending' THEN 1 ELSE 0 END) as PENDING_LEAVES
                        FROM tblemployee e
                        LEFT JOIN tblcompany c ON e.COMPANYID = c.COMPANYID
                        LEFT JOIN tbldepartment d ON e.DEPARTMENTID = d.DEPARTMENTID
                        LEFT JOIN tblleave l ON e.EMPLOYEEID = l.EMPLOYEEID $whereClause
                        GROUP BY e.EMPLOYEEID";
                break;

            case 'leave':
                $sql = "SELECT l.LEAVEID, l.STARTDATE, l.ENDDATE, l.NUMOFDAYS, l.REASON, l.LEAVESTATUS, l.DATEAPPLIED,
                               e.FNAME, e.LNAME, e.EMPNO,
                               lt.LEAVETYPE, c.COMPANYNAME, d.DEPARTMENT
                        FROM tblleave l
                        LEFT JOIN tblemployee e ON l.EMPLOYEEID = e.EMPLOYEEID
                        LEFT JOIN tblleavetype lt ON l.LEAVETYPEID = lt.LEAVTID
                        LEFT JOIN tblcompany c ON e.COMPANYID = c.COMPANYID
                        LEFT JOIN tbldepartment d ON e.DEPARTMENTID = d.DEPARTMENTID
                        $whereClause
                        ORDER BY l.DATEAPPLIED DESC";
                break;

            case 'department':
                $sql = "SELECT d.DEPARTMENTID, d.DEPARTMENT, c.COMPANYNAME,
                               COUNT(DISTINCT e.EMPLOYEEID) as TOTAL_EMPLOYEES,
                               COUNT(l.LEAVEID) as TOTAL_LEAVES
                        FROM tbldepartment d
                        LEFT JOIN tblcompany c ON d.COMPANYID = c.COMPANYID
                        LEFT JOIN tblemployee e ON d.DEPARTMENTID = e.DEPARTMENTID
                        LEFT JOIN tblleave l ON e.EMPLOYEEID = l.EMPLOYEEID $whereClause
                        GROUP BY d.DEPARTMENTID";
                break;

            case 'company':
                $sql = "SELECT c.COMPANYID, c.COMPANYNAME, c.ADDRESS, c.CONTACTNO,
                               COUNT(DISTINCT d.DEPARTMENTID) as TOTAL_DEPARTMENTS,
                               COUNT(DISTINCT e.EMPLOYEEID) as TOTAL_EMPLOYEES,
                               COUNT(l.LEAVEID) as TOTAL_LEAVES
                        FROM tblcompany c
                        LEFT JOIN tbldepartment d ON c.COMPANYID = d.COMPANYID
                        LEFT JOIN tblemployee e ON d.DEPARTMENTID = e.DEPARTMENTID
                        LEFT JOIN tblleave l ON e.EMPLOYEEID = l.EMPLOYEEID $whereClause
                        GROUP BY c.COMPANYID";
                break;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($reportData);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to generate report: ' . $e->getMessage()]);
    }
}
?>