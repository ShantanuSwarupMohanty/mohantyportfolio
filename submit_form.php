<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    $data = "Name: $name\nEmail: $email\nMessage: $message\n------------------\n";
    file_put_contents("messages.txt", $data, FILE_APPEND);
    echo "<h2 style='text-align:center;color:green;'>💾 Message saved successfully!</h2>";
}
?>
