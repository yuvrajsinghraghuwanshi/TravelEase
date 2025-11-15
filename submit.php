<?php
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $other = $_POST['other'];

    $sql = "INSERT INTO trip (`name`, `email`, `phone`, `age`, `gender`, `other`, `dt`)
            VALUES ('$name','$email','$phone','$age','$gender','$other', CURDATE())";

    if(mysqli_query($con, $sql)){
        header("Location: register.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
