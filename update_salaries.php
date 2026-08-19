<?php
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emp_no = $_POST['emp_no'];
    $from_date = $_POST['from_date'];
    $new_salary = $_POST['new_salary'];

    
    $update_query = 'UPDATE salaries SET salary = :salary WHERE emp_no= :emp_no AND from_date = :from_date';
    $statement = $conn->prepare($update_query);
    $statement->bindValue(':salary', $new_salary);
    $statement->bindValue(':emp_no', $emp_no);
    $statement->bindValue(':from_date', $from_date);
    $statement->execute();
    $statement->closeCursor();

    
    header("Location: salaries.php");
    exit();
}
?>