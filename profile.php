<?php
// Start the session
session_start();

// Redirect to login page if the user is not logged in
if (!isset($_SESSION['firstName'])) {
    header("Location: login.php");
    exit();
}

// Retrieve user data from the session
$firstName = $_SESSION['firstName'];
$middleName = $_SESSION['middleName'];
$lastName = $_SESSION['lastName'];
$gender = $_SESSION['gender'];
$dob = $_SESSION['dob'];
$age = $_SESSION['age'];
$contactNumber = $_SESSION['contactNumber'];
$email = $_SESSION['email'];
$address = $_SESSION['address'];
$city = $_SESSION['city'];
$province = $_SESSION['province'];
$zip = $_SESSION['zip'];
$yearLevel = $_SESSION['yearLevel'];
$program = $_SESSION['program'];
$semester = $_SESSION['semester'];
$motherName = $_SESSION['motherName'];
$motherOccupation = $_SESSION['motherOccupation'];
$motherContact = $_SESSION['motherContact'];
$fatherName = $_SESSION['fatherName'];
$fatherOccupation = $_SESSION['fatherOccupation'];
$fatherContact = $_SESSION['fatherContact'];
$guardianName = $_SESSION['guardianName'];
$relationToStudent = $_SESSION['relationToStudent'];
$guardianContact = $_SESSION['guardianContact'];


session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login_form.html");
    exit();
}

echo "Welcome, " . htmlspecialchars($_SESSION['username']) . "!";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- For Icons -->
</head>
<body>


<!-- Header Section with User Name -->
<div class="header">
    <div class="user-info">
        <i class="fas fa-user"></i>
        <span>Hello, <?php echo htmlspecialchars($firstName . ' ' . $middleName . ' ' . $lastName); ?></span>
    </div>
</div>

<!-- Navbar Section -->
<div class="navbar">
    <img src="SwiftEnrollLogo.png" alt="Logo" class="logo">
    <a href="dashboard.html"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="maincourses.html"><i class="fas fa-book-open"></i> Courses</a>
    <a href="payment.html"><i class="fas fa-credit-card"></i> Payment</a>
    <a href="profile.php"><i class="fas fa-user-circle"></i> User Profile</a>
    <div class="logout">

        <a href="javascript:void(0);" onclick="confirmLogout();"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>



<!-- Profile Section -->
<div class="profile-section">
    <!-- Profile Header -->
    <div class="profile-header">
    <img src="profile.png" alt="Student Photo" class="profile-pic">
    <div>
        <h2><?php echo htmlspecialchars($firstName . ' ' . $middleName . ' ' . $lastName); ?></h2> <!-- Display full name -->
        <p><?php echo htmlspecialchars($yearLevel); ?> </p> <!-- Display year level -->
        <p><?php echo htmlspecialchars($program); ?> </p> <!-- Display year level -->
    </div>
    <button class="edit-button" onclick="showEditForm()"><i class="fas fa-user-edit"></i> Edit Profile</button>
</div>




    <!-- Personal Information -->
    <div class="profile-info">
        <h3>Personal Details</h3>
        <div class="personal-info-container">
            <div class="personal-info">


                <p><strong>Date of Birth</strong> <?php echo htmlspecialchars($dob); ?></p>
                <p><strong>Gender</strong> <?php echo htmlspecialchars($gender); ?></p>
                <p><strong>Age</strong> <?php echo htmlspecialchars($age) . ' years old'; ?></p>
                
               
        </div>


            <div class="personal-info">
            
            <p><strong>Address</strong> 
            <?php 
                echo htmlspecialchars($address) . ', ' . 
                    htmlspecialchars($city) . ', ' . 
                    htmlspecialchars($province) . ' ' . 
                    htmlspecialchars($zip); 
            ?>
            <p><strong>Email</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Contact Number</strong> <?php echo htmlspecialchars($contactNumber); ?></p>
    </p>

            </div>
        </div>
    </div>


<!-- Academic Information -->
<div class="profile-info">
    <h3>Academic Information</h3>
    <div class="academic-details">
        <p><strong>Enrolled Program</strong> <?php echo htmlspecialchars($program); ?></p>
        <p><strong>Year Level</strong> <?php echo htmlspecialchars($yearLevel); ?></p>
        <p><strong>Semester</strong> <?php echo htmlspecialchars($semester); ?></p>
    </div>
</div>



