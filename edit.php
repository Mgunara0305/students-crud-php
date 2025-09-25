<?php
$servername ="localhost";
$username ="root";
$password ="";
$database ="students";
$port = 4306;

// Create connection
$connection = new mysqli($servername, $username, $password, $database, $port);


$id ="";
$name ="";
$email ="";
$department ="";

$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET'){
    // GET Method: Show the data of the student

    if (!isset($_GET["id"])) {
        header("location: /students/index.php");
        exit;
    }

    $id = $_GET["id"];

    // read the row of the selected student from the database

    $sql = "SELECT * FROM student WHERE id=$id";
    $result = $connection->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) {
        header("location: students/index.php");
        exit;
    }

    $name = $row["name"];
    $email = $row["email"];
    $department =$row["department"];
}

else {
    // POST method: Update the data of the student
    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $department = $_POST["department"];
    
    do {
        if ( empty($id) || empty($name) || empty($email) || empty($department)) {
            $errorMessage = "All the fields are required";
            break;

        }

        $sql = "UPDATE student " .
        "SET name = '$name', email = '$email', department = '$department' ".
        "WHERE id=$id";

        $result = $connection->query($sql);

        if(!$result) {
            $errorMessage = "Invalid query: " . $connection->error;
            break;
        }

        $successMessage = "Student updated correctly";

        header("location: /students/index.php");
        exit;


    } while (false); 


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Students</title>
</head>
<body>
    <div class="container my-5">
        <h2>New Student</h2>

        <?php
        if ( !empty($errorMessage) ) {
            echo "
            <div class='alert alert-warning alert-dismissible fade show' role='alert'>
              <strong>$errorMessage</strong>
              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
            ";
        }

        ?>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Name</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="name" value="<?php echo $name; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Email</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="email" value="<?php echo $email; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Department</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="department" value="<?php echo $department; ?>">
                </div>
            </div>
            

            <?php
             if ( !empty($successMessage) ) {
                echo "
                <div class='row mb-3'>
                   <div class='offset-sm-3 col-sm-6'>
                   <div class='alert alert-success alert-dismissible fade show' role='alert'>
                   <strong>$successMessage</strong>
                   <button type = 'button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                   </div>
                   </div>
                </div> 
                
                ";
             }

            ?>

            <div class="row mb-3">
                <div class="offset-sm-3 col-sm-3 d-grid">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                <div class="col-sm-3 d-grid">
                     <a class="btn btn-outline-primary" href="/students/index.php" role="button">Cancel</a>
                </div>
            </div>

        </form>
    </div>
</body>
</html>