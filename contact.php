<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "adoption";

$con = mysqli_connect($server, $username, $password, $dbname);

if (!$con) {
    die("Connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $massege = trim($_POST['massege'] ?? '');

    $sql = "INSERT INTO message (name, email, phone, message) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $massege);
        if (mysqli_stmt_execute($stmt)) {
            echo "success";
            exit();
        } else {
            echo "error";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($con);
?>