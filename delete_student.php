<?php
include 'connect.php';

if (isset($_GET['id'])) {
    $student_id = $_GET['id'];


    $sql = "DELETE FROM profiles WHERE id = ?";


    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $student_id); 
        $stmt->execute(); 

        if ($stmt->affected_rows > 0) {

            header("Location: adminStudent.php?message=Student%20deleted%20successfully");
        } else {

            header("Location: adminStudent.php?message=Error%20deleting%20student");
        }


        $stmt->close();
    } else {

        header("Location: adminStudent.php?message=Database%20error");
    }
} else {

    header("Location: adminStudent.php?message=No%20student%20ID%20provided");
}


$conn->close();
?>
