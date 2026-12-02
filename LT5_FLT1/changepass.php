
<?php

session_start();

if(!isset($_SESSION["id"]))
{
    header("Location: login.php");
    exit();
}

include("db.php");

$id=$_SESSION["id"];
$message="";

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $currentpassword=$_POST["currentpassword"];
    $newpassword=$_POST["newpassword"];
    $confirmpassword=$_POST["confirmpassword"];

    // Check current password with existing ID
    if($currentpassword!=$id)
    {
        $message="Current Password Incorrect";
    }

    // Check new password and confirm password
    else if($newpassword!=$confirmpassword)
    {
        $message="New Password Does Not Match";
    }

    // Check whether new ID is empty
    else if(empty($newpassword))
    {
        $message="New Password Cannot Be Empty";
    }

    else
    {
        // Update ID because ID is considered as Password
        $sql="UPDATE student
              SET ID='$newpassword'
              WHERE ID='$id'";

        if(mysqli_query($conn,$sql))
        {
            $_SESSION["id"]=$newpassword;
            $id=$newpassword;

            $message="Password Changed Successfully";
        }
        else
        {
            $message="Password Update Failed";
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Change Password</title>
</head>

<body>

<h1 align="center">
    Change Password
</h1>

<hr>

<form method="post">

    Current Password
    <br>

    <input
        type="password"
        name="currentpassword"
        required
    >

    <br><br>

    New Password
    <br>

    <input
        type="password"
        name="newpassword"
        required
    >

    <br><br>

    Confirm New Password
    <br>

    <input
        type="password"
        name="confirmpassword"
        required
    >

    <br><br>

    <input
        type="submit"
        value="Update Password"
    >

    <a href="dashboard.php">
        <input
            type="button"
            value="Back"
        >
    </a>

    <br><br>

    <span style="color:green;">
        <?php echo $message; ?>
    </span>

</form>

<hr>

<p align="center">
    Copyright &copy;
    <?php echo date("Y"); ?>
</p>

</body>
</html>
