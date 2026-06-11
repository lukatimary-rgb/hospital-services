<?php

echo $_POST['service_name'] . " - " . $_POST['description'];

//connect to database
$conn = new mysqli('localhost', 'root', '', 'aga_services');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//insert data into database
$sql = "INSERT INTO services (service_name, description) VALUES ('" . $_POST['service_name'] . "', '" . $_POST['description'] . "')";
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();

?>