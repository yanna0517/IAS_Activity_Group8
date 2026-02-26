<?php
session_start();

/* DATABASE CONNECTION */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ias_act";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

/* CHECK IF LOGGED IN */
if(!isset($_SESSION['student_id'])){
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

/* GET STUDENT DATA */
$sql = "SELECT * FROM students WHERE id='$student_id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

/* LOGOUT */
if(isset($_POST['logout'])){
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            text-align: center;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 15px;
            font-size: 18px;
        }

        button {
            padding: 10px 20px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #4338ca;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Welcome to Your Profile</h2>

    <div class="info">
        <strong>Username:</strong> <?php echo $row['username']; ?>
    </div>

    <div class="info">
        <strong>Password:</strong> <?php echo $row['password']; ?>
    </div>

    <form method="POST">
        <button type="submit" name="logout">Logout</button>
    </form>
</div>

</body>
</html>