<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP Form</title>

    <!-- CSS File Connect -->
<!-- CSS File Connect -->
<link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h2>PHP Registration Form</h2>

  <img id="myImage" src="image/index.jpg" alt="My Picture">

    <form method="POST">
        Enter Your Name:
        <input type="text" name="username" required>

        <button type="submit" name="submit">Submit</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['username'];

        echo "<h3>Welcome, " . htmlspecialchars($name) . "!</h3>";
    }
    ?>

</body>
</html>