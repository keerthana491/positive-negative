<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $password = $_POST["password"];
    $gender = $_POST["gender"] ?? "";
    $department = $_POST["department"];
    $address = $_POST["address"];
    $hobbies = $_POST["hobbies"] ?? [];

    if (empty($name) || empty($password) || empty($gender) ||
        empty($department) || empty($address) || empty($hobbies)) {

        echo "<h2>Form Submission Failed</h2>";
        echo "Please fill in all the fields.";

    } else {

        echo "<h2>Form Submitted Successfully</h2>";
        echo "Name: $name <br>";
        echo "Password: $password <br>";
        echo "Gender: $gender <br>";
        echo "Hobbies: " . implode(", ", $hobbies) . "<br>";
        echo "Department: $department <br>";
        echo "Address: $address";

    }

} else {
    echo "Invalid Request.";
}

?>
       
   

   
