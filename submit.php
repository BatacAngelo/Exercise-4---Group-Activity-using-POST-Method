<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $message = htmlspecialchars($_POST['message']);

    echo "<h2>Data Received via POST</h2>";
    echo "Group Member: " . $name . "<br>";
    echo "Message: " . $message . "<br>";
} else {
    echo "Invalid request!";
}
?>