<?php
require 'connect.php';

$query =   // accessing dept_manager and employee table only showing 15 entries 
'SELECT d.*, e.first_name, e.last_name
          FROM dept_manager d
          JOIN employees e ON d.emp_no = e.emp_no
          LIMIT 15';
$statement = $conn->prepare($query);
$statement->execute();
$dept_manager = $statement->fetchAll();
$statement->closeCursor();

// change departments 
$dept_query = 'SELECT dept_no, dept_name FROM departments';
$dept_statement = $conn->prepare($dept_query);
$dept_statement->execute();
$departments = $dept_statement->fetchAll();
$dept_statement->closeCursor();

//display number of employees 
$count_query = 'SELECT d.dept_name, COUNT(de.emp_no) AS total_employees
    FROM dept_emp de
    JOIN departments d ON de.dept_no = d.dept_no
    GROUP BY d.dept_name
    ORDER BY total_employees DESC';
$count_statement = $conn->prepare($count_query);
$count_statement->execute();
$dept_counts = $count_statement->fetchAll();
$count_statement->closeCursor();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Department Manager</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Department Manager</h2>

<table border="1">
    <tr>
        <th>emp_no</th> 
        <th>first_name</th><!-- comment -->
        <th>last_name</th>
        <th>dept_no</th> 
        <th>from_date</th>
        <th>to_date</th>
        <th>Change Department</th>
    </tr>

    <?php foreach ($dept_manager as $manager): ?>    
    <tr>  
        <td><?php echo htmlspecialchars($manager['emp_no']); ?></td> 
        <td><?php echo htmlspecialchars($manager['first_name']); ?></td>
        <td><?php echo htmlspecialchars($manager['last_name']); ?></td>
        <td><?php echo htmlspecialchars($manager['dept_no']); ?></td>
        <td><?php echo htmlspecialchars($manager['from_date']); ?></td>     
        <td><?php echo htmlspecialchars($manager['to_date']); ?></td>    
        
        <td> 
            <form action="update_department.php" method="post">
                <input type="hidden" name="emp_no" value="<?php echo $manager['emp_no']; ?>">
                <select name="dept_no">
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['dept_no']; ?>"
                            <?php if ($dept['dept_no'] == $manager['dept_no']) echo 'selected'; ?>>
                            <?php echo $dept['dept_name']; ?> (<?php echo $dept['dept_no']; ?>)
                        </option>
                    <?php endforeach; ?>      
                </select>
                <input type="submit" value="Update">
            </form>
        </td>
        
    </tr>
    <?php endforeach; ?>   
</table>
<h3>Number of Employees</h3>
<table border='1'>
    <tr>
        <th>Department Name</th>
        <th>Total Employees</th>
    </tr>
    <?php foreach ($dept_counts as $dept): ?>
    <tr>
        <td><?php echo htmlspecialchars($dept['dept_name']); ?></td>
        <td><?php echo htmlspecialchars($dept['total_employees']); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<br>

<div class="buttons">         <!-- buttons linking all other pages  -->
        <form action="index.php" method="post"> 
        <input type="submit" value="Employee Dashboard" />
        </form>
        <form action="titles.php" method="post"> 
        <input type="submit" value="Change Title" />
        </form>
        <form action="salaries.php" method="post"> 
        <input type="submit" value="Change Salary" />
        </form>
        <form action="logout.php" method="post"> 
        <input type="submit" value="Logout" />
        </form>
       
       
</div>

</body>
</html>
