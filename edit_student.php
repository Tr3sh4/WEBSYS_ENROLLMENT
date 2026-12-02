<?php 

include "connect.php"; 


$id = $_GET['id'];

$username = "";
$password = "";
$firstName = "";
$middleName = "";
$lastName = "";
$email = "";
$contactNumber = "";
$gender = "";
$dob = "";
$address = "";
$city = "";
$state = "";
$zip = "";
$yearLevel = "";
$program = "";
$semester = "";

// Fetch 
$res = mysqli_query($conn, "SELECT * FROM profiles WHERE id = $id");

if ($row = mysqli_fetch_array($res)) {
    $username = $row["username"];
    $password = $row["password"];
    $firstName = $row["firstName"];
    $middleName = $row["middleName"];
    $lastName = $row["lastName"];
    $email = $row["email"];
    $contactNumber = $row["contactNumber"];
    $gender = $row["gender"];
    $dob = $row["dob"];
    $address = $row["address"];
    $city = $row["city"];
    $state = $row["state"];
    $zip = $row["zip"];
    $yearLevel = $row["yearLevel"];
    $program = $row["program"];
    $semester = $row["semester"];
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];
    $firstName = $_POST["firstName"];
    $middleName = $_POST["middleName"];
    $lastName = $_POST["lastName"];
    $email = $_POST["email"];
    $contactNumber = $_POST["contactNumber"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $state = $_POST["state"];
    $zip = $_POST["zip"];
    $yearLevel = $_POST["yearLevel"];
    $program = $_POST["program"];
    $semester = $_POST["semester"];


    $update_sql = "UPDATE profiles SET username = '$username', firstName = '$firstName', lastName = '$lastName', middleName = '$middleName', email = '$email', 
                   contactNumber = '$contactNumber', gender = '$gender', dob = '$dob', address = '$address', 
                   city = '$city', state = '$state', zip = '$zip', yearLevel = '$yearLevel', program = '$program', 
                   semester = '$semester' WHERE id = $id";


    if (mysqli_query($conn, $update_sql)) {

        header("Location: adminStudent.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
<style>
    /* General Styling */
    body {
        background-color: #102060;
        font-family: 'Roboto', sans-serif;
        color: #ffffff;
        margin: 0;
        padding: 0;
    }

    /* Card Styling */
    .card {
        border-radius: 12px;
        background: linear-gradient(to bottom right, #ffffff, #f7f9fc);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        margin: 3rem auto;
        max-width: 900px;
        border: 1px solid #3e4c84;
    }

    .card-body {
        padding: 3rem;
        color: #102060;
    }

    /* Header */
    h2 {
        font-weight: bold;
        color: #3e4c84;
        text-align: center;
        margin-bottom: 2rem;
        text-transform: uppercase;
        font-size: 1.75rem;
    }

    /* Labels */
    .form-label {
        font-weight: 600;
        color: #102060;
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
    }

    /* Input Fields */
    .form-control {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 0.75rem 1rem;
        background-color: #f8f9fa;
        color: #102060;
        font-size: 1rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-control:focus {
        border-color: #ffbf53;
        box-shadow: 0 0 10px rgba(255, 191, 83, 0.5);
    }

    /* Select Styling */
    select.form-control {
        appearance: none;
      
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 12px;
        padding-right: 2rem;
    }

    /* Button Styling */
    .custom-update-btn {
        background-color: #ffbf53;
        color: #102060;
        font-size: 1rem;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        padding: 0.75rem 2rem;
        transition: all 0.3s ease-in-out;
    }

    .custom-update-btn:hover {
        background-color: #e0a942;
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(224, 169, 66, 0.5);
    }

    /* Two-Column Layout */
    .row {
        margin-bottom: 1.5rem;
    }

    .col-md-6 {
        padding: 0 15px;
    }

    /* Centered Button */
    .btn-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }

    /* Placeholder Styling */
    ::placeholder {
        color: #a1a5b7;
    }

    /* Responsive Padding */
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem;
        }
    }
</style>
</head>
<body>
    <section class="bg-image">
        <div class="container">
            <div class="card">
                <div class="card-body p-5">
                    <h2 class="text-center mb-5">Edit Student Details</h2>

                    <form action="" name="form1" method="POST">

                    <!-- Username Password-->
                    <div class="form-outline mb-4">
                            <label class="form-label">Account</label>
                            <div class="account-fields">
                                <input type="text" class="form-control form-control-lg" placeholder="Username" name="username" value="<?php echo $username; ?>" required>
                                <input type="password" class="form-control form-control-lg" placeholder="Password" name="password" value="<?php echo $password; ?>" required>
                            </div>
                        </div>

                        <!-- Name fields -->
                        <div class="form-outline mb-4">
                            <label class="form-label">Full Name</label>
                            <div class="name-fields">
                                <input type="text" class="form-control form-control-lg" placeholder="First name" name="firstName" value="<?php echo $firstName; ?>" required>
                                <input type="text" class="form-control form-control-lg" placeholder="Middle name" name="middleName" value="<?php echo $middleName; ?>" required>
                                <input type="text" class="form-control form-control-lg" placeholder="Last name" name="lastName" value="<?php echo $lastName; ?>" required>
                            </div>
                        </div>

                        <!-- Gender and Date of Birth -->
                        <div class="form-outline mb-4">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control form-control-lg">
                                <option value="Male" <?php echo ($gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($gender == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="form-outline mb-4">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control form-control-lg" name="dob" value="<?php echo $dob; ?>" required>
                        </div>

                        <!-- Email -->
                        <div class="form-outline mb-4">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control form-control-lg" placeholder="Your Email" name="email" value="<?php echo $email; ?>" required>
                        </div>

                        <!-- Contact -->
                        <div class="form-outline mb-4">
                            <label class="form-label">Contact</label>
                            <input type="tel" class="form-control form-control-lg" placeholder="Contact Number" name="contactNumber" value="<?php echo $contactNumber; ?>" required>
                        </div>

                        <!-- Address, City, State, Zip -->
                        <div class="form-outline mb-4">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control form-control-lg" placeholder="Address" name="address" value="<?php echo $address; ?>" required>
                        </div>
                        <div class="form-outline mb-4">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control form-control-lg" placeholder="City" name="city" value="<?php echo $city; ?>" required>
                        </div>
                        <div class="form-outline mb-4">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control form-control-lg" placeholder="State" name="state" value="<?php echo $state; ?>" required>
                        </div>
                        <div class="form-outline mb-4">
                            <label class="form-label">Zip</label>
                            <input type="text" class="form-control form-control-lg" placeholder="Zip" name="zip" value="<?php echo $zip; ?>" required>
                        </div>

                        <!-- Year Level -->
                        <div class="form-outline mb-4">
                            <label class="form-label">Year Level</label>
                            <select name="yearLevel" class="form-control form-control-lg">
                                <option value="1st Year" <?php echo ($yearLevel == '1st Year') ? 'selected' : ''; ?>>1st Year</option>
                                <option value="2nd Year" <?php echo ($yearLevel == '2nd Year') ? 'selected' : ''; ?>>2nd Year</option>
                                <option value="3rd Year" <?php echo ($yearLevel == '3rd Year') ? 'selected' : ''; ?>>3rd Year</option>
                                <option value="4th Year" <?php echo ($yearLevel == '4th Year') ? 'selected' : ''; ?>>4th Year</option>
                            </select>
                        </div>

                        <!-- Program -->
                        <div class="form-outline mb-4">
                            <label class="form-label">Program</label>
                            <select name="program" class="form-control form-control-lg">

                            <optgroup label="College of Computer Studies">
                                <option value="Bachelor of Science in Information Technology" <?php echo ($program == 'Bachelor of Science in Information Technology') ? 'selected' : ''; ?>>Bachelor of Science in Information Technology</option>
                                <option value="Bachelor of Science Computer Science" <?php echo ($program == 'Bachelor of Science in Computer Science') ? 'selected' : ''; ?>>Bachelor of Science Computer Science</option>
                            
                            <optgroup label="College of Engineering and Architecture">
                                <option value="Bachelor of Science in Information Technology" <?php echo ($program == 'Bachelor of Science in Information Technology') ? 'selected' : ''; ?>>Bachelor of Science in Information Technology</option>
                                <option value="Bachelor of Science Computer Science" <?php echo ($program == 'Bachelor of Science in Computer Science') ? 'selected' : ''; ?>>Bachelor of Science Computer Science</option>
                            
                            <optgroup label="College of Fine Arts">
                                <option value="Bachelor of Visual Arts" <?php echo ($program == 'Bachelor of Visual Arts') ? 'selected' : ''; ?>>Bachelor of Visual Arts</option>
                                <option value="Bachelor of Arts in Multimedia Arts" <?php echo ($program == 'Bachelor of Arts in Multimedia Arts') ? 'selected' : ''; ?>>Bachelor of Arts in Multimedia Arts</option>
                            
                            <optgroup label="College of Business Administration">
                                <option value="Bachelor of Science in Hotel and Restaurant Management" <?php echo ($program == 'Bachelor of Science in Hotel and Restaurant Management') ? 'selected' : ''; ?>>Bachelor of Science in Hotel and Restaurant Management</option>
                                <option value="Bachelor of Science in Accountancy" <?php echo ($program == 'Bachelor of Science in Accountancy') ? 'selected' : ''; ?>>Bachelor of Science in Accountancy</option>
                            </select>
                        </div>

                        <!-- Semester -->
                        <div class="form-outline mb-4">
                            <label class="form-label">Semester</label>
                            <select name="semester" class="form-control form-control-lg">
                                <option value="1st Semester (2024-2025)" <?php echo ($semester == '1st Semester (2024-2025)') ? 'selected' : ''; ?>>1st Semester (2024-2025)</option>
                                <option value="2nd Semester (2024-2025)" <?php echo ($semester == '2nd Semester (2024-2025)') ? 'selected' : ''; ?>>2nd Semester (2024-2025)</option>
                            </select>
                        </div>

                        <!-- Update Button -->
                        <button type="submit" class="btn custom-update-btn btn-block">Update</button>

                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
