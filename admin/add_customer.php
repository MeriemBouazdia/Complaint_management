<?php
session_start();
include('../users/includes/connection.php');


$service_query = mysqli_query($conn, "SELECT id, name FROM services");


$services_array = [];
while ($row = mysqli_fetch_assoc($service_query)) {
    $services_array[] = $row;
}



if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $typeuser = mysqli_real_escape_string($conn, $_POST['typeuser']);

    $selected_services = $_POST['services'] ?? [];
    $selected_users = $_POST['selected_user'] ?? null;


    $query1 = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($query1) > 0) {
        echo "<script>alert('Email already in use');</script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO users (name, prenom, email, password, address, typeuser) 
            VALUES ('$name', '$prenom', '$email', '$password', '$address', '$typeuser')");

        if ($query) {
            $last_id = mysqli_insert_id($conn);

            
            foreach ($selected_services as $service_id) {
                mysqli_query($conn, "INSERT INTO user_services (user_id, service_id) VALUES ('$last_id', '$service_id')");
            }

           
            if ($selected_users) {
                
                mysqli_query($conn, "INSERT INTO user_assignments (user_id, assigned_user_id) VALUES ('$last_id', '$selected_users')");
            }

            header("Location: result.php?id=$last_id");
            exit;
        } else {
            echo "<script>alert('Something went wrong, please try again.');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/add_customers.css">
    <link rel="stylesheet" href="../css/sidebaradmin.css">
    <link rel="stylesheet" href="../css/header.css">
    <title>Add Customer</title>

</head>
<body>
<div class="wrapper">
        <div class="sidebar">
           
            <?php include('sidebaradmin.php'); ?>
        </div>

<div class="container">

    <form method="POST" action="">
    <h2>Add Customer</h2>
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" required >
            <label for="prenom">Prenom:</label>
            <input type="text" name="prenom" required>
            
            <label for="email">Email:</label>
            <input type="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" name="password" required>
            <label for="state">Address:</label>
<select name="address" class="state" required>
    <option value="">-- Select a Wilaya --</option>
    <option value="Adrar">Adrar</option>
    <option value="Chlef">Chlef</option>
    <option value="Laghouat">Laghouat</option>
    <option value="Oum El Bouaghi">Oum El Bouaghi</option>
    <option value="Batna">Batna</option>
    <option value="Béjaïa">Béjaïa</option>
    <option value="Biskra">Biskra</option>
    <option value="Béchar">Béchar</option>
    <option value="Blida">Blida</option>
    <option value="Bouira">Bouira</option>
    <option value="Tamanrasset">Tamanrasset</option>
    <option value="Tébessa">Tébessa</option>
    <option value="Tlemcen">Tlemcen</option>
    <option value="Tiaret">Tiaret</option>
    <option value="Tizi Ouzou">Tizi Ouzou</option>
    <option value="Algiers">Algiers</option>
    <option value="Djelfa">Djelfa</option>
    <option value="Jijel">Jijel</option>
    <option value="Sétif">Sétif</option>
    <option value="Saïda">Saïda</option>
    <option value="Skikda">Skikda</option>
    <option value="Sidi Bel Abbès">Sidi Bel Abbès</option>
    <option value="Annaba">Annaba</option>
    <option value="Guelma">Guelma</option>
    <option value="Constantine">Constantine</option>
    <option value="Médéa">Médéa</option>
    <option value="Mostaganem">Mostaganem</option>
    <option value="MSila">M'Sila</option>
    <option value="Mascara">Mascara</option>
    <option value="Ouargla">Ouargla</option>
    <option value="Oran">Oran</option>
    <option value="El Bayadh">El Bayadh</option>
    <option value="Illizi">Illizi</option>
    <option value="Bordj Bou Arreridj">Bordj Bou Arreridj</option>
    <option value="Boumerdès">Boumerdès</option>
    <option value="El Tarf">El Tarf</option>
    <option value="Tindouf">Tindouf</option>
    <option value="Tissemsilt">Tissemsilt</option>
    <option value="El Oued">El Oued</option>
    <option value="Khenchela">Khenchela</option>
    <option value="Souk Ahras">Souk Ahras</option>
    <option value="Tipaza">Tipaza</option>
    <option value="Mila">Mila</option>
    <option value="Aïn Defla">Aïn Defla</option>
    <option value="Naâma">Naâma</option>
    <option value="Aïn Témouchent">Aïn Témouchent</option>
    <option value="Ghardaïa">Ghardaïa</option>
    <option value="Relizane">Relizane</option>
    <option value="Timimoun">Timimoun</option>
    <option value="Bordj Badji Mokhtar">Bordj Badji Mokhtar</option>
    <option value="Ouled Djellal">Ouled Djellal</option>
    <option value="Beni Abbès">Beni Abbès</option>
    <option value="In Salah">In Salah</option>
    <option value="In Guezzam">In Guezzam</option>
    <option value="Touggourt">Touggourt</option>
    <option value="Djanet">Djanet</option>
    <option value="El M'Ghair">El M'Ghair</option>
    <option value="El Menia">El Menia</option>
</select>
                <label for="service">Service:</label>
                <select name="services[]"id="service" class="service" required>
                    <option value="" disabled selected>-- Select a service --</option>
                    <?php foreach ($services_array as $service): ?>
                        <option value="<?= htmlspecialchars($service['id']) ?>">
                            <?= htmlspecialchars($service['name']) ?>
                        </option>
                        <?php endforeach; ?>
                </select> 
                <label for="typeuser">Type User:</label>
<select name="typeuser" id="typeuser" class="typeuser" required>
    <option value="" disabled selected>-- Select a user type --</option>
    <option value="user">User</option>
    <option value="admin">Admin</option>
</select>

                 
<button type="submit" name="submit">Add Customer</button>

        </div>
    </form>
</div>
</div>

<script src="../js/mode.js"></script>
<script src="../js/app.js"></script>
</body>
</html>
