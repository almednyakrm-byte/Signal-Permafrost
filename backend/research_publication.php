<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// وظيفة لجلب البيانات عبر GET
function get_data() {
    // استعلام لجلب جميع المنشورات
    $query = 'SELECT * FROM research_publication';
    $result = $conn->query($query);
    $publications = array();
    while ($row = $result->fetch_assoc()) {
        $publications[] = $row;
    }
    return json_encode($publications);
}

// وظيفة لإضافة بيانات عبر POST
function add_data() {
    // استلام البيانات من الطلب
    $title = $_POST['title'];
    $authors = $_POST['authors'];
    $publication_date = $_POST['publication_date'];
    // استعلام لإضافة منشور جديد
    $query = 'INSERT INTO research_publication (title, authors, publication_date) VALUES (?, ?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $title, $authors, $publication_date);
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
    $title = $_PUT['title'];
    $authors = $_PUT['authors'];
    $publication_date = $_PUT['publication_date'];
    // استعلام لتحديث المنشور
    $query = 'UPDATE research_publication SET title = ?, authors = ?, publication_date = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssss', $title, $authors, $publication_date, $id);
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
    // استعلام لحذف المنشور
    $query = 'DELETE FROM research_publication WHERE id = ?';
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