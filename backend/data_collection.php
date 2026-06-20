<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// وظيفة لجلب البيانات عبر GET
function get_data() {
    // استعلام لجلب جميع البيانات
    $query = 'SELECT * FROM data_collection';
    $result = $conn->query($query);
    $data = array();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return json_encode($data);
}

// وظيفة لإضافة بيانات عبر POST
function add_data() {
    // استلام البيانات من الطلب
    $data = $_POST['data'];
    // استعلام لإضافة بيانات جديدة
    $query = 'INSERT INTO data_collection (data) VALUES (?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $data);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لتحديث البيانات عبر PUT
function update_data() {
    // استلام البيانات من الطلب
    $id = $_PUT['id'];
    $data = $_PUT['data'];
    // استعلام لتحديث البيانات
    $query = 'UPDATE data_collection SET data = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $data, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لحذف البيانات عبر DELETE
function delete_data() {
    // استلام البيانات من الطلب
    $id = $_DELETE['id'];
    // استعلام لحذف البيانات
    $query = 'DELETE FROM data_collection WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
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