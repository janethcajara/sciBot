<?php
require_once 'config.php';

class Functions {
    // User registration
    public static function registerUser($username, $email, $password, $role, $full_name, $institution) {
        global $conn;
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, full_name, institution) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $username, $email, $hashed_password, $role, $full_name, $institution);
        
        return $stmt->execute();
    }
    
    // User login
    public static function loginUser($username, $password) {
        global $conn;
        
        $stmt = $conn->prepare("SELECT id, username, password, role, full_name FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                return true;
            }
        }
        return false;
    }
    
    // Get all modules based on user role
    public static function getModules($user_role) {
        global $conn;
        
        if ($user_role == 'admin') {
            $query = "SELECT * FROM modules ORDER BY name";
        } else {
            $query = "SELECT * FROM modules WHERE access_level IN ('all', '$user_role') ORDER BY name";
        }
        
        $result = $conn->query($query);
        $modules = [];
        
        while ($row = $result->fetch_assoc()) {
            $modules[] = $row;
        }
        
        return $modules;
    }
    
    // Search topics
    public static function searchTopics($query, $user_role) {
        global $conn;
        
        $search = "%$query%";
        $stmt = $conn->prepare("SELECT * FROM modules WHERE (name LIKE ? OR description LIKE ?) AND access_level IN ('all', ?)");
        $stmt->bind_param("sss", $search, $search, $user_role);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $results = [];
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
        
        return $results;
    }
    
    // Get a specific module by name
    public static function getModuleByName($name, $user_role) {
        global $conn;

        if ($user_role == 'admin') {
            $stmt = $conn->prepare("SELECT * FROM modules WHERE name = ?");
            $stmt->bind_param("s", $name);
        } else {
            $stmt = $conn->prepare("SELECT * FROM modules WHERE name = ? AND access_level IN ('all', ?)");
            $stmt->bind_param("ss", $name, $user_role);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Log user activity
    public static function logActivity($user_id, $module_id, $action) {
        global $conn;

        $stmt = $conn->prepare("INSERT INTO user_activity (user_id, module_id, action) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $module_id, $action);
        $stmt->execute();
    }
    
    // Get analytics data for admin dashboard
    public static function getAnalytics() {
        global $conn;
        
        $analytics = [
            'total_users' => 0,
            'total_students' => 0,
            'total_teachers' => 0,
            'total_admins' => 0,
            'total_activities' => 0,
            'total_modules' => 0,
            'active_sessions' => 0,
            'registered_today' => 0,
            'module_stats' => []
        ];
        
        // Get user counts by role
        $result = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $analytics['total_users'] += $row['count'];
                if ($row['role'] == 'student') {
                    $analytics['total_students'] = $row['count'];
                } elseif ($row['role'] == 'faculty' || $row['role'] == 'teacher') {
                    $analytics['total_teachers'] = $row['count'];
                } elseif ($row['role'] == 'admin') {
                    $analytics['total_admins'] = $row['count'];
                }
            }
        }
        
        // Get total activities
        $result = $conn->query("SELECT COUNT(*) as count FROM user_activity");
        if ($result && $row = $result->fetch_assoc()) {
            $analytics['total_activities'] = $row['count'];
        }
        
        // Get total modules
        $result = $conn->query("SELECT COUNT(*) as count FROM modules");
        if ($result && $row = $result->fetch_assoc()) {
            $analytics['total_modules'] = $row['count'];
        }
        
        // Get active sessions (users logged in today) - with fallback
        try {
            $result = $conn->query("SELECT COUNT(DISTINCT user_id) as count FROM user_activity WHERE DATE(created_at) = CURDATE()");
            if ($result && $row = $result->fetch_assoc()) {
                $analytics['active_sessions'] = $row['count'];
            }
        } catch (Exception $e) {
            $analytics['active_sessions'] = 0;
        }
        
        // Get registered today - with fallback
        try {
            $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = CURDATE()");
            if ($result && $row = $result->fetch_assoc()) {
                $analytics['registered_today'] = $row['count'];
            }
        } catch (Exception $e) {
            $analytics['registered_today'] = 0;
        }
        
        // Get module access stats
        try {
            $result = $conn->query("
                SELECT m.name, COUNT(ua.id) as access_count 
                FROM modules m 
                LEFT JOIN user_activity ua ON m.id = ua.module_id 
                GROUP BY m.id, m.name 
                ORDER BY access_count DESC
            ");
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $analytics['module_stats'][] = $row;
                }
            }
        } catch (Exception $e) {
            // Table might not exist yet
            $analytics['module_stats'] = [];
        }
        
        return $analytics;
    }
    
    // Get recent user activities
    public static function getRecentActivities($limit = 10) {
        global $conn;
        
        $activities = [];
        
        try {
            $stmt = $conn->prepare("
                SELECT u.username, ua.action, ua.created_at,
                TIMESTAMPDIFF(MINUTE, ua.created_at, NOW()) as minutes_ago
                FROM user_activity ua
                JOIN users u ON ua.user_id = u.id
                ORDER BY ua.created_at DESC
                LIMIT ?
            ");
            $stmt->bind_param("i", $limit);
            $stmt->execute();
            $result = $stmt->get_result();
            
            while ($row = $result->fetch_assoc()) {
                // Convert minutes to readable time ago
                if ($row['minutes_ago'] < 60) {
                    $row['time_ago'] = $row['minutes_ago'] . ' min ago';
                } elseif ($row['minutes_ago'] < 1440) {
                    $row['time_ago'] = floor($row['minutes_ago'] / 60) . ' hours ago';
                } else {
                    $row['time_ago'] = floor($row['minutes_ago'] / 1440) . ' days ago';
                }
                $activities[] = $row;
            }
        } catch (Exception $e) {
            // Table might not exist yet
            $activities = [];
        }
        
        return $activities;
    }
    
    // Get user statistics
    public static function getUserStats() {
        global $conn;
        
        $stats = [];
        
        // Get users by role
        $result = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $stats['by_role'][$row['role']] = $row['count'];
            }
        }
        
        // Get users registered this month - with fallback
        try {
            $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())");
            if ($result && $row = $result->fetch_assoc()) {
                $stats['registered_this_month'] = $row['count'];
            }
        } catch (Exception $e) {
            $stats['registered_this_month'] = 0;
        }
        
        return $stats;
    }
    
    // Get all users (for admin management)
    public static function getAllUsers() {
        global $conn;
        
        $users = [];
        $result = $conn->query("SELECT id, username, email, role, full_name, institution, created_at FROM users ORDER BY created_at DESC");
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
        }
        
        return $users;
    }
    
    // Delete a user
    public static function deleteUser($user_id) {
        global $conn;
        
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        return $stmt->execute();
    }
    
    // Update user role
    public static function updateUserRole($user_id, $new_role) {
        global $conn;
        
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $new_role, $user_id);
        return $stmt->execute();
    }
    
    // Get all modules with access info
    public static function getAllModulesAdmin() {
        global $conn;
        
        $modules = [];
        $result = $conn->query("SELECT * FROM modules ORDER BY name");
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $modules[] = $row;
            }
        }
        
        return $modules;
    }
}
?>
