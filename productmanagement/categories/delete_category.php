<?php 
include('connection.php');

// Start transaction
mysqli_begin_transaction($con);

try {
    // Get the category name from its ID
    $user_id = $_POST['id'];
    $getNameSql = "SELECT name FROM category WHERE id = ?";
    $getNameStmt = $con->prepare($getNameSql);
    $getNameStmt->bind_param("i", $user_id);
    $getNameStmt->execute();
    $result = $getNameStmt->get_result();
    $categoryName = $result->fetch_assoc()['name'];

    // Delete brands where category name matches
    $deleteBrandsSql = "DELETE FROM brand WHERE cat_name = ?";
    $deleteBrandsStmt = $con->prepare($deleteBrandsSql);
    $deleteBrandsStmt->bind_param("s", $categoryName);
    $deleteBrandsStmt->execute();

    // Delete the category
    $deleteCategorySql = "DELETE FROM category WHERE id = ?";
    $deleteCategoryStmt = $con->prepare($deleteCategorySql);
    $deleteCategoryStmt->bind_param("i", $user_id);
    $deleteCategoryStmt->execute();

    // Commit transaction
    mysqli_commit($con);

    $data = array('status'=>'success');
    echo json_encode($data);

} catch (mysqli_sql_exception $exception) {
    // Rollback transaction
    mysqli_rollback($con);

    $data = array('status'=>'failed');
    echo json_encode($data);
}

// Close prepared statements
$getNameStmt->close();
$deleteBrandsStmt->close();
$deleteCategoryStmt->close();
?>
