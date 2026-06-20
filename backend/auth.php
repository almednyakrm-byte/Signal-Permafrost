<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// تسجيل دخول
function login($username, $password) {
    // استعلام للتحقق من وجود المستخدم
    $query = 'SELECT * FROM user WHERE username = ? AND password = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        // إنشاء جلسة للمستخدم
        session_start();
        $_SESSION['username'] = $username;
        return true;
    } else {
        return false;
    }
}

// تسجيل مستخدم جديد
function register($username, $password) {
    // استعلام لإضافة مستخدم جديد
    $query = 'INSERT INTO user (username, password) VALUES (?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $username, $password);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// تسجيل خروج
function logout() {
    // إنهاء الجلسة
    session_start();
    session_unset();
    session_destroy();
}

// وظيفة لجلب البيانات عبر GET
function get_data() {
    // استعلام لجلب جميع المستخدمين
    $query = 'SELECT * FROM user';
    $result = $conn->query($query);
    $users = array();
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    return json_encode($users);
}

// وظيفة لإضافة بيانات عبر POST
function add_data() {
    // استلام البيانات من الطلب
    $username = $_POST['username'];
    $password = $_POST['password'];
    // استعلام لإضافة مستخدم جديد
    $query = 'INSERT INTO user (username, password) VALUES (?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $username, $password);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لتحديث البيانات عبر PUT
function update_data() {
    // استلام البيانات من الطلب
    $username = $_PUT['username'];
    $password = $_PUT['password'];
    // استعلام لتحديث مستخدم
    $query = 'UPDATE user SET password = ? WHERE username = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $password, $username);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لحذف البيانات عبر DELETE
function delete_data() {
    // استلام البيانات من الطلب
    $username = $_DELETE['username'];
    // استعلام لحذف مستخدم
    $query = 'DELETE FROM user WHERE username = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $username);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// التعامل مع الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    echo get_data();
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo add_data();
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    parse_str(file_get_contents('php://input'), $_PUT);
    echo update_data();
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    parse_str(file_get_contents('php://input'), $_DELETE);
    echo delete_data();
}
?>