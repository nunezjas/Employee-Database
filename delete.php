<?php  
require_once('connect.php');  

 
$emp_no = filter_input(INPUT_POST, 'emp_no');

if ($emp_no !== false) {  
    $sql_delete = "DELETE FROM employees WHERE emp_no = :emp_no LIMIT 1"; 

    $statement_delete = $conn->prepare($sql_delete); // preparing to delete 
    $statement_delete->bindValue(':emp_no', $emp_no);  // deleting based on employee number  
    $success = $statement_delete->execute();  // execute  

    header("Location: index.php");
    exit();
}
 
exit(); 
?>