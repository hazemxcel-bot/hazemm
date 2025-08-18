<?php
$con = new mysqli($servername, $username, $password, $database);
if (!$con) {
    echo 'ERROR::' . mysqli_connect_error();
}
echo " NICE";
