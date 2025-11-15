<?php

include("config.php");


$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    die("ERROR: No data received");
}

$name = $data["name"];
$email = $data["email"];
$phone = $data["phone"];
$age = $data["age"];
$gender = $data["gender"];
$destination = $data["destination"];
$other = $data["desc"];
$payment_id = $data["payment_id"];

$sql = "INSERT INTO trip
        (name, email, phone, age, gender, destination, other, payment_id, dt)
        VALUES
        ('$name', '$email', '$phone', '$age', '$gender', '$destination', '$other', '$payment_id', CURDATE())";

if (mysqli_query($con, $sql)) {
    echo "OK";
} else {
    echo "ERROR: " . mysqli_error($con);
}
?>
