<?php

$googleScriptUrl = "https://script.google.com/macros/s/AKfycbwCjUY4o2aL0rS1OVq6nLwEBFZ2F-IAmENSwzESlIaw0ebSoJBID5kFWZfoRmZp6f-Yqw/exec";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $services = $_POST["services"];
    $message = $_POST["message"];

    $data = [
        "name" => $name,
        "phone" => $phone,
        "email" => $email,
        "services" => $services,
        "message" => $message
    ];

    $jsonData = json_encode([
        "name" => $name,
        "phoneNumber" => $phone,
        "mailId" => $email,
        "service" => $services,
        "project" => $message
    ]);

    $url = $googleScriptUrl;

    $options = [
        "http" => [
            "header"  => "Content-type: application/json",
            "method"  => "POST",
            "content" => $jsonData,
        ]
    ];

    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    if ($result) {
        header("Location: thankyou.php");
        exit();
    } else {
        echo "error";
    }
}
?>
