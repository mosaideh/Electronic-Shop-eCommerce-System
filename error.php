<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

// Get the error message from the URL
$errorMessage = htmlspecialchars($_GET['message'] ?? 'An unknown error occurred.');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fcd7da;
            color: #721c24;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);
        }

        h1 {
            font-size: 24px;
            margin-top: 0;
        }

        p {
            font-size: 18px;
        }

        a {
            color: #004085;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Error</h1>
        <p><?php echo $errorMessage; ?></p>
        <p><a href="home.php">Return to Home</a></p>
    </div>
</body>

</html>