<?php
include 'connect.php';

$records_per_page = 10;

$sql = "SELECT COUNT(*) AS total FROM profiles";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_students = $row['total'];

$total_pages = ceil($total_students / $records_per_page);

$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) {
    $current_page = 1;
} elseif ($current_page > $total_pages) {
    $current_page = $total_pages;
}

$start_from = ($current_page - 1) * $records_per_page;

$sql = "SELECT * FROM profiles LIMIT $start_from, $records_per_page";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
} else {
    $students = [];
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="adminStudent.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   
<style>
        
        body {
            margin: 0;
            padding-left: 220px; 
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
        }
        /* Header styles */
        .logo {
            width: 170px; 
            height: auto;
            margin-bottom: 20px;
        }
        .header {
            display: flex;
            justify-content: flex-end;
            padding: 20px 20px;
            background-color: #161820;
            color: white;
            position: fixed;
            top: 0;
            left: 200px;
            right: 0;
            z-index: 999;
        }
        .container-wrapper {
            padding-top: 80px; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 100px); 
            padding: 10px; 
        }
        .navbar {
            width: 200px;
            height: 100vh;
            background-color: #161820;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding-top: 20px;
            padding-left: 10px;
            z-index: 1000;
        }
        /* Navbar links styling */
        .navbar a {
            color: #fff;
            text-decoration: none;
            margin: 10px 0;
            padding: 10px 20px;
            text-align: left;
            width: 70%;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .container {
      background-color: #ffffff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
    }
    .btn-container {
      display: flex;
      gap: 10px; 
      justify-content: center; 
      margin-top: 10px;
    }
    .btn-container .btn {
      width: 100px;
      height: 40px;
    }

    .btn-container .custom-insert {
      background-color: #3FA2F6; 
      color: white;
      border-color: #3FA2F6;
    }

    .btn-container .custom-update {
      background-color: #FF9800;
      color: white;
      border-color: #FF9800;
    }

    .btn-container .custom-delete {
      background-color: #F44336;
      color: white;
      border-color: #F44336;
    }

    .btn-container .custom-insert:hover {
      background-color: #0F67B1;
      border-color: #0F67B1;
    }

    .btn-container .custom-update:hover {
      background-color: #e68a00;
      border-color: #e68a00;
    }

    .btn-container .custom-delete:hover {
      background-color: #e53935;
      border-color: #e53935;
    }

/* Main Content Styles */
.container {
    background-color: #ffffff;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
    width: 90%; 
    max-width: 1900px; 
    height: auto; 
    overflow-x: auto;
    box-sizing: border-box;
    margin: 0 auto;
    margin-bottom: 50px; 
    transition: transform 0.3s ease; 
}

/* Table styling */
.table {
    width: 100%;
    border-collapse: collapse;
}

.table th, .table td {
    padding: 10px;
    text-align: center;
    border: 1px solid #ccc;
    vertical-align: middle; 
    height: 30px; 
    font-size: 14px;
}


#Table th {
    color: #ffffff;
}

.table th {
    background-color: #123584;
}

/* Hover effect on table rows */
.table tr:hover {
    background-color: #e3f1ff; 
    cursor: pointer; 
}

.table tr {
    transition: background-color 0.3s ease; 
}

.container {
    overflow-x: auto; 
}



        /* Action Buttons Container */
.action-buttons {
    display: flex;
    justify-content: center; 
    gap: 15px; 
    align-items: center; 
    margin-top: 20px; 
}

/* General Button Styling */
.btn {
    padding: 8px 16px; 
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.95rem; 
    font-weight: bold; 
    color: white;
    transition: all 0.3s ease-in-out; 
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
}

/* Edit Button */
.btn-edit {
    background-color: #4CAF50; 
    border: 2px solid #4CAF50; 
}

.btn-edit:hover {
    background-color: #45a049; 
    transform: scale(1.05); 
    box-shadow: 0 6px 10px rgba(69, 160, 73, 0.4); 
}

/* Delete Button */
.btn-delete {
    background-color: #F44336; 
    border: 2px solid #F44336; 
}

.btn-delete:hover {
    background-color: #e53935; 
    transform: scale(1.05); /
    box-shadow: 0 6px 10px rgba(229, 57, 53, 0.4); 
}

/* Button Focus Effect */
.btn:focus {
    outline: none; 
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.2); 
}


.title-container {
    text-align: center;
    margin-bottom: 20px;
    background-color: #161820;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    border: 1px solid #123584;
}

.title-container h1 {
    font-size: 2rem;
    color: #f0f4ff;
    font-weight: 600;
    margin: 0;
}

.search-container {
    margin-bottom: 20px;
    text-align: right;
}

.search-bar {
    display: inline-flex;
    align-items: center;
    background-color: #ffffff;
    border: 1px solid #ccc;
    border-radius: 4px;
    padding: 5px;
    width: 300px;
    box-sizing: border-box;
}

