<?php
// Include database configuration
require_once 'db_config.php';

// Set headers for JSON response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Initialize response array
$response = [
    'status' => 'error',
    'message' => 'An error occurred',
    'data' => [],
    'pagination' => [],
    'stats' => []
];

try {
    // Get request parameters
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
    $status = isset($_GET['status']) ? $_GET['status'] : 'all';
    $reportType = isset($_GET['report_type']) ? $_GET['report_type'] : 'all';
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    
    // Calculate offset for pagination
    $offset = ($page - 1) * $limit;
    
    // Base query for counting total records
    $countQuery = "SELECT COUNT(*) as total FROM user_reports";
    
    // Base query for fetching reports
    $query = "SELECT ur.*, 
              u1.user_id as reported_user_id, u1.username as reported_username, u1.email as reported_email, u1.profile_image as reported_user_image, u1.user_type as reported_user_type, u1.registration_date as reported_user_reg_date,
              u2.user_id as reporter_id, u2.username as reporter_username, u2.email as reporter_email, u2.profile_image as reporter_image
              FROM user_reports ur
              LEFT JOIN users u1 ON ur.reported_user_id = u1.user_id
              LEFT JOIN users u2 ON ur.reporter_id = u2.user_id";
    
    // Add filters
    $whereClause = [];
    $params = [];
    
    if ($status !== 'all') {
        $whereClause[] = "ur.status = ?";
        $params[] = $status;
    }
    
    if ($reportType !== 'all') {
        $whereClause[] = "ur.report_type = ?";
        $params[] = $reportType;
    }
    
    if (!empty($search)) {
        $whereClause[] = "(u1.username LIKE ? OR u1.email LIKE ? OR u2.username LIKE ? OR u2.email LIKE ? OR ur.report_id LIKE ?)";
        $searchParam = "%$search%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    
    // Combine where clauses if any
    if (!empty($whereClause)) {
        $whereString = implode(' AND ', $whereClause);
        $countQuery .= " WHERE $whereString";
        $query .= " WHERE $whereString";
    }
    
    // Add order by and limit
    $query .= " ORDER BY ur.report_date DESC LIMIT ?, ?";
    $params[] = $offset;
    $params[] = $limit;
    
    // Prepare and execute count query
    $countStmt = $conn->prepare($countQuery);
    
    // Bind parameters for count query if any
    if (!empty($params)) {
        $countTypes = str_repeat('s', count($params) - 2); // All are strings except offset and limit
        $countStmt->bind_param($countTypes, ...array_slice($params, 0, count($params) - 2));
    }
    
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $totalRecords = $countResult->fetch_assoc()['total'];
    
    // Prepare and execute main query
    $stmt = $conn->prepare($query);
    
    // Bind parameters for main query
    if (!empty($params)) {
        $types = str_repeat('s', count($params) - 2) . 'ii'; // All are strings except offset and limit which are integers
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Fetch all reports
    $reports = [];
    while ($row = $result->fetch_assoc()) {
        // Format the report data
        $reports[] = [
            'id' => $row['report_id'],
            'reported_user_id' => $row['reported_user_id'],
            'user_name' => $row['reported_username'],
            'user_email' => $row['reported_email'],
            'user_avatar' => $row['reported_user_image'] ? 'img/avatars/' . $row['reported_user_image'] : 'img/avatars/default.jpg',
            'user_type' => $row['reported_user_type'],
            'user_reg_date' => $row['reported_user_reg_date'],
            'reporter_id' => $row['reporter_id'],
            'reporter_name' => $row['reporter_username'],
            'reporter_email' => $row['reporter_email'],
            'reporter_avatar' => $row['reporter_image'] ? 'img/avatars/' . $row['reporter_image'] : 'img/avatars/default.jpg',
            'reason' => $row['report_type'],
            'description' => $row['description'],
            'date' => date('Y-m-d', strtotime($row['report_date'])),
            'status' => $row['status'],
            'evidence' => json_decode($row['evidence'], true) ?: [],
            'admin_notes' => $row['admin_notes']
        ];
    }
    
    // Get report statistics
    $statsQuery = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'investigating' THEN 1 ELSE 0 END) as investigating,
                    SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved,
                    SUM(CASE WHEN status = 'dismissed' THEN 1 ELSE 0 END) as dismissed
                  FROM user_reports";
    
    $statsStmt = $conn->prepare($statsQuery);
    $statsStmt->execute();
    $statsResult = $statsStmt->get_result();
    $stats = $statsResult->fetch_assoc();
    
    // Get count of blocked users
    $blockedQuery = "SELECT COUNT(*) as blocked FROM users WHERE status = 'blocked'";
    $blockedStmt = $conn->prepare($blockedQuery);
    $blockedStmt->execute();
    $blockedResult = $blockedStmt->get_result();
    $blockedCount = $blockedResult->fetch_assoc()['blocked'];
    
    // Add blocked count to stats
    $stats['blocked'] = $blockedCount;
    
    // Calculate pagination
    $totalPages = ceil($totalRecords / $limit);
    $pagination = [
        'current_page' => $page,
        'total_pages' => $totalPages,
        'total_records' => $totalRecords,
        'records_per_page' => $limit
    ];
    
    // Set success response
    $response = [
        'status' => 'success',
        'message' => 'Reports retrieved successfully',
        'data' => $reports,
        'pagination' => $pagination,
        'stats' => $stats
    ];
    
} catch (Exception $e) {
    // Set error response
    $response['message'] = 'Error: ' . $e->getMessage();
}

// Return JSON response
echo json_encode($response);
?>