<!-- Parents Information -->
<div class="profile-info">
    <h3>Parents / Guardian Information</h3>
    <div class="parents-container">
        <div class="parent-info">
            <p><strong>Mother</strong> <?php echo htmlspecialchars($motherName); ?></p>
            <p><strong>Occupation</strong> <?php echo htmlspecialchars($motherOccupation); ?></p>
            <p><strong>Contact</strong> <?php echo htmlspecialchars($motherContact); ?></p>
        </div>


        <div class="parent-info">
            <p><strong>Father</strong> <?php echo htmlspecialchars($fatherName); ?></p>
            <p><strong>Occupation</strong> <?php echo htmlspecialchars($fatherOccupation); ?></p>
            <p><strong>Contact</strong> <?php echo htmlspecialchars($fatherContact); ?></p>
        </div>


        <div class="parent-info">
            <p><strong>Guardian</strong> <?php echo htmlspecialchars($guardianName); ?></p>
            <p><strong>Relation</strong> <?php echo htmlspecialchars($relationToStudent); ?></p>
            <p><strong>Emergency Contact</strong> <?php echo htmlspecialchars($guardianContact); ?></p>
        </div>
    </div>
</div>


</div> <!-- End of profile-section -->


<!-- Edit Profile Modal -->
<div class="edit-profile-modal" id="editProfileModal">
    <div class="modal-content">
        <span class="close" onclick="closeEditForm()">&times;</span>
        <h2>Edit Profile</h2>
        <form id="editProfileForm" action="connect.php" method="POST">


<!-- Full Name Section -->
<label for="firstName">First Name:</label>
<input type="text" id="firstName" name="firstName" value="<?php echo htmlspecialchars($firstName); ?>" required><br>


<label for="middleName">Middle Name:</label>
<input type="text" id="middleName" name="middleName" value="<?php echo htmlspecialchars($middleName); ?>" required><br>


<label for="lastName">Last Name:</label>
<input type="text" id="lastName" name="lastName" value="<?php echo htmlspecialchars($lastName); ?>" required><br>


<!-- Personal Info Section -->
<label for="email">Email:</label>
<input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br>


<label for="contactNumber">Contact Number:</label>
<input type="tel" id="contactNumber" name="contactNumber" value="<?php echo htmlspecialchars($contactNumber); ?>" required><br>


<label for="address">Street Address:</label>
<input type="text" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>" required><br>


<label for="city">City:</label>
<input type="text" id="city" name="city" value="<?php echo htmlspecialchars($city); ?>" required><br>


<label for="province">State:</label>
<input type="text" id="province" name="province" value="<?php echo htmlspecialchars($province); ?>" required><br>


<label for="zip">ZIP Code:</label>
<input type="text" id="zip" name="zip" value="<?php echo htmlspecialchars($zip); ?>" required><br>


<label for="dob">Date of Birth:</label>
<input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>" required><br>

<label for="age">Age:</label>
<input type="text" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>" required><br>


<label for="gender">Gender:</label>
<select id="gender" name="gender">
    <option value="Female" <?php if($gender == 'Female') echo 'selected'; ?>>Female</option>
    <option value="Male" <?php if($gender == 'Male') echo 'selected'; ?>>Male</option>
</select><br>


<!-- Academic Info Section -->
<h3>Academic Information</h3>
<label for="program">Enrolled Program:</label>
<select id="program" name="program" required>
   
    <optgroup label="Computer Studies">
        <option value="Bachelor of Science in Information Technology" <?php if($program == 'Bachelor of Science in Information Technology') echo 'selected'; ?>>Bachelor of Science in Information Technology</option>
        <option value="Bachelor of Science in Computer Science" <?php if($program == 'Bachelor of Science in Computer Science') echo 'selected'; ?>>Bachelor of Science in Computer Science</option>
    </optgroup>
    <optgroup label="Engineering & Architecture">
        <option value="Bachelor of Science in Mechanical Engineering" <?php if($program == 'Bachelor of Science in Mechanical Engineering') echo 'selected'; ?>>Bachelor of Science in Mechanical Engineering</option>
        <option value="Bachelor of Science in Architecture" <?php if($program == 'Bachelor of Science in Architecture') echo 'selected'; ?>>Bachelor of Science in Architecture</option>
    </optgroup>
    <optgroup label="Fine Arts">
        <option value="Bachelor of Visual Arts" <?php if($program == 'Bachelor of Visual Arts') echo 'selected'; ?>>Bachelor of Visual Arts</option>
        <option value="Bachelor of Arts in Multimedia Arts" <?php if($program == 'Bachelor of Arts in Multimedia Arts') echo 'selected'; ?>>Bachelor of Arts in Multimedia Arts</option>
    </optgroup>
    <optgroup label="Business Administration">
        <option value="Bachelor of Science in Hotel and Restaurant Management" <?php if($program == 'Bachelor of Science in Hotel and Restaurant Management') echo 'selected'; ?>>Bachelor of Science in Hotel and Restaurant Management</option>
        <option value="Bachelor of Science in Accountancy" <?php if($program == 'Bachelor of Science in Accountancy') echo 'selected'; ?>>Bachelor of Science in Accountancy</option>
    </optgroup>
