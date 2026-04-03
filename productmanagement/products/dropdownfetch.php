<?php
$servername = "localhost";
$username = "root"; // replace with your MySQL database username
$password = ""; // replace with your MySQL database password
$database = "w&s management system"; // replace with your database name

// Create connection
$db = new mysqli($servername, $username, $password, $database);

// PHP to fetch brands based on the selected category from the database
if (isset($_GET['cat_name'])) {
    $categoryId = $_GET['cat_name'];

    // Assuming $db is the database connection
    $query = "SELECT id, name FROM brand WHERE cat_name = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("s", $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();

    $brands = array();
    while ($row = $result->fetch_assoc()) {
        $brands[] = $row;
    }

    echo json_encode($brands);
}
?>