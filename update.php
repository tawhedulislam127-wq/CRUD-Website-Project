<?php
include 'connect.php';

$id = $_GET['updateid'];

// Fetch existing data
$sql = "SELECT * FROM `crud` WHERE id=$id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

// Correct variable assignment
$name = $row['name'];
$email = $row['email'];
$mobile = $row['mobile'];
$password = $row['password'];

// Update data
if(isset($_POST['submit'])){
   $name = $_POST['name'];
   $email = $_POST['email'];
   $mobile = $_POST['mobile'];
   $password = $_POST['password'];

   // No need to update id
   $sql = "UPDATE `crud` SET 
           name='$name',
           email='$email',
           mobile='$mobile',
           password='$password'
           WHERE id=$id";

   $result = mysqli_query($con, $sql);

   if($result){
      header('location:display.php');
   } else {
      die(mysqli_error($con));
   }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
  <title>Update User</title>
</head>

<body>
<div class="container my-5">
  <form method="POST">

    <div class="form-group">
      <label>Name</label>
      <input type="text" class="form-control" name="name"
      value="<?php echo $name; ?>" autocomplete="off">
    </div>

    <div class="form-group">
      <label>Email</label>
      <input type="email" class="form-control" name="email"
      value="<?php echo $email; ?>" autocomplete="off">
    </div>

    <div class="form-group">
      <label>Mobile</label>
      <input type="text" class="form-control" name="mobile"
      value="<?php echo $mobile; ?>" autocomplete="off">
    </div>

    <div class="form-group">
      <label>Password</label>
      <input type="text" class="form-control" name="password"
      value="<?php echo $password; ?>" autocomplete="off">
    </div>

    <button type="submit" class="btn btn-primary" name="submit">
      Update
    </button>

  </form>
</div>
</body>
</html>