</select><br>


<label for="$yearLevel">Year Level:</label>
<select id="$yearLevel" name="yearLevel" required>
    <option value="1st Year" <?php if($yearLevel == '1st Year') echo 'selected'; ?>>1st Year</option>
    <option value="2nd Year" <?php if($yearLevel == '2nd Year') echo 'selected'; ?>>2nd Year</option>
    <option value="3rd Year" <?php if($yearLevel == '3rd Year') echo 'selected'; ?>>3rd Year</option>
    <option value="4th Year" <?php if($yearLevel == '4th Year') echo 'selected'; ?>>4th Year</option>
</select><br>


<label for="semester">Semester:</label>
<select id="semester" name="semester" required>
    <option value="1st Semester (2024-2025)" <?php if($semester == '1st Semester (2024-2025)') echo 'selected'; ?>>1st Semester (2024-2025)</option>
    <option value="2nd Semester (2024-2025)" <?php if($semester == '2nd Semester (2024-2025)') echo 'selected'; ?>>2nd Semester (2024-2025)</option>
</select><br>


<!-- Parents Info Section -->
<h3>Parents' Information</h3>


<label for="motherName">Mother's Name:</label>
<input type="text" id="motherName" name="motherName" value="<?php echo htmlspecialchars($motherName); ?>" required><br>


<label for="motherOccupation">Mother's Occupation:</label>
<input type="text" id="motherOccupation" name="motherOccupation" value="<?php echo htmlspecialchars($motherOccupation); ?>" required><br>


<label for="motherContact">Mother's Contact:</label>
<input type="text" id="motherContact" name="motherContact" value="<?php echo htmlspecialchars($motherContact); ?>" required><br>


<label for="fatherName">Father's Name:</label>
<input type="text" id="fatherName" name="fatherName" value="<?php echo htmlspecialchars($fatherName); ?>" required><br>


<label for="fatherOccupation">Father's Occupation:</label>
<input type="text" id="fatherOccupation" name="fatherOccupation" value="<?php echo htmlspecialchars($fatherOccupation); ?>" required><br>


<label for="fatherContact">Father's Contact:</label>
<input type="text" id="fatherContact" name="fatherContact" value="<?php echo htmlspecialchars($fatherContact); ?>" required><br>


<label for="guardianName">Guardian's Name:</label>
<input type="text" id="guardianName" name="guardianName" value="<?php echo htmlspecialchars($guardianName); ?>" required><br>


<label for="relationToStudent">Relation to Student:</label>
<input type="text" id="relationToStudent" name="relationToStudent" value="<?php echo htmlspecialchars($relationToStudent); ?>" required><br>


<label for="guardianContact">Emergency Contact:</label>
<input type="text" id="guardianContact" name="guardianContact" value="<?php echo htmlspecialchars($guardianContact); ?>" required><br>


            <button type="submit">Save Changes</button>
        </form>
    </div>
</div>


<script>
    // Show the edit profile form
    function showEditForm() {
        document.getElementById("editProfileModal").style.display = "block";
    }

    // Close the edit profile form
    function closeEditForm() {
        document.getElementById("editProfileModal").style.display = "none";
    }
</script>

<script>//logout
function confirmLogout() {
    // Show the confirmation dialog
    var result = confirm("Are you sure you want to logout?");
    
    if (result) {
        // If "Yes", redirect to logout page or clear session
        window.location.href = 'LandingPage.html';  
    } else {
        // If "Cancel", do nothing (just stay on the current page)
        return false;
    }
}
</script>


</body>
</html>
