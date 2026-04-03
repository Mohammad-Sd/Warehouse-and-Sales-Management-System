// PHP: fetch_categories.php
<?php
// Database connection
$connect = new mysqli('localhost', 'root', '', 'w&s management system');

// Check connection
if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

// Query to fetch categories
$query = "SELECT id , name FROM category";
$result = $connect->query($query);

// Prepare the dropdown options
$options = "<option value=\"\" disabled selected hidden></option>";
while($row = $result->fetch_assoc()) {
    $options .= "<option value=\"{$row['name']}\">{$row['name']}</option>";
}

// Close connection
$connect->close();

// Return the options
echo $options;
?>
