<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$count_query = mysqli_query($conn, "SELECT COUNT(*) as total_students FROM student");
$student_count = mysqli_fetch_assoc($count_query)["total_students"];
$result = mysqli_query($conn, "SELECT * FROM student"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Record</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Student Record</h2>
    <ul>
        <li>Total students: <?php echo $student_count; ?></li>
    </ul>
    <p>Welcome, <?php echo $_SESSION['username']; ?>! | <a href="logout.php">Logout</a></p>


    <table border="1">
        <tr>
            <th>ID</th> 
            <th>School ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>
        <?php while($me = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $me['StudID']; ?></td>
            <td><?php echo $me['schoolid']; ?></td>
            <td><?php echo $me['studname']; ?></td>
            <td><?php echo $me['studemail']; ?></td>
            <td><?php echo $me['studcourse']; ?></td>
            <td>
                <a href="Edit_student.php?id=<?php echo $me['StudID']; ?>">Edit</a>
                <a href="delete_student.php?id=<?php echo $me['StudID']; ?>" 
                class="delete-link" 
                onclick="return confirm('Are you sure?');">Delete</a>


            </td>
        </tr>
        <?php } ?>
    </table>

    <p>
        <a href="Add_student.php">Add student</a> | 
    </p>
</body>
</html>
