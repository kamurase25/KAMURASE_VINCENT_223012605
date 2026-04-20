<?php
include 'db.php';
$conn->query("INSERT INTO contact(name,email,phone,location,message)
VALUES('$_POST[name]','$_POST[email]','$_POST[phone]','$_POST[location]','$_POST[message]')");
echo "Message Sent";
?>