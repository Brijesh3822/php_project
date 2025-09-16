<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = ""; // Assuming no password is set

// Database name
$dbname = "travelscapes";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve user input
    $newEmail = $_POST['email'];
    $newUsername = $_POST['username'];
    
    // Update database with new email and username
    $sql = "UPDATE login SET usersEmail='$newEmail', usersuid='$newUsername' WHERE usersid=0"; // Assuming user ID is 1 for demonstration
    
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User Information</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/adminreview.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</head>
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
<body>
<div class="content-container">
<a href="./loggedinhome.php" class="back-button">Back to Home</a>
<h2 class="text-center mt-2 mb-4">Update User Information</h2>
<form  method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    Email: <input type="text" class="form-control" name="email" required><br><br>
    Username: <input type="text" class="form-control" name="username" required><br><br>
    </div>
    <div class="form-group text-center mt-4">
    <input type="submit" class="btn btn-primary" value="Update">
    </div>
    
</form>

</body>
</html>
