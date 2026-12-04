<?php

$server = "localhost";
$username = "root";
$password = "";
$dbname = "adoption";

$con = mysqli_connect($server, $username, $password, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $massege = $_POST['massege'];

    $sql = "INSERT INTO message (name, email, phone, message)
    VALUES ('$name', '$email', '$phone', '$massege')";

    if ($con->query($sql) == true) {
        echo "<script>alert('Your Message Submitted!');</script>";
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $con->error;
    }
}

$con->close();

?>