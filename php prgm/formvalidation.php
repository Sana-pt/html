<html>
<head>
<title>Student Registeration Form</title>
</head>
<style>
body{
background-color:lightblue;
text-align:center;
}
h1{
color:Brown;
}
</style>
<body>
<h1>STUDENT REGISTERATION FORM</h1>


<form method="POST" action="">

<label>Name:</label>
<input type="text"name="name" maxlength="30" minlength="3" required>
<br><br>

<label>Email:</label>
<input type="email"name="email" required>
<br><br>

<label>Password:</label>
<input type="password"name="password" required>
<br><br>

<label>Confirm Password:</label>
<input type="password"name="confirm" required>
<br><br>

<label>Age:</label>
<input type="number"name="age" min=1 max=120 required>
<br><br>

<label>Phone:</label>
<input type="tel"name="phone" maxlength="10" pattern="[0-9]{10}" required>
<br><br>

<input type="submit" name="submit" value="REGISTER" >
<input type="reset" value="CLEAR">
</form>

<?php
if(isset($_POST["submit"]))
{
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$confirm=$_POST['confirm'];
$age=$_POST['age'];
$phone=$_POST['phone'];
if(empty($name) || empty($email) || empty($password) || empty($confirm) || empty($age) || empty($phone))
{
echo"All fields are required";
}
elseif(!preg_match("/^[a-zA-Z]{3,30}$/",$name))
{
echo"Name must contain only letters(3-30 characters)";
}
elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))
{
echo"Invalid Email";
}
elseif(strlen($password)<6)
{
echo"Password must contain 6 characters";
}
elseif($password!=$confirm)
{
echo"Password do not match";
}
elseif(!preg_match("/^[0-9]+$/",$age))
{
echo"Age must contain only numbers";
}
elseif(!preg_match("/^[0-9]{10}$/",$phone))
{
echo"Enter a valid 10-digit phone number";
}
else
{
echo"Registeration successfull";
}
}
?>

</body>
</html>
