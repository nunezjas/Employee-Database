<?php
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emp_no = $_POST['emp_no'];
    $new_title = $_POST['new_title'];

   
    $update_query = 'UPDATE titles SET title = :title WHERE emp_no = :emp_no';
    $statement = $conn->prepare($update_query);
    $statement->bindValue(':title', $new_title);
    $statement->bindValue(':emp_no', $emp_no);
    $statement->execute();
    $statement->closeCursor();

    // display/update number of employees
    $update_query = "UPDATE titles SET title = :title WHERE emp_no = :emp_no";
    $statement = $conn->prepare($update_query);
    $statement->bindParam(':title', $new_title);
    $statement->bindParam(':emp_no', $emp_no);
    $statement->execute();
    
    header("Location: titles.php");
    exit();
}
?>  