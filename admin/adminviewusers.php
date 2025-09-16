<?php


$db = new PDO('mysql:host=localhost;dbname=travelscapes', 'root', '');


$sql = 'SELECT * FROM login';
$stmt = $db->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll();

// Close the database connection

?>
<style>
  .back-button {
    display: inline-block;
    padding: 10px 20px;
    background-color: #4a4a4a;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin: 20px; 
    font-weight: bold;
    transition: background-color 0.3s;
}

.back-button:hover {
    background-color: #e84393;
    color: white;
}
</style>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/adminviewusers.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
   
</head>
<body>
  

<h1>User Database</h1>

<a href="./admindashboard.php" class="back-button">Back to Home</a>


<table>
  <thead>
    <tr>
      <th>User ID</th>
      <th>User Email</th>
      <th>User UID</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $serialNumber = 1; 
    foreach ($results as $row):
    ?>
    <div>
    <tr>
      <td><?php echo $serialNumber; ?></td>
      <td><?php echo $row['usersEmail']; ?></td>
      <td><?php echo $row['usersuid']; ?></td>
    </tr>
    </div>
    <?php
    $serialNumber++; 
    endforeach;
    ?>
  </tbody>
</table>

</body>
</html>
<?php
$db = null;
?>
