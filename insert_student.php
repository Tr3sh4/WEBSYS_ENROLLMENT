<?php

if (isset($_POST['insert'])) {

    $username = $_POST['username'];
    $firstName = $_POST['firstName'];
    $middleName = $_POST['middleName'];
    $lastName = $_POST['lastName'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $contactNumber = $_POST['contactNumber'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $yearLevel = $_POST['yearLevel'];
    $program = $_POST['program'];
    $semester = $_POST['semester'];

    // Database connection 
    $conn = new mysqli('localhost', 'root', '', 'swiftenroll_connection');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO profiles (username, firstName, middleName, lastName, gender, dob, email, contactNumber, address, city, state, yearLevel, program, semester) 
            VALUES ('$username', '$firstName', '$middleName', '$lastName', '$gender', '$dob', '$email', '$contactNumber', '$address', '$city', '$state', '$yearLevel', '$program', '$semester')";

    if ($conn->query($sql) === TRUE) {

        header("Location: adminStudent.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }


    $conn->close();
}
?>
