<?php
include("../users/includes/connection.php");

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if (in_array($action, ['accept', 'refuse'])) {

     
        $update = mysqli_query($conn, 
            "UPDATE reclamation SET Etate = '$action' WHERE ID = $id");

        if ($update) {
            $remark_text = ($action == 'accept') ? "Complaint accepted" : "Complaint refused";
            $insert_remark = mysqli_query($conn, 
                "INSERT INTO complaintremark (complaintNumber, status, remark, remarkDate) 
                 VALUES ($id, '$action', '$remark_text', NOW())");
            if ($insert_remark) {
                echo "Complaint updated and remark saved successfully.";
            } else {
                echo "Complaint updated, but failed to save remark: " . mysqli_error($conn);
            }
        } else {
            echo "Error updating complaint: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid action.";
    }
} else {
    echo "Missing parameters.";
}
?>