.search-bar i {
    color: #161820;
    margin-right: 8px;
    font-size: 1.2rem;
}

.search-bar input {
    border: none;
    outline: none;
    font-size: 1rem;
    width: 100%;
}


        .pagination {
        margin-top: 20px;
        text-align: center;
        }

        .pagination a {
        padding: 10px 20px;
        margin: 0 5px;
        background-color: #123584;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        }

        .pagination a:hover {
        background-color: #101f3d;
        }

        .prev-btn, .next-btn {
        background-color: #4CAF50;
        }

        .prev-btn:hover, .next-btn:hover {
        background-color: #45a049;
        }

/* Form Container */
.student-form {
    display: grid;
    grid-template-columns: repeat(2, 1fr); 
    gap: 20px; 
    width: 97%;
    max-width: 100%; 
    margin: 0 auto; 
    padding: 10px; 
}

/* Form Group */
.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
}

/* Label Style */
.form-group label {
    font-size: 14px; 
    font-weight: 600;
    margin-bottom: 5px; 
    color: #18478F;
}

/* Input and Select Fields */
.form-group input,
.form-group select {
    padding: 12px; 
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 6px;
    width: 100%;
    box-sizing: border-box;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

/* Hover Effect - Input and Select Fields */
.form-group input:hover,
.form-group select:hover {
    border-color: #0056b3; 
    background-color: #e3f1ff; 
}

/* Focused State */
.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #007BFF; 
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

/* Placeholder Text Color */
.form-group input::placeholder,
.form-group select::placeholder {
    color: #aaa; 
}

/* Responsiveness */
@media (max-width: 768px) {
    .student-form {
        grid-template-columns: 1fr; 
        gap: 15px; 
    }
}


/* Insert button */
.btn.custom-insert {
    background: linear-gradient(145deg, #FFB300, #FFA000); 
    color: black; 
    font-size: 16px; 
    padding: 12px 24px; 
    border: none; 
    border-radius: 25px; 
    cursor: pointer; 
    transition: all 0.3s ease; 
    width: 250px; 
    display: block; 
    margin: 20px auto; 
}

/* Hover effect for the button */
.btn.custom-insert:hover {
    background: linear-gradient(145deg, #FFA000, #FFB300); 
    transform: translateY(-2px); 
}


/* Focus effect to show interaction */
.btn.custom-insert:focus {
    outline: none; 
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); 
}

</style>

</head>
<body>

<!-- Header Section -->
<div class="header">
    <div class="user-info">
        <i class="fas fa-user"></i>
        <span>Hello, Admin</span>
    </div>
</div>

<!-- Navbar Section -->
<div class="navbar">
    <img src="Admin-SwiftEnrollLogo.png" alt="Logo" class="logo">
    <a href="adminDashboard.html"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="adminStudent.html"><i class="fas fa-user-graduate"></i> Student Management</a>
    <a href="adminCourse.html"><i class="fas fa-book"></i> Course</a>
    <a href="adminFinancial.html"><i class="fas fa-wallet"></i> Financial</a>
    
    <div class="logout">
        <a href="javascript:void(0);" onclick="confirmLogout();"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>



<!-- Main Content -->
<div class="main-content">
  <div class="container-wrapper">
    <div class="container">

      <!-- Title Section -->
      <div class="title-container">
        <h1>Student Management</h1>
      </div>

      <div class="search-container">
        <div class="search-bar">
          <i class="fas fa-search"></i>
          <input type="text" id="course-search" placeholder="Search..." onkeyup="searchCourses()">
        </div>
      </div>

      <!-- Table to display student data -->
      <table class="table" id="Table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Student</th>
            <th>Gender</th>
            <th>Date of Birth</th>
            <th>Email</th>
            <th>Contact No.</th>
            <th>Address</th>
            <th>Year Level</th>
            <th>Program</th>
            <th>Semester</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
            <?php
            // Check if students array is not empty
            if (count($students) > 0) {
                foreach ($students as $student) {
                    echo "<tr>";
                    echo "<td>" . $student['id'] . "</td>";
                    echo "<td>" . $student['username'] . "</td>";
                    echo "<td>" . $student['firstName'] . " " . $student['middleName'] . " " . $student['lastName'] . "</td>";
                    echo "<td>" . $student['gender'] . "</td>";
                    echo "<td>" . $student['dob'] . "</td>";
                    echo "<td>" . $student['email'] . "</td>";
                    echo "<td>" . $student['contactNumber'] . "</td>";
                    echo "<td>" . $student['address'] . " " . $student['city'] . ", " . $student['state'] . ", " . $student['zip'] . "</td>";
                    echo "<td>" . $student['yearLevel'] . "</td>";
                    echo "<td>" . $student['program'] . "</td>";
                    echo "<td>" . $student['semester'] . "</td>";
                    echo '<td class="action-buttons">
        <a href="edit_student.php?id=' . $student['id'] . '" class="btn btn-edit">Edit</a>
        <a href="delete_student.php?id=' . $student['id'] . '" class="btn btn-delete">Delete</a>
      </td>';

                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='12'>No students found.</td></tr>";
            }
            ?>
        </tbody>
      </table>


      <!-- Pagination Controls -->
      <div class="pagination">
        <?php if ($current_page > 1): ?>
          <a href="?page=<?php echo $current_page - 1; ?>" class="prev-btn">Prev</a>
        <?php endif; ?>
        <?php if ($current_page < $total_pages): ?>
          <a href="?page=<?php echo $current_page + 1; ?>" class="next-btn">Next</a>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>



<!-- New Student Insert Form -->
<div class="container">
  <div class="title-container">
    <h1>Insert New Students</h1>
  </div>

  <form action="insert_student.php" method="POST" class="student-form">
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
    </div>
    
    <div class="form-group">
        <label for="firstName">First Name</label>
        <input type="text" id="firstName" name="firstName" required>
    </div>
    
    <div class="form-group">
        <label for="middleName">Middle Name</label>
        <input type="text" id="middleName" name="middleName">
    </div>

    <div class="form-group">
        <label for="lastName">Last Name</label>
        <input type="text" id="lastName" name="lastName" required>
    </div>

    <div class="form-group">
        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
    </div>

    <div class="form-group">
        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="dob" required>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
        <label for="contactNumber">Contact No</label>
        <input type="text" id="contactNumber" name="contactNumber" required>
    </div>

    <div class="form-group">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" required>
    </div>

    <div class="form-group">
        <label for="city">City</label>
        <input type="text" id="city" name="city" required>
    </div>

    <div class="form-group">
        <label for="state">State</label>
        <input type="text" id="state" name="state" required>
    </div>

    <div class="form-group">
        <label for="yearLevel">Year Level</label>
        <select id="yearLevel" name="yearLevel" required>
            <option value="" disabled selected>Select year level</option>
            <option value="1st Year">1st Year</option>
            <option value="2nd Year">2nd Year</option>
            <option value="3rd Year">3rd Year</option>
            <option value="4th Year">4th Year</option>
        </select>
    </div>

    <div class="form-group">
        <label for="program">Program</label>
        <select id="program" name="program" required>
            <option value="" disabled selected>Select program</option>
            <optgroup label="College of Computer Studies">
                                <option value="Bachelor of Science in Information Technology">Bachelor of Science in Information Technology</option>
                                <option value="Bachelor of Science Computer Science">Bachelor of Science in Computer Science</option>
                            </optgroup>
                            <!-- College of Engineering and Architecture -->
                            <optgroup label="College of Engineering and Architecture">
                                <option value="Bachelor of Science in Mechanical Engineering">Bachelor of Science in Mechanical Engineering</option>
                                <option value="Bachelor of Science in Architecture">Bachelor of Science in Architecture</option>
                            </optgroup>
                            <!-- College of Fine Arts -->
                            <optgroup label="College of Fine Arts">
                                <option value="Bachelor of Visual Arts">Bachelor of Visual Arts</option>
                                <option value="Bachelor of Arts in Multimedia Arts">Bachelor of Arts in Multimedia Arts</option>
                            </optgroup>
                            <!-- College of Business Administration -->
                            <optgroup label="College of Business Administration">
                                <option value="Bachelor of Science in Hotel and Restaurant Management">Bachelor of Science in Hotel and Restaurant Management</option>
                                <option value="Bachelor of Science in Accountancy">Bachelor of Science in Accountancy</option>
                            </optgroup>
        </select>
    </div>

    <div class="form-group">
        <label for="semester">Semester</label>
        <select id="semester" name="semester" required>
            <option value="" disabled selected>Select semester</option>
            <option value="1st Semester (2024-2025)">1st Semester (2024-2025)</option>
            <option value="2nd Semester (2024-2025)">2nd Semester (2024-2025)</option>
        </select>
    </div>

<!-- Submit button -->
<div class="btn-container">
        <button type="submit" name="insert" class="btn custom-insert">Insert</button>
    </div>
</form>


</div>




<script>
// Search Function
function searchCourses() {
    const input = document.getElementById("course-search").value.toLowerCase();
    const table = document.getElementById("Table");
    const rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) { 
        const cells = rows[i].getElementsByTagName("td");
        let matchFound = false;

        for (let j = 0; j < cells.length; j++) {
            const cellValue = cells[j].textContent || cells[j].innerText;
            if (cellValue.toLowerCase().includes(input)) {
                matchFound = true;
                break;
            }
        }

        rows[i].style.display = matchFound ? "" : "none";
    }
}
</script>

<script>
// Logout function
function confirmLogout() {
    var result = confirm("Are you sure you want to logout?");
    if (result) {
        window.location.href = 'LandingPage.html';
    } else {
        return false;
    }
}
</script>

</body>
</html>
