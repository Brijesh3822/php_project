<?php
// Assuming you have a database connection established
// Function to fetch all reviews from the database
function getAllReviews($conn) {
    $sql = "SELECT * FROM review_table";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        return false;
    }
}

// Function to delete a review from the database
function deleteReview($conn, $review_id) {
    $sql = "DELETE FROM review_table WHERE review_id = $review_id";
    $result = mysqli_query($conn, $sql);

    return $result;
}

// Assuming you have established a database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "testing";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted for deleting a review
if (isset($_POST['deleteReview'])) {
    $reviewIdToDelete = $_POST['reviewIdToDelete'];
    deleteReview($conn, $reviewIdToDelete);
}

// Fetch all reviews from the database
$reviews = getAllReviews($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/adminreview.css">
    <title>Admin Panel - Reviews</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/review.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</head>
<header>
<a href="admindashboard.php" class="logo"><span>WayferTravels</span></a>
</header>
<body>

    <h2>Admin Panel - Reviews</h2>
    <div class="content-container">
    <?php
        if ($reviews) {
            foreach ($reviews as $review) {
                echo "<div>";
                echo "<p><strong>Review_ID:</strong> " . $review['review_id'] . "</p>";
                echo "<p><strong>User:</strong> " . $review['user_name'] . "</p>";
                echo "<p><strong>Rating:</strong> " . $review['user_rating'] . "</p>";
                echo "<p><strong>Review:</strong> " . $review['user_review'] . "</p>";
                echo "<p><strong>Date:</strong> " . date('l jS, F Y H:i:s', strtotime($review['datetime'])) . "</p>";
                echo "<form method='post' action=''>
                    <input type='hidden' name='reviewIdToDelete' value='" . $review['review_id'] . "'>
                    <input type='submit' name='deleteReview' value='Delete'>
                  </form>";
                echo "</div>";
                echo "<hr>";
            }
        } else {
            echo "<p>No reviews found.</p>";
        }
        ?>
    </div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
