<?php
require_once __DIR__ . '/Database.php';

/**
 * Admin management functions
 */

/**
 * Create a new admin user
 * 
 * @param string $firstname First name of the admin
 * @param string $lastname Last name of the admin
 * @param string $username Username for login (must be unique)
 * @param string $email Email address (must be unique)
 * @param string $password Plain text password (will be hashed)
 * @param string $group Admin group/role identifier
 * @return int|bool The inserted ID or false on failure
 */
function createAdmin($firstname, $lastname, $username, $email, $password, $group) {
    $db = getDB();
    
    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $data = [
        'firstname' => $firstname,
        'lastname' => $lastname,
        'username' => $username,
        'email' => $email,
        'password' => $hashedPassword,
        'group' => $group
    ];
    
    return $db->insert('admin', $data);
}

/**
 * Update an existing admin user
 * 
 * @param int $id Admin ID to update
 * @param array $data Associative array of fields to update
 * @return bool True on success, false on failure
 */
function updateAdmin($id, $data) {
    $db = getDB();
    
    if (isset($data['password']) && $data['password'] === '') {
        unset($data['password']);
    }
    // If password is being updated, hash it
    if (isset($data['password']) && $data['password'] !== '') {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
    }
    
    return $db->update('admin', $data, 'id', $id, 'i');
}

/**
 * Delete an admin user
 * 
 * @param int $id Admin ID to delete
 * @return bool True on success, false on failure
 */
function deleteAdmin($id) {
    $db = getDB();
    
    $sql = "DELETE FROM admin WHERE id = ?";
    $stmt = $db->executeQuery($sql, "i", [$id]);
    
    if ($stmt) {
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected > 0;
    }
    
    return false;
}

/**
 * Get admin by ID
 * 
 * @param int $id Admin ID
 * @return array|null Admin data or null if not found
 */
function getAdminById($id) {
    $db = getDB();
    
    $sql = "SELECT id, firstname, lastname, username, email, `group` FROM admin WHERE id = ?";
    $stmt = $db->executeQuery($sql, "i", [$id]);
    
    if ($stmt) {
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        return $admin;
    }
    
    return null;
}

/**
 * Get admin by username
 * 
 * @param string $username Admin username
 * @return array|null Admin data or null if not found
 */
function getAdminByUsername($username) {
    $db = getDB();
    
    $sql = "SELECT id, firstname, lastname, username, email, `group` FROM admin WHERE username = ?";
    $stmt = $db->executeQuery($sql, "s", [$username]);
    
    if ($stmt) {
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        return $admin;
    }
    
    return null;
}

/**
 * Get all admins
 * 
 * @return array List of all admins
 */
function getAllAdmins() {
    $db = getDB();
    
    $sql = "SELECT id, firstname, lastname, username, email, `group` FROM admin ORDER BY id";
    $result = $db->query($sql);
    
    $admins = [];
    if ($result && $result instanceof mysqli_result) {
        while ($row = $result->fetch_assoc()) {
            $admins[] = $row;
        }
    }
    
    return $admins;
}

/**
 * Verify admin login credentials
 * 
 * @param string $username Admin username
 * @param string $password Plain text password to verify
 * @return array|bool Admin data on success, false on failure
 */
function verifyAdminLogin($username, $password) {
    $db = getDB();
    
    $sql = "SELECT id, firstname, lastname, username, email, password, `group` FROM admin WHERE username = ?";
    $stmt = $db->executeQuery($sql, "s", [$username]);
    
    if ($stmt) {
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        
        if ($admin && password_verify($password, $admin['password'])) {
            // Remove password from returned data for security
            unset($admin['password']);
            return $admin;
        }
    }
    
    return false;
}