<?php
include "db.php";
$message = "";

if (!isset($_GET["id"])) {
    die("No student ID provided.");
}
$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST["Edit"])) {
        $schoolid = $_POST["schoolid"];
        $studentname = $_POST["studname"];
        $studemail = $_POST["studemail"];
        $studcourse = $_POST["studcourse"]; 

        if ($schoolid == "" || $studentname == "" || $studemail == "" || $studcourse == "") {
            $message = "Please fill in all fields.";
        } else {
            $sql = "UPDATE student SET schoolid = ?, studname = ?, studemail = ?, studcourse = ? WHERE StudID = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi", $schoolid, $studentname, $studemail, $studcourse, $id);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?message=Student Updated Successfully");
                exit();
            } else {
                $message = "Error updating: " . mysqli_error($conn);
            }
        }
    }

    
}

$sql = "SELECT * FROM student WHERE StudID = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Student Information</h2>
    <?php if($message) echo "<p style='color:red;'>$message</p>"; ?>
    
    <form method="post">
        <label>Student ID:</label>
        <input type="text" value="<?php echo $student['StudID']; ?>" readonly><br><br>
        <label>School ID:</label>
        <input type="number" name="schoolid" value="<?php echo $student['schoolid']; ?>" required><br><br>
        <label>Name:</label>
        <input type="text" name="studname" value="<?php echo $student['studname']; ?>" required><br><br>

        <label>Email:</label>
        <input type="email" name="studemail" value="<?php echo $student['studemail']; ?>" required><br><br>

        <label>Course:</label>
        <input type="text" name="studcourse" value="<?php echo $student['studcourse']; ?>" required><br><br>

        <input type="submit" name="Edit" value="Update Student">
        <button type="button" onclick="window.location.href='index.php'">Cancel</button>
    </form>
</body>
</html>
