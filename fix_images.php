<?php
require_once 'clinique01/config/database.php';

// 1. نسخ مجلد الصور
$source = __DIR__ . '/clinique01/uploads/';
$dest = __DIR__ . '/uploads/';

if (!is_dir($dest)) {
    mkdir($dest, 0777, true);
}

// نسخ مجلد doctors
if (is_dir($source . 'doctors')) {
    mkdir($dest . 'doctors', 0777, true);
    $files = scandir($source . 'doctors');
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            copy($source . 'doctors/' . $file, $dest . 'doctors/' . $file);
            echo "✅ تم نسخ: $file<br>";
        }
    }
}

// 2. تحديث مسارات الصور في قاعدة البيانات
$result = $conn->query("SELECT id, image FROM docteurs WHERE image != ''");
$updated = 0;
while($row = $result->fetch_assoc()) {
    $oldPath = $row['image'];
    // استخراج اسم الملف فقط
    $filename = basename($oldPath);
    $newPath = 'uploads/doctors/' . $filename;
    
    $update = $conn->prepare("UPDATE docteurs SET image = ? WHERE id = ?");
    $update->bind_param("si", $newPath, $row['id']);
    if ($update->execute()) {
        $updated++;
        echo "✅ تحديث مسار الطبيب ID {$row['id']}: $oldPath → $newPath<br>";
    }
}

echo "<hr>";
echo "<h2>تم تحديث $updated طبيب</h2>";
echo "<a href='index.php'>الذهاب إلى الصفحة الرئيسية</a>";

$conn->close();
?>