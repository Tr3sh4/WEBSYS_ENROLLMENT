<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Form | Swift Enroll</title>
    <link rel="stylesheet" href="admission.css">
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <img src="SwiftEnrollLogo.png" alt="Logo" class="navbar-logo">
        <div class="nav-links">
            <a href="LandingPage.html">Home</a>
            <a href="courses.html">Courses</a>
            <a href="AboutUs.html">About</a>
            <a href="contactus.html">Contact</a>
            <a href="Admission.php">Admission</a>
        </div>
        <div class="auth-buttons">
    <button class="login-btn" onclick="window.location.href='login.html';">Log In</button>
</div>

    </nav>

    <body>

        <header>
            <h1>Admission</h1>
            <p>Begin your journey with us and explore endless opportunities. We’re here to guide you every step of the way.</p>
        </header>

        <div class="container mt-5">
            <header class="form-header">Admission Form</header> <!-- Header moved here -->
            <form action="connect.php" method="post">

                <!-- Step 1: Personal Information -->
                <div class="form-step active">
                    <h2>Step 1: Personal Information</h2>
                    <!-- First, Middle, Last Name -->
                    <div class="form-group-container">
                        <div class="form-group">
                            <label for="firstName">First Name</label>
                            <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Enter first name" required>
                        </div>
                        <div class="form-group">
                            <label for="middleName">Middle Name</label>
                            <input type="text" class="form-control" id="middleName" name="middleName" placeholder="Enter middle name" required>
                        </div>
                        <div class="form-group">
                            <label for="lastName">Last Name</label>
                            <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Enter last name" required>
                        </div>
                    </div>

                    <!-- Gender and Date of Birth -->
                    <div class="form-group-container">
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select class="form-control" id="gender" name="gender" required>
                                <option value="" disabled selected>Select your gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <input type="date" class="form-control" id="dob" name="dob" required>
                        </div>
                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="text" class="form-control" id="age" name="age" placeholder="Enter age" required>
                        </div>
                    </div>

                    <!-- Contact Number and Email Address -->
                    <div class="form-group-container">
                        <div class="form-group">
                            <label for="contactNumber">Contact Number</label>
                            <input type="tel" class="form-control" id="contactNumber" name="contactNumber" placeholder="Enter contact number" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" required>
                        </div>
                    </div>

                    <!-- Street Address -->
                    <div class="form-group">
                        <label for="address">Street Address</label>
                        <textarea class="form-control" id="address" name="address" rows="1" placeholder="Enter home address" required></textarea>
                    </div>

                    <!-- City and State -->
                    <div class="form-group-container small-gap">
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" class="form-control" id="city" name="city" placeholder="Enter city" required>
                        </div>
                        <div class="form-group">
                            <label for="state">State</label>
                            <input type="text" class="form-control" id="state" name="state" placeholder="Enter state" required>
                        </div>
                    </div>

                    <!-- Zip Code -->
                    <div class="form-group">
                        <label for="zip">Zip Code</label>
                        <input type="text" class="form-control" id="zip" name="zip" placeholder="Enter zip code" required>
                    </div>

                    <div class="text-right">
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </div>


   
                <!-- Step 2: Parents/Guardian Information -->
                <div class="form-step">
                    <h2>Step 2: Parents/Guardian Information</h2>
                    <!-- Mother's Information -->
                    <div class="form-group-container">
                        <div class="form-group">
                            <label for="motherName">Mother's Name</label>
                            <input type="text" class="form-control" id="motherName" name="motherName" placeholder="Enter mother's name" required>
                        </div>

                        <div class="form-group">
                            <label for="motherOccupation">Occupation</label>
                            <input type="text" class="form-control" id="motherOccupation" name="motherOccupation" placeholder="Enter mother's occupation" required>
                        </div>

                        <div class="form-group">
                            <label for="motherContact">Contact Number</label>
                            <input type="tel" class="form-control" id="motherContact" name="motherContact" placeholder="Enter mother's contact number" required>
                        </div>
                       
                    </div>

                    <!-- Father's Information -->
                    <div class="form-group-container">
                        <div class="form-group">
                            <label for="fatherName">Father's Name</label>
                            <input type="text" class="form-control" id="fatherName" name="fatherName" placeholder="Enter father's name" required>
                        </div>
                       
                        <div class="form-group">
                            <label for="fatherOccupation">Occupation</label>
                            <input type="text" class="form-control" id="fatherOccupation" name="fatherOccupation" placeholder="Enter father's occupation" required>
                        </div>

                        <div class="form-group">
                            <label for="fatherContact">Contact Number</label>
                            <input type="tel" class="form-control" id="fatherContact" name="fatherContact" placeholder="Enter father's contact number" required>
                        </div>
                    </div>

                    <!-- Guardian's Information -->
                    <div class="form-group-container">
                        <div class="form-group">
                            <label for="guardianName">Guardian's Name</label>
                            <input type="text" class="form-control" id="guardianName" name="guardianName" placeholder="Enter guardian's name">
                        </div>
                        <div class="form-group">
                            <label for="relationToStudent">Relationship</label>
                            <input type="text" class="form-control" id="relationToStudent" name="relationToStudent" placeholder="Enter relation to student">
                        </div>
                        <div class="form-group">
                            <label for="guardianContact">Emergency Contact</label>
                            <input type="tel" class="form-control" id="guardianContact" name="guardianContact" placeholder="Enter emergency number">
                        </div>
                    </div>

                    <!-- Navigation buttons -->
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary back-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </div>

   
                <!-- Step 3: Educational Information -->
                <div class="form-step" id="step3">
                    <h2>Step 3: Educational Information</h2>
                    <div class="form-group">
                        <label for="yearLevel">Year Level</label>
                        <select class="form-control" id="yearLevel" name="yearLevel" required>
                            <option value="" disabled selected>Select year level</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="program">Program Applying For</label>
                        <select class="form-control" id="program" name="program" required>
                            <!-- College of Computer Studies -->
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
                        <select class="form-control" id="semester" name="semester" required>
                            <option value="" disabled selected>Select semester</option>
                            <option value="1st Semester (2024-2025)">1st Semester (2024-2025)</option>
                            <option value="2nd Semester (2024-2025)">2nd Semester (2024-2025)</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary back-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </div>

                <!-- Step 4: Register Your Account (Username and Password) -->
                <div class="form-step" id="step4">
                    <h2>Step 4: Create Your SwiftEnroll Account</h2>

                    <!-- Username Input -->
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Create your username" required>
                    </div>

                    <!-- Password Input -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Create your password" required>
                    </div>

                    <!-- Confirm Password Input -->
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary back-btn">Back</button>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </div>

            </form>
        </div>
   
        <!-- JavaScript -->
        <script>
            const steps = document.querySelectorAll('.form-step');
            const nextBtns = document.querySelectorAll('.next-btn');
            const backBtns = document.querySelectorAll('.back-btn');
            let currentStep = 0;
   
            nextBtns.forEach(button => {
                button.addEventListener('click', () => {
                    steps[currentStep].classList.remove('active');
                    currentStep++;
                    steps[currentStep].classList.add('active');
                });
            });
   
            backBtns.forEach(button => {
                button.addEventListener('click', () => {
                    steps[currentStep].classList.remove('active');
                    currentStep--;
                    steps[currentStep].classList.add('active');
                });
            });
        </script>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        <!-- Logo and description -->
        <div class="footer-logo">
            <img src="SwiftEnrollLogo.png" alt="Swift Enroll Logo">
            <p>Your Swift Path to Education, Begins Here!<br>Make your enrollment process fast, simple, and efficient.</p>
        </div>

        <!-- Menu -->
        <div class="footer-links">
            <h4>MENU</h4>
            <ul>
                <li><a href="LandingPage.html">Home</a></li>
                <li><a href="#">Courses</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">Admission</a></li>
            </ul>
        </div>

        <!-- Contact info -->
        <div class="footer-contact">
            <h4>CONTACT US</h4>
            <p>Email: info@swiftenroll.com</p>
            <p>Phone: +1 (123) 456-7890</p>
            <p>Address: 123 Swift Street, Learning City, Education State</p>
        </div>

        <!-- Social media links -->
        <div class="footer-social">
            <h4>FOLLOW US</h4>
            <div class="social-icons">
                <a href="#"><img src="facebook-icon.png" alt="Facebook"></a>
                <a href="#"><img src="twitter-icon.png" alt="Twitter"></a>
                <a href="#"><img src="instagram-icon.png" alt="Instagram"></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2024 Swift Enroll. All rights reserved.</p>
    </div>
</footer>

    <!-- Bootstrap and jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
