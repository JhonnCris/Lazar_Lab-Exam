<?php
include "db.php";
$message = "";

if(isset($_POST["Submit"])){
    $schoolid = $_POST["schoolid"];
    $name = $_POST["studname"];
    $email = $_POST["studemail"];
    $course = $_POST["studcourse"];

    if ($schoolid == "" || $name == "" || $email == "" || $course == "") {
        $message = "Please fill in all fields.";
    } else {
        $sql = "INSERT INTO student ( schoolid, studname, studemail, studcourse) VALUES ('$schoolid', '$name', '$email', '$course')";
        if (mysqli_query($conn, $sql)) {
            $message = "Student added successfully.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
        header("location: index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Record</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Records</h2>
    <form method ="post">
        <label>Student ID</label><br>
        <input type="number" name = "schoolid"><br>
        <label>Student name:</label><br>
        <input type="text" name = "studname"><br>
        <label>Student email:</label><br>
        <input type="text" name = "studemail"><br>
        <label>Student course:</label><br>
        <input type="text" name = "studcourse"><br><br>
        <input type="submit" name = "Submit" value = "Add student">
        <button type="button" onclick="window.history.back()">Back</button>
    </form>
</body>
</html>