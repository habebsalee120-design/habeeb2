<?php
// معلومات الاتصال بقاعدة البيانات
$servername = "localhost:2119"; 
$username = "root"; 
$password = ""; 
$dbname = "students_db";

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// فحص الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// استقبال البيانات
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$department = $_POST['department'];

// استخدام Prepared Statement لحماية البيانات
$stmt = $conn->prepare("INSERT INTO students (name, email, phone, department) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $phone, $department);

if ($stmt->execute()) {
    echo "✅ تم التسجيل بنجاح!";
} else {
    echo "❌ حدث خطأ: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>