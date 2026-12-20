<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admission - Rajeev institution of technology </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🎓 Rajeev institution of technology</h1>
    <p>Online Admission Portal</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="courses.php">Courses</a>
    <a class="active" href="admission.php">Admission</a>
    <a href="contact.php">Contact</a>
</nav>

<div class="content">

    <h2>Student Registration Form</h2>

    <form action="register.php" method="POST">

        <label>Student Name</label>
        <input type="text" name="student_name"
        placeholder="Enter your name" required>

        <label>Email Address</label>
        <input type="email" name="email"
        placeholder="Enter your email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
        placeholder="Enter 10 digit phone number"
        pattern="[0-9]{10}" maxlength="10" required>

        <label>Select Course</label>
        <select name="course" required>
            <option value="">Choose Course</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Electronics">Electronics</option>
            <option value="Information Science">Information Science</option>
            <option value="BBA">BBA</option>
        </select>

        <label>Qualification</label>
        <select name="qualification" required>
            <option value="">Choose Qualification</option>
            <option value="PUC">PUC</option>
            <option value="Diploma">Diploma</option>
            <option value="12th">12th Standard</option>
        </select>

        <button type="submit">Submit Registration</button>

    </form>

</div>

<footer>
    <p>© 2026 Rajeev institution of technology</p>
</footer>

<script src="script.js"></script>
</body>
</html>