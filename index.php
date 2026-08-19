<?php
require_once('connect.php');  //connecting to database 

//6 left joins employees table, salaries, title, departmenet, and dept manager 
//in order to match employees with their corresponding info 
try {
    $query = "   
 SELECT
    e.emp_no,
    e.birth_date,
    e.first_name,
    e.last_name,
    e.gender,
    e.hire_date,
    de.dept_no,
    d.dept_name,
    de.from_date AS dept_start,
    de.to_date AS dept_end,
    t.title,
    t.from_date AS title_start,
    t.to_date AS title_end,
    s.salary,
    CONCAT(m.first_name, ' ', m.last_name) AS employee_name  
FROM employees e

LEFT JOIN dept_emp de ON e.emp_no = de.emp_no AND de.to_date = (
    SELECT MAX(to_date) FROM dept_emp WHERE emp_no = e.emp_no
)
LEFT JOIN departments d ON de.dept_no = d.dept_no

LEFT JOIN titles t ON e.emp_no = t.emp_no AND t.to_date = (
    SELECT MAX(to_date) FROM titles WHERE emp_no = e.emp_no
)

LEFT JOIN salaries s ON e.emp_no = s.emp_no AND s.to_date = (
    SELECT MAX(to_date) FROM salaries WHERE emp_no = e.emp_no
)

LEFT JOIN dept_manager dm ON de.dept_no = dm.dept_no AND dm.to_date = (
    SELECT MAX(to_date) FROM dept_manager WHERE dept_no = de.dept_no
)
LEFT JOIN employees m ON dm.emp_no = m.emp_no

ORDER BY e.emp_no
LIMIT 15";


    $statement = $conn->prepare($query);    // connecting to query to obtain all data 
    $statement->execute();
    $employees = $statement->fetchAll();
    $statement->closeCursor();
} catch (PDOException $e) {
    $employees = []; 
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Employees Table</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Employees Dashboard</h2>
<table border='1'>
    <tr>
    <th>Emp No</th> 
    <th>Birthdate</th> 
    <th>First Name</th>
    <th>Last Name</th>
    <th>Gender</th>
    <th>Hire Date</th>
    <th>Department No</th>
    <th>Dept Start</th>
    <th>Dept End</th>
    <th>Title</th>
    <th>Title Start</th>
    <th>Title End</th>
    <th>Salary</th>
    <th>Delete</th>
    </tr>
    <?php foreach ($employees as $employee_tables): ?>    
<tr>  
    <td><?= htmlspecialchars($employee_tables['emp_no']) ?></td>      <!-- to get the actual data from the database  -->
    <td><?= htmlspecialchars($employee_tables['birth_date']) ?></td>
    <td><?= htmlspecialchars($employee_tables['first_name']) ?></td>
    <td><?= htmlspecialchars($employee_tables['last_name']) ?></td>
    <td><?= htmlspecialchars($employee_tables['gender']) ?></td>
    <td><?= htmlspecialchars($employee_tables['hire_date']) ?></td>
    <td><?= htmlspecialchars($employee_tables['dept_no']) ?></td>
    <td><?= htmlspecialchars($employee_tables['dept_start']) ?></td>
    <td><?= htmlspecialchars($employee_tables['dept_end']) ?></td>
    <td><?= htmlspecialchars($employee_tables['title']) ?></td>
    <td><?= htmlspecialchars($employee_tables['title_start']) ?></td>
    <td><?= htmlspecialchars($employee_tables['title_end']) ?></td>
    <td>$<?= htmlspecialchars($employee_tables['salary']) ?></td>
    
    <td>
        <form action="delete.php" method="post">   <!-- links to delete page in order to fire employee -->
            <input type="hidden" name="emp_no" value="<?= $employee_tables['emp_no'] ?>">                     
            <input type="submit" value="FIRE EMPLOYEE">  
        </form>  
    </td>
</tr>
<?php endforeach; ?>
  
</table>
<br>
<div class="buttons">  <!-- all buttons linking to other pages -->
            <form action="login.php" method="post"> 
            <input type="submit" value="Login" />
            </form>
            <form action="titles.php" method="post"> 
            <input type="submit" value="Change Title" />
            </form>
            <form action="dept_manager.php" method="post"> 
            <input type="submit" value="Change Department" />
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
