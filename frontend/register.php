<?php
// استدعاء API لتسجيل المستخدم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $ch = curl_init('http://localhost/api/auth.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array('username' => $username, 'password' => $password, 'email' => $email)));
    $response = curl_exec($ch);
    curl_close($ch);
    if ($response === 'true') {
        header('Location: index.php');
        exit;
    } else {
        echo 'خطأ في تسجيل المستخدم';
    }
}
?>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل المستخدم</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold">تسجيل المستخدم</h1>
        <form method="post">
            <label for="username" class="block text-lg">اسم المستخدم</label>
            <input type="text" id="username" name="username" class="block w-full p-2 mt-2">
            <label for="password" class="block text-lg mt-4">كلمة المرور</label>
            <input type="password" id="password" name="password" class="block w-full p-2 mt-2">
            <label for="email" class="block text-lg mt-4">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" class="block w-full p-2 mt-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mt-4">تسجيل المستخدم</button>
        </form>
    </div>
</body>
</html>