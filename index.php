<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Link shortener</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <h1>Link shortener</h1>
    <form id="urlForm">
        <input type="text" id="originalUrl" placeholder="Enter original URL" required>
        <button type="submit">Short</button>
    </form>
    <div id="shortUrl"></div>

    <script>
        $(document).ready(function() {
            $('#urlForm').on('submit', function(e) {
                e.preventDefault();
                var originalUrl = $('#originalUrl').val();
                $.ajax({
                    type: 'POST',
                    url: './src/ShortService.php',
                    data: {
                        url: originalUrl
                    },
                    success: function(response) {
                        $('#shortUrl').html('Short link is: <a href="' + response + '" target="_blank" >' + response + '</a>');
                    },
                    error: function() {
                        $('#shortUrl').html('Error! The link is entered incorrectly.');
                    }
                });
            });
        });
    </script>
</body>

</html>

<?php

require_once './config/connections.php';

$shortCode = basename(parse_url('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], PHP_URL_PATH));

if (!empty($shortCode)) {
    $stmt = $connection->prepare("SELECT original_url FROM links WHERE short_code = :short_code");
    $stmt->bindParam(':short_code', $shortCode);
    $stmt->execute();
    $url = $stmt->fetchColumn();

    // if there is a shortened link, then we redirect
    if ($url) {
        header("Location: $url");
        exit();
    } else {
        // if not, then we send the user to the main page
        header("Location: http://" . $_SERVER['HTTP_HOST'] . "");
    }
}

?>