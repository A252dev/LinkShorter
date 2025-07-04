<?php

require_once '../config/connections.php';

if (isset($_POST['url'])) {

    if (!str_contains($_POST['url'], "http")) {
        throw new Exception('Error! The link is entered incorrectly.');
        exit();
    }

    $originalUrl = $_POST['url'];
    $shortCode = generateShortCode(5); // 5 characters by default, if desired, you can generate a larger number

    $haveCode = false;
    while (!$haveCode) {

        $checkStmt = $connection->prepare("SELECT short_code FROM links WHERE short_code = :short_code");
        $checkStmt->bindParam(':short_code', $shortCode);
        $checkStmt->execute();

        // we write unique codes into the database
        if (empty($checkStmt->fetchColumn())) {

            $stmt = $connection->prepare("INSERT INTO links (original_url, short_code) VALUES (:original_url, :short_code)");
            $stmt->bindParam(':original_url', $originalUrl);
            $stmt->bindParam(':short_code', $shortCode);

            $stmt->execute();
            break;
        } else {
            $haveCode = true;
            continue;
        }
    }
    echo 'http://' . $_SERVER['HTTP_HOST'] . "/$shortCode";
}

function generateShortCode($length): string
{
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}
