<?php
// Database connection
$servername = "localhost";
$username = "root"; // default XAMPP MySQL username
$password = ""; // default XAMPP MySQL password
$database = "swiftenroll_connection";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$fullname = $_POST['fullname'];
list($firstName, $middleName, $lastName) = array_pad(explode(" ", $fullname, 3), 3, ''); // Split fullname into first, middle, last
$program = $_POST['program'];
$semester = $_POST['semester'];
$yearLevel = $_POST['year-level'];
$email = $_POST['email'];
$tuitionFee = $_POST['tuition-fee'];
$discountMethod = $_POST['discount-method'];
$discountApplied = $_POST['discount-applied'];
$tuitionAfterDiscount = $_POST['tuition-after-discount'];
$prelimPayment = $_POST['prelim-payment'];
$midtermPayment = $_POST['midterm-payment'];
$finalsPayment = $_POST['finals-payment'];
$termsAgreed = isset($_POST['agree-terms']) ? 1 : 0;
$infoConfirmed = isset($_POST['confirm-info']) ? 1 : 0;

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO payments (firstName, middleName, lastName, program, semester, yearLevel, email, tuitionFee, discountMethod, discountApplied, tuitionAfterDiscount, prelimPayment, midtermPayment, finalsPayment, termsAgreed, infoConfirmed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssissssddddii", 
    $firstName, 
    $middleName, 
    $lastName, 
    $program, 
    $semester, 
    $yearLevel, 
    $email, 
    $tuitionFee, 
    $discountMethod, 
    $discountApplied, 
    $tuitionAfterDiscount, 
    $prelimPayment, 
    $midtermPayment, 
    $finalsPayment, 
    $termsAgreed, 
    $infoConfirmed);

// Execute the statement
if ($stmt->execute()) {
    echo "New record created successfully";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

// Redirect to a success page with the data
$redirect_url = "success.html?fullname=" . urlencode($fullname) .
                "&program=" . urlencode($program) .
                "&semester=" . urlencode($semester) .
                "&yearLevel=" . urlencode($yearLevel) .
                "&email=" . urlencode($email) .
                "&tuitionFee=" . urlencode($tuitionFee) .
                "&discountMethod=" . urlencode($discountMethod) .
                "&discountApplied=" . urlencode($discountApplied) .
                "&tuitionAfterDiscount=" . urlencode($tuitionAfterDiscount) .
                "&prelimPayment=" . urlencode($prelimPayment) .
                "&midtermPayment=" . urlencode($midtermPayment) .
                "&finalsPayment=" . urlencode($finalsPayment);

header("Location: " . $redirect_url);
exit();
?>
