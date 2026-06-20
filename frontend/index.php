<?php
// استدعاء API للحصول على بيانات الصفحة الرئيسية
$ch = curl_init('http://localhost/api/data_collection.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
$data = json_decode($data, true);
?>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold">الصفحة الرئيسية</h1>
        <p class="text-lg">مرحباً بكم في الصفحة الرئيسية</p>
        <ul>
            <?php foreach ($data as $item) { ?>
                <li><?= $item['title'] ?></li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء API للحصول على بيانات الصفحة الرئيسية
        fetch('http://localhost/api/data_collection.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>