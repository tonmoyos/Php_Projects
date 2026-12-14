<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Form</title>

    <!-- CSS File Connect -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="textf">
        <h1>welcome</h1>
        <h3>To</h3>
        <h1>GIM</h1>
    </div>

    <div>
        <button id="breg" type="button" onclick="window.location.href='registration.php'" class="reg-btn">
            Registration
        </button>

        <button id="blogin" type="button" onclick="window.location.href='login.php'" class="reg-btn">
            Login
        </button>
    </div>

    <img id="myImage" src="image/index.jpg" alt="My Picture">

    <!-- JS File Connect -->
    <script src="js/index.js"></script>
</body>
</html>