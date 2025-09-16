<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="../css/admindashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Admin Panel</title>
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
    <header class="header">
        <div class="logo">
            <h1>Admin Panel</h1>
        </div>
        <nav class="navigation">
            <ul class="nav-menu">
                <li><a href="adminviewjourneys.php">View all Journeys</a></li>
                <li><a href="adminviewusers.php">View Users</a></li>
                <li><a href="adminusers.php">View Admins</a></li>
                
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="sidebar">
            <div class="logo">
                <img src="silhouette.png" alt="Silhouette Image"><br><br>
            </div>
            <h2 style="color: cornsilk;">Welcome, <?php echo $_SESSION['AdminLoginId'];?></h2>
            <ul class="sidebar-menu">
                <li><a href="#"><i class="fa fa-home"></i> Dashboard</a></li>
                <li><a href="adminviewusers.php"><i class="fa fa-users"></i> User Management</a></li>
                <li><a href="../admin/adminreview.php"><i class="fa fa-comments"></i> Comments</a></li>
                <li><a href="adminviewjourneys.php"><i class="fa fa-pencil"></i> Update Journeys</a></li>
            </ul>
            <div class="sidebar-footer" style="color: #333;">
                <p style="color:cornsilk;">Logged in as Admin</p>
                <a href="adminlogout.php" class="back-button" style="color: cornsilk;"><i class="fa fa-sign-out"></i> Logout</a>
            </div>
        </div>

        <div class="content">
            <div class="dashboard-overview">
                <h2>Dashboard Overview</h2>
                <p>Welcome to Admin Dashboard. Here, you can manage journeys, users, and settings of the website.</p>
            </div>

            <br>
            <div class="dashboard-container">
                <div class="dashboard-widget pie-chart-container">
                    <h2>Rating Distribution</h2>
                    <?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = ""; // Assuming no password set
$dbname = "testing";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to retrieve ratings data
$sql = "SELECT user_rating, COUNT(*) as count FROM review_table GROUP BY user_rating";
$result = $conn->query($sql);

// Data for the pie chart
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[$row['user_rating']] = $row['count'];
}

// Close the connection
$conn->close();

// Generate pie chart
?>
                    <canvas id="ratingChart"  width="400" height="400"></canvas>
                </div>

                <div class="dashboard-widget userGrowth-chart">
                    <h2>Tours Ratings</h2>
                    <?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = ""; // Assuming no password is set
$dbname = "testing";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from the database
$sql = "SELECT user_rating, city FROM review_table"; // Replace 'your_table_name' with your actual table name
$result = $conn->query($sql);

// Initialize arrays to store data
$userRatings = array();
$cities = array();

// Fetch data and populate arrays
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $userRatings[] = $row['user_rating'];
        $cities[] = $row['city'];
    }
}

// Close the connection
$conn->close();
?>
                    <canvas id="myChart" width="500" height="400"></canvas>
                </div>
            </div>
        </div>
    </div>






    <?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "testing";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from the database
$sql = "SELECT user_rating FROM review_table";
$result = $conn->query($sql);

// Initialize counters
$badCount = 0;
$goodCount = 0;

// Count bad and good ratings
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($row["user_rating"] == 1 || $row["user_rating"] == 2) {
            $badCount++;
        } elseif ($row["user_rating"] >= 3 && $row["user_rating"] <= 5) {
            $goodCount++;
        }
    }
}

// Create pie chart
$chartData = array(
    array("label" => "Bad Review", "value" => $badCount),
    array("label" => "Good Rating", "value" => $goodCount)
);
$chartDataJSON = json_encode($chartData);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Ratings Pie Chart</title>
    <!-- Include FusionCharts library -->
    <script src="https://cdn.fusioncharts.com/fusioncharts/latest/fusioncharts.js"></script>
    <script src="https://cdn.fusioncharts.com/fusioncharts/latest/themes/fusioncharts.theme.fusion.js"></script>
</head>
<body>
    <div id="chartContainer"><!-- FusionCharts will render here --></div>
    <script>
        FusionCharts.ready(function() {
            var chartConfig = {
                type: 'pie2d',
                renderAt: 'chartContainer',
                width: '100%',
                height: '400',
                dataFormat: 'json',
                dataSource: {
                    "chart": {
                        "caption": "Conclusion of User Ratings",
                        "subCaption": "Bad Review vs Good Rating",
                        "numberPrefix": "",
                        "showPercentValues": "1",
                        "showLegend": "1",
                        "theme": "fusion"
                    },
                    "data": <?php echo $chartDataJSON; ?>
                }
            };
            var fusioncharts = new FusionCharts(chartConfig);
            fusioncharts.render();
        });
    </script>
</body>
</html>

<?php
// Close database connection
$conn->close();
?>






    <script>
        var ctx = document.getElementById('ratingChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_keys($data)); ?>,
                datasets: [{
                    label: 'Rating',
                    data: <?php echo json_encode(array_values($data)); ?>,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)',
                        'rgba(255, 159, 64, 0.6)'
                    ]
                }]
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                title: {
                    display: true,
                    text: 'Rating Distribution'
                }
            }
        });
    </script>

<script>
        var ctx = document.getElementById('myChart').getContext('2d');
        var chart = new Chart(ctx, {
            // The type of chart we want to create
            type: 'line',

            // The data for our dataset
            data: {
                labels: <?php echo json_encode($cities); ?>,
                datasets: [{
                    label: 'User Ratings',
                    backgroundColor: 'rgb(255, 99, 132)',
                    borderColor: 'rgb(255, 99, 132)',
                    data: <?php echo json_encode($userRatings); ?>
                }]
            },

            // Configuration options go here
            options: {}
        });
    </script>

<footer class="footer">
        <p>&copy; 2024 WayferTravels </p>
    </footer>
</body>
</html>
