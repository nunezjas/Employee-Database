<?php
require 'connect.php';

//inner join (specify columns and conditions for the join) and join (2 tables) with employees table to match salary with employee nmae and number 
$query = '
    SELECT s.emp_no, s.salary, s.from_date, s.to_date, e.first_name, e.last_name
    FROM salaries s
    INNER JOIN (
        SELECT emp_no, MAX(from_date) AS latest_from
        FROM salaries
        GROUP BY emp_no
    ) latest ON s.emp_no = latest.emp_no AND s.from_date = latest.latest_from
    JOIN employees e ON s.emp_no = e.emp_no
    LIMIT 15
';
 //connect to database 
$statement = $conn->prepare($query);
$statement->execute();
$salaries = $statement->fetchAll();
$statement->closeCursor();



?> 

<!DOCTYPE html>
<html>
<head>
    <title>Salary Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Salary Manager</h2>
<table border='1'>
    <tr>
        <th>emp_no</th> 
        <th>first_name</th> 
        <th>last_name</th>
       <th>salary</th> 
        <th>from_date</th>
        <th>to_date</th>
        <th> Change Salary</th>
    </tr>
    <?php foreach ($salaries as $salary): ?>    
    <tr>  <!-- calling / displaying data from database -->
        <td><?php echo htmlspecialchars($salary['emp_no']); ?></td> 
        <td><?php echo htmlspecialchars($salary['first_name']); ?></td> 
        <td><?php echo htmlspecialchars($salary['last_name']); ?></td> 
        <td><?php echo htmlspecialchars($salary['salary']); ?></td>
        <td><?php echo htmlspecialchars($salary['from_date']); ?></td>     
        <td><?php echo htmlspecialchars($salary['to_date']); ?></td> 
         
        <td>
           <form action="update_salaries.php" method="post">
                <input type="hidden" name="emp_no" value="<?php echo $salary['emp_no']; ?>">
                <input type="hidden" name="from_date" value="<?php echo $salary['from_date']; ?>">
                <input type="number" name="new_salary" value="<?php echo $salary['salary']; ?>" required>
                <input type="submit" value="Update">
            </form>

        </td>

    <?php endforeach; ?>   
</tr>
</table>
<br>
<div class="buttons">  <!-- buttons linking all other pages  -->
            
            <form action="index.php" method="post"> 
            <input type="submit" value="Employee Dashboard" />
            </form>
            <form action="dept_manager.php" method="post"> 
            <input type="submit" value="Change Department" />
            </form>
            <form action="titles.php" method="post"> 
            <input type="submit" value="Change Title" />
            </form>
            <form action="logout.php" method="post"> 
            <input type="submit" value="Logout" />
            </form>
</div>
</body>
</html>

