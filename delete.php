<?php
if ( isset($_GET["id"]) ) {
    $id = $_GET["id"];

    $servername ="localhost";
    $username ="root";
    $password ="";
    $database ="students";
    $port = 4306;

// Create connection
    $connection = new mysqli($servername, $username, $password, $database, $port);
    $sql = "DELETE FROM student WHERE id=$id";

    $connection->query($sql);
}

header("location: /students/index.php");
exit

?>