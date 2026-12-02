<?php
// Database connection variables
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "swiftenroll_connection";

// Create connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted (for both insert and edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Use isset() to prevent warnings if a key doesn't exist in $_POST
    $id = isset($_POST['id']) ? $_POST['id'] : null;
    $firstName = isset($_POST['firstName']) ? $_POST['firstName'] : '';
    $middleName = isset($_POST['middleName']) ? $_POST['middleName'] : '';
    $lastName = isset($_POST['lastName']) ? $_POST['lastName'] : '';
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $dob = isset($_POST['dob']) ? $_POST['dob'] : '';
    $age = isset($_POST['age']) ? $_POST['age'] : '';
    $contactNumber = isset($_POST['contactNumber']) ? $_POST['contactNumber'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $city = isset($_POST['city']) ? $_POST['city'] : '';
    $state = isset($_POST['state']) ? $_POST['state'] : '';
    $zip = isset($_POST['zip']) ? $_POST['zip'] : '';
    $motherName = isset($_POST['motherName']) ? $_POST['motherName'] : '';
    $motherOccupation = isset($_POST['motherOccupation']) ? $_POST['motherOccupation'] : '';
    $motherContact = isset($_POST['motherContact']) ? $_POST['motherContact'] : '';
    $fatherName = isset($_POST['fatherName']) ? $_POST['fatherName'] : '';
    $fatherOccupation = isset($_POST['fatherOccupation']) ? $_POST['fatherOccupation'] : '';
    $fatherContact = isset($_POST['fatherContact']) ? $_POST['fatherContact'] : '';
    $guardianName = isset($_POST['guardianName']) ? $_POST['guardianName'] : '';
    $relationToStudent = isset($_POST['relationToStudent']) ? $_POST['relationToStudent'] : '';
    $guardianContact = isset($_POST['guardianContact']) ? $_POST['guardianContact'] : '';
    $yearLevel = isset($_POST['yearLevel']) ? $_POST['yearLevel'] : '';
    $program = isset($_POST['program']) ? $_POST['program'] : '';
    $semester = isset($_POST['semester']) ? $_POST['semester'] : '';
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : '';

    // SQL to update data in the profiles table
    $sql = "UPDATE profiles SET 
            firstName = ?, middleName = ?, lastName = ?, gender = ?, dob = ?, age = ?, contactNumber = ?, 
            email = ?, address = ?, city = ?, state = ?, zip = ?, motherName = ?, motherOccupation = ?, 
            motherContact = ?, fatherName = ?, fatherOccupation = ?, fatherContact = ?, guardianName = ?, 
            relationToStudent = ?, guardianContact = ?, yearLevel = ?, program = ?, semester = ?, 
            username = ?, password = ? WHERE id = ?";

    // Prepare and bind parameters
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssssssssssssssssi", 
        $firstName, $middleName, $lastName, $gender, $dob, $age, $contactNumber, $email, $address, 
        $city, $state, $zip, $motherName, $motherOccupation, $motherContact, $fatherName, $fatherOccupation, 
        $fatherContact, $guardianName, $relationToStudent, $guardianContact, $yearLevel, $program, $semester, 
        $username, $password, $id);  
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Student details updated successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
