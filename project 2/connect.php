<?php

$conn = new mysqli("localhost", "root", "", "student_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];

$dob = $_POST['year']."-".$_POST['month']."-".$_POST['day'];

$email = $_POST['email'];
$mobile = $_POST['mobile'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$city = $_POST['city'];
$pin_code = $_POST['pin_code'];
$state = $_POST['state'];
$country = $_POST['country'];

$hobbies = isset($_POST['hobbies']) ? implode(",", $_POST['hobbies']) : "";

if (!empty($_POST['other_hobby'])) {
    $hobbies .= "," . $_POST['other_hobby'];
}

// Qualification
$x_board = $_POST['x_board'];
$x_percent = $_POST['x_percent'];
$x_year = $_POST['x_year'];

$xii_board = $_POST['xii_board'];
$xii_percent = $_POST['xii_percent'];
$xii_year = $_POST['xii_year'];

$grad_board = $_POST['grad_board'];
$grad_percent = $_POST['grad_percent'];
$grad_year = $_POST['grad_year'];

$masters_board = $_POST['masters_board'];
$masters_percent = $_POST['masters_percent'];
$masters_year = $_POST['masters_year'];

$course = $_POST['course'];

$sql = "INSERT INTO students VALUES (
NULL,
'$first_name','$last_name','$dob','$email','$mobile','$gender','$address','$city','$pin_code','$state','$country','$hobbies','$course',
'$x_board','$x_percent','$x_year',
'$xii_board','$xii_percent','$xii_year',
'$grad_board','$grad_percent','$grad_year',
'$masters_board','$masters_percent','$masters_year'
)";

if ($conn->query($sql) === true) {
    echo "SUCCESSFULLY REGISTERED";
} else {
    echo "ERROR: " . $conn->error;
}

$conn->close();