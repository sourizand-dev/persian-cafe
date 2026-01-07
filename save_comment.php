<?php
// اتصال به دیتابیس
$servername = "localhost";
$username = "damaacaf_hosein27";
$password = "hosein5627";
$dbname = "damaacaf_damacafe"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// دریافت داده‌ها از فرم
$name = $_POST['name'];
$comment = $_POST['comment'];

// جلوگیری از SQL Injection
$name = $conn->real_escape_string($name);
$comment = $conn->real_escape_string($comment);

// کوئری برای درج داده‌ها
$sql = "INSERT INTO comments (name, comment) VALUES ('$name', '$comment')";

if ($conn->query($sql) === TRUE) {
    echo "نظر شما با موفقیت ثبت شد!";
} else {
    echo "خطا: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>