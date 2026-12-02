<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Portal</title>
    <link rel="stylesheet" href="financial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        <a href="adminFinancial.php"><i class="fas fa-wallet"></i> Financial</a>
        <div class="logout">
            <a href="javascript:void(0);" onclick="confirmLogout();"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Title Section -->
    <div class="title-container">
        <h1>Financial Management</h1>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-wrapper">
            <div class="container">
                <!-- Search Bar -->
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Search..." onkeyup="searchTable()">
                    <button onclick="searchTable()">Search</button>
                </div>

                <!-- Financial Data Table -->
                <div class="table-container">
                    <table class="table" id="Table">
                        <thead>
                            <tr>
                                <th>Id#</th>
                                <th>Fullname</th>
                                <th>Program</th>
                                <th>Semester</th>
                                <th>Year Level</th>
                                <th>Email Address</th>
                                <th>Tuition Fee</th>
                                <th>Discount Method</th>
                                <th>Discount Applied</th>
                                <th>Tuition After Discount</th>
                                <th>Prelim Payment</th>
                                <th>Midterm Payment</th>
                                <th>Finals Payment</th>
                                <th>Payment Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Database connection
                            $servername = "localhost";
                            $username = "root"; // default XAMPP MySQL username
                            $password = ""; // default XAMPP MySQL password
                            $database = "swiftenroll_connection";

                            // Create connection
                            $conn = new mysqli($servername, $username, $password, $database);
                            
                            // Check connection
                            if ($conn->connect_error) {
                                die("Connection failed: " . $conn->connect_error);
                            }

                            // Fetch data from the payments table
                            $sql = "SELECT * FROM payments ORDER BY created_at DESC";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                // Output data for each row
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            <td>" . $row["id"] . "</td>
                                            <td>" . $row["firstName"] . " " . $row["middleName"] . " " . $row["lastName"] . "</td>
                                            <td>" . $row["program"] . "</td>
                                            <td>" . $row["semester"] . "</td>
                                            <td>" . $row["yearLevel"] . "</td>
                                            <td>" . $row["email"] . "</td>
                                            <td>" . $row["tuitionFee"] . "</td>
                                            <td>" . $row["discountMethod"] . "</td>
                                            <td>" . $row["discountApplied"] . "</td>
                                            <td>" . $row["tuitionAfterDiscount"] . "</td>
                                            <td>" . $row["prelimPayment"] . "</td>
                                            <td>" . $row["midtermPayment"] . "</td>
                                            <td>" . $row["finalsPayment"] . "</td>
                                            <td>" . $row["created_at"] . "</td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='14'>No records found.</td></tr>";
                            }

                            // Close connection
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function searchTable() {
            // Implement search functionality here
            const input = document.getElementById("searchInput");
            const filter = input.value.toLowerCase();
            const table = document.getElementById("Table");
            const tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName("td");
                let rowVisible = false;
                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            rowVisible = true;
                            break;
                        }
                    }
                }
                tr[i].style.display = rowVisible ? "" : "none";
            }
        }
    </script>
</body>
</html>
