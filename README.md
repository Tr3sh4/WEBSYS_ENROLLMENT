# 🎓 Swift Enroll – Online Enrollment System

**Swift Enroll** is a web-based **student enrollment system**. Students can learn about the school, browse courses, apply for admission, manage their profile, and pay online, while admins manage students, courses, and payments from an admin portal.

This project was made at the **Technological Institute of the Philippines – Quezon City**, S.Y. 2024–2025.

---

## ✨ Features

### 🌐 Public Pages
- **Landing Page** – introduction to Swift Enroll
- **Courses** – list of available programs
- **About Us** – the team behind the system
- **Contact Us** – contact form and school details
- **Admission** – online admission form

### 👩‍🎓 Student Portal
- **Student Profile** – view and update personal and family information
- **Payment** – pay enrollment fees online, with a **success page** after payment

### 🛠️ Admin Portal
- **Dashboard** – overview of the system
- **Course Management**
- **Student Management** – **add, edit, and delete** student records
- **Financial Management** – view student payments

---

## 🛠️ Tech Stack

| Category | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript, Bootstrap, Font Awesome |
| Backend | PHP (MySQLi) |
| Database | MySQL |
| Local Server | XAMPP (Apache + MySQL) |

---

## 📂 Project Structure

```
WEBSYS_ENROLLMENT/
├── LandingPage.html      # Home page
├── courses.html          # Courses page
├── AboutUs.html          # About Us page
├── contactus.html        # Contact page
├── Admission.php         # Admission form
├── profile.php           # Student profile
├── payment.html          # Payment page
├── payment.php           # Saves payments to the database
├── success.html          # Payment success page
├── adminDashboard.html   # Admin dashboard
├── adminCourse.html      # Course management
├── adminStudent.php      # Student management (list and add)
├── edit_student.php      # Edit a student
├── insert_student.php    # Add a student
├── delete_student.php    # Delete a student
├── financial.php         # Financial management
├── connect.php           # Database connection
└── *.css                 # Page styles
```

---

## 🚀 How to Run (XAMPP)

1. **Install** [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. **Download the project:** click the green **Code** button, then **Download ZIP**. Unzip it into `C:\xampp\htdocs\`, renamed to **`swiftenroll`**.
3. **Set up the database:** in **phpMyAdmin** (`http://localhost/phpmyadmin`), create a database named **`swiftenroll_connection`** with the **`profiles`** and **`payments`** tables.
4. **Open the website:** go to **`http://localhost/swiftenroll/LandingPage.html`**.
