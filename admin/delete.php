<?php
session_start();
include('../users/includes/connection.php');

if (isset($_POST['deletebtn'])) {
    $id = $_POST['delete_id'];

    if (filter_var($id, FILTER_VALIDATE_INT)) {

        $deleteReclamationQuery = "DELETE FROM reclamation WHERE id_users = $id";
        $deleteReclamationResult = mysqli_query($conn, $deleteReclamationQuery);

        $deleteUserServiceQuery = "DELETE FROM user_service WHERE user_id = $id";
        $deleteUserServiceResult = mysqli_query($conn, $deleteUserServiceQuery);

        $deleteUserQuery = "DELETE FROM users WHERE id = $id";
        $deleteUserResult = mysqli_query($conn, $deleteUserQuery);

        if ($deleteUserResult) {
            $_SESSION['success'] = "User deleted successfully";
        } else {
            $_SESSION['status'] = "User not deleted: " . mysqli_error($conn);
        }

        header('Location: Operations.php');
        exit();
    } else {
        $_SESSION['status'] = "Invalid ID format";
        header('Location: Operations.php');
        exit();
    }
}
?>
