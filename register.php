

<html>
<head>
    <title>Registration Form</title>

    <style>
        body {
            background-color: #07222E;
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .container {
            width: 400px;
            margin: 60px auto;
            padding: 25px;
            background-color: beige;
            border-radius: 15px;
            box-shadow: 0px 0px 15px gray;
        }

        h2 {
            color: #0A0B2E;
        }

        form {
            color: #0A0B2E;
            text-align: left;
            font-family: Arial, sans-serif;
        }

        input[type="text"],
        input[type="password"],
        textarea,
        select {
            width: 95%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid gray;
            border-radius: 5px;
            box-sizing: border-box;
        }

        textarea {
            height: 80px;
        }

        input[type="radio"] {
            margin: 10px 5px;
        }

        input[type="submit"] {
            background-color: #7FA5B8;
            color: #0A0B2E;
            padding: 10px 25px;
            border: 1.9px solid gray;
            border-radius: 5px;
            cursor: pointer;
            display: block;
            margin: auto;
        }

        input[type="submit"]:hover {
            background-color: lightblue;
        }

        h3 {
            color: #0A0B2E;
        }

        .result {
            color: #0A0B2E;
            text-align: center;
            line-height: 1.8;
        }

        .error {
            color: red;
            font-size: small;
        }
    </style>
</head>

<body>

<div class="container">

<h2>STUDENT REGISTRATION FORM</h2>

<form method="POST" action="">

    Name:<br>
    <input type="text" name="name" placeholder="Name"><br><br>

    Phone:<br>
    <input type="text" name="phone"><br><br>

    Email:<br>
    <input type="text" name="email"><br><br>

    Address:<br>
    <textarea name="address"></textarea><br><br>

    Qualification:<br>
    <select name="qlf">
        <option value="">Select a Qualification</option>
        <option value="B">Bachelor's Degree</option>
        <option value="M">Master's Degree</option>
    </select><br><br>

    Password:<br>
    <input type="password" name="pass"><br><br>

    Confirm Password:<br>
    <input type="password" name="cpass"><br><br>

    <input type="submit" name="submit" value="Register">

</form>

<?php

if(isset($_POST['submit']))
{
    $name = $_POST['name'] ?? "";
    $phone = $_POST['phone'] ?? "";
    $email = $_POST['email'] ?? "";
    $address = $_POST['address'] ?? "";
    $qlf = $_POST['qlf'] ?? "";
    $pass = $_POST['pass'] ?? "";
    $cpass = $_POST['cpass'] ?? "";

    $errors = [];

    if(empty($name))
        $errors['name'] = "Name is required";

    if(empty($phone))
        $errors['phone'] = "Phone is required";
    elseif(!preg_match("/^[0-9]{10}$/", $phone))
        $errors['phone'] = "Phone must be 10 digits";

    if(empty($email) ||
       !filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors['email'] = "Valid email is required";

    if(empty($qlf))
        $errors['qlf'] = "Qualification is required";

    if(empty($address))
        $errors['address'] = "Address is required";

    if(empty($pass) || empty($cpass))
        $errors['pass'] = "Password is required";
    elseif($pass != $cpass)
        $errors['cpass'] = "Passwords do not match";
    elseif(strlen($pass) < 8)
        $errors['pass'] = "Password must be at least 8 characters";

    if(!empty($errors))
    {
        foreach($errors as $msg)
        {
            echo "<p class='error'>$msg</p>";
        }
    }
    else
    {
        echo "<div class='result'>";
        echo "<h3>Registration Successful</h3>";

        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Phone: " . htmlspecialchars($phone) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Address: " . htmlspecialchars($address) . "<br>";

        if($qlf == "B")
            $qlf = "Bachelor's Degree";
        else
            $qlf = "Master's Degree";

        echo "Qualification: " . htmlspecialchars($qlf) . "<br>";

        echo "</div>";
    }
}

?>

</div>

</body>
</html>
