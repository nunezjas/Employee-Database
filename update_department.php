<?php
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emp_no = $_POST['emp_no'];
    $dept_no = $_POST['dept_no'];

    // change employee department 
    $update_query = 'UPDATE dept_manager SET dept_no = :dept_no WHERE emp_no = :emp_no';
    $statement = $conn->prepare($update_query);
    $statement->bindValue(':dept_no', $dept_no);
    $statement->bindValue(':emp_no', $emp_no);
    $statement->execute();
    $statement->closeCursor();

    // display/update number of employees
    $update_query = "UPDATE dept_emp SET dept_no = :dept_no WHERE emp_no = :emp_no";
    $statement = $conn->prepare($update_query);
    $statement->bindParam(':dept_no', $dept_no);
    $statement->bindParam(':emp_no', $emp_no);
    $statement->execute();
    
    header("Location: dept_manager.php");
    exit();
}
?>
