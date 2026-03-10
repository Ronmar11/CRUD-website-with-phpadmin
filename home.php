<?php 
    session_start();

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");

    if(!isset($_SESSION['username'])){
        header("Location: /project/myshop/index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Shop</title>
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        .logout-btn:hover {
            color: red !important;
            border-color: red !important;
            background-color: rgba(255,0,0,0.06) !important;
        }
    </style>
</head>
<body style="background: radial-gradient(
        ellipse at bottom,
        rgba(71, 81, 92, 1) 0%,
        rgba(11, 21, 30, 1) 45%
    ); min-height:100vh; margin:0;">
    <div class="container my-5">
         <h2 style="padding-bottom: 25px; color: #fff;">List of Clients</h2>
         <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 25px;">
             <a href="create.php" class="btn btn-primary" role="button">New Client</a>
             <a href="Logout.php" class="btn btn-outline-light logout-btn">Logout</a>
         </div>
         <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $servername = "localhost";
                $username = "root";
                $password = "";
                $database = "myshop";  

                $connection = new mysqli($servername, $username, $password, $database);

                if($connection->connect_error){
                    die("Connection Failed: ". $connection->connect_error);
                }

                $sql = "SELECT * FROM clients";
                $result = $connection->query($sql);

                if(!$result){
                    die("Invalid query: " . $connection->error);
                }

                while($row = $result->fetch_assoc()){
                    echo "
                <tr>
                    <td>$row[id]</td>
                    <td>$row[name]</td>
                    <td>$row[email]</td>
                    <td>$row[phone]</td>
                    <td>$row[address]</td>
                    <td>$row[created_at]</td>
                    <td>
                        <a href='/project/myshop/edit.php?id=$row[id]' class='btn btn-primary btn-sm'>Edit</a>
                        <a href='/project/myshop/delete.php?id=$row[id]' class='btn btn-danger btn-sm'>Delete</a>
                    </td>
                </tr>
                    ";
                }
                ?>
               
            </tbody>
         </table>
    </div>

    
</body>
</html>