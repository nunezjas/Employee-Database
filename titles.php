<?php
require 'connect.php';

// accessing titles table and employee table only showing 15 entries
$query = '
    SELECT t.*, e.first_name, e.last_name
    FROM titles t
    JOIN (
        SELECT emp_no, MAX(from_date) AS onefrom_date
        FROM titles
        GROUP BY emp_no
    ) recent ON t.emp_no = recent.emp_no AND t.from_date = recent.onefrom_date
    JOIN employees e ON t.emp_no = e.emp_no
    LIMIT 15
';

// connect to database 
$statement = $conn->prepare($query);
$statement->execute();
$titles = $statement->fetchAll();
$statement->closeCursor();

//change employee title 
$titles_query = 'SELECT DISTINCT title FROM titles';
$statement = $conn->prepare($titles_query);
$statement->execute();
$all_titles = $statement->fetchAll();
$statement->closeCursor();

// Count how many employees hold each title
$title_count_query = 'SELECT title, COUNT(emp_no) AS total_employees
    FROM titles
    GROUP BY title
    ORDER BY total_employees DESC';
$title_count_stmt = $conn->prepare($title_count_query);
$title_count_stmt->execute();
$title_counts = $title_count_stmt->fetchAll();
$title_count_stmt->closeCursor();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Title Manager</title>
     <link rel="stylesheet" href="style.css">
</head>
<body> 

<h2>Title Manager</h2>
<table border='1'>
    <tr> <!-- displaying table  -->
        <th>emp_no</th> 
        <th>first_name</th>
        <th>last_name</th>
       <th>title</th> 
        <th>from_date</th>
        <th>to_date</th>
        <th>Change Title</th>
    </tr>
    <?php foreach ($titles as $title): ?>    
    <tr>  <!-- calling data from database -->
        <td><?php echo htmlspecialchars($title['emp_no']); ?></td>
        <td><?php echo htmlspecialchars($title['first_name']); ?></td>
        <td><?php echo htmlspecialchars($title['last_name']); ?></td>
        <td><?php echo htmlspecialchars($title['title']); ?></td>
        <td><?php echo htmlspecialchars($title['from_date']); ?></td>     
        <td><?php echo htmlspecialchars($title['to_date']); ?></td>   
        <td> <!-- allows title change to occur-->
            <form action="update_titles.php" method="post">
                <input type="hidden" name="emp_no" value="<?php echo $title['emp_no']; ?>">
                <select name="new_title">
                    <?php foreach ($all_titles as $option): ?>
                        <option value="<?php echo $option['title']; ?>"
                            <?php if ($option['title'] == $title['title']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($option['title']); ?>
                        </option>
                    <?php endforeach; ?>      
                </select>
                <input type="submit" value="Update">
            </form>
        </td> 
        </tr>
    <?php endforeach; ?>   

</table> <!-- employees per title count table  -->
<h3>Number of Employees</h3>
<table border='1'>
    <tr>
        <th>Title</th>
        <th>Total Employees</th>
    </tr>
    <?php foreach ($title_counts as $title): ?>
    <tr>
        <td><?php echo htmlspecialchars($title['title']); ?></td>
        <td><?php echo htmlspecialchars($title['total_employees']); ?></td>
    </tr>
    <?php endforeach; ?>
 </table>
<br>
<div class="buttons"> <!-- buttons linking all other pages  -->
            
            <form action="index.php" method="post"> 
            <input type="submit" value="Employee Dashboard" />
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
