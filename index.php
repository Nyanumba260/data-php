<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h2 {
            color: #333333;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="number"] {
            padding: 8px;
            margin: 5px 0 10px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #704caf;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>

<h2>Student Form & Age Checker</h2>

<form method="POST">

    Full Name:
    <input type="text" name="fullname">
    <br><br>

    Age:
    <input type="number" name="age">
    <br><br>

    Favourite Course:
    <input type="text" name="course">
    <br><br>

    Enter Marks:
    <input type="number" name="marks">
    <br><br>

    <input type="submit" value="Submit">

</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    // STUDENT FORM OUTPUT
    if (!empty($_POST['fullname']) && !empty($_POST['age']) && !empty($_POST['course'])) {
        $fullname = $_POST['fullname'];
        $age = $_POST['age'];
        $course = $_POST['course'];

        echo "<h3>Student Information</h3>";
        echo "Welcome " . $fullname . "<br>";
        echo "You are " . $age . " years old<br>";
        echo "Your favourite course is " . $course . "<br><br>";
    }

    // AGE CHECKER & GRADING SYSTEM OUTPUT
    if (!empty($_POST['age']) && !empty($_POST['marks'])) {
        $age = $_POST['age'];
        $marks = $_POST['marks'];

        echo "<h3>Age Checker & Grading Results</h3>";

        // AGE CHECK
        if ($age < 18) {
            echo "You are a Minor<br>";
        } elseif ($age > 65) {
            echo "You are too old<br>";
        } else {
            echo "You are an Adult<br>";
        }

        // GRADING SYSTEM
        if ($marks >= 80) {
            echo "Grade A<br>";
        } elseif ($marks >= 70) {
            echo "Grade B<br>";
        } elseif ($marks >= 60) {
            echo "Grade C<br>";
        } elseif ($marks >= 50) {
            echo "Grade D<br>";
        } else {
            echo "Grade F - Fail<br>";
        }

        // DISPLAYING STUDENTS
        $students = array("Wangari", "Ian", "Newton", "Samantha", "Emanuel", "Geoffry", "Gichuki");

        echo "<h3>Student Names</h3>";

        foreach ($students as $student) {
            echo $student . "<br>";
        }
    }
}
?>

</body>
</html>