<?php
include "db.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $sql = "DELETE FROM student WHERE StudID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?message=Student Deleted Successfully");
    } else {
        header("Location: index.php?message=Error Deleting Student");
    }
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
