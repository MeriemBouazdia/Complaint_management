<?php
session_start();
include('../users/includes/connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/sidebaradmin.css">
    <title>Search user</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-top:50px;
        }

        .card-header {
            background-color: #0d6efd;
            color: white;
            font-weight: bold;
            
        }

        .form-control:focus {
            box-shadow: 0 0 5px rgba(13,110,253,0.5);
            border-color: #0d6efd;
        }

        .btn-primary {
            min-width: 100px;
        }

        .table th {
            background-color: #e9ecef;
        }
    </style>
</head>
<body>
<?php include('sidebaradmin.php'); ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 mb-4">
            <form action="search.php" method="GET" class="mb-4 pt-5">
                <div class="input-group">
                    <input type="text" class="form-control rounded-start"
                           value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                           name="search" id="search" placeholder="Search by ID, name, email, or type">
                    <button type="submit" class="btn btn-primary rounded-end">Search</button>
                </div>
            </form>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">User Search Results</div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Type</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        if (isset($_GET['search'])) {
                            $filtervalue = mysqli_real_escape_string($conn, $_GET['search']);
                            $query = "SELECT * FROM users 
                                      WHERE CONCAT(id, name, email, typeuser) 
                                      LIKE '%$filtervalue%'";
                            $query_run = mysqli_query($conn, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                                while ($row = mysqli_fetch_assoc($query_run)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['id']; ?></td>
                                        <td><?= $row['name']; ?></td>
                                        <td><?= $row['email']; ?></td>
                                        <td><?= $row['typeuser']; ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No record found</td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="../js/mode.js"></script>
<script src="../js/app.js"></script>
</body>
</html>
