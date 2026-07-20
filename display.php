<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];

    if (empty($name) || empty($email)) {

        // Negative Response
        echo "<h2>Form Submission Failed</h2>";
        echo "Please fill in all the fields.";

    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        // Negative Response
        echo "<h2>Invalid Email</h2>";
        echo "Please enter a valid email address.";

    }
    else {

        // Positive Response
        echo "<h2>Form Submitted Successfully</h2>";
        echo "Name: " . $name . "<br>";
        echo "Email: " . $email;

    }

} else {

    echo "Invalid Request.";

}

?>