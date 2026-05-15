<?php
    include_once '../functions/connect.php';
    $service_id = intval($_POST['service_id']);
    $query = mysqli_query($conn, "
        SELECT doctors.id, doctors.name
        FROM services
        INNER JOIN doctors
        ON services.doc_id = doctors.id
        WHERE services.id = $service_id
    ");
    echo '<option value="">Choose Doctor</option>';
    while($row = mysqli_fetch_assoc($query)) {
        echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
    }
?>