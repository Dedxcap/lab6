<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome</title>
</head>
<body>
  <h1>Form Submission Results</h1>
  <p>First Name: <?php echo $_POST["firstName"]; ?></p>
  <p>Last Name: <?php echo $_POST["lastName"]; ?></p>
  <p>Street Address: <?php echo $_POST["street"]; ?></p>
  <p>City: <?php echo $_POST["city"]; ?></p>
  <p>State: <?php echo $_POST["state"]; ?></p>
  <p>Zip: <?php echo $_POST["zip"]; ?></p>
  <p>Phone: <?php echo $_POST["phone"]; ?></p>
  <p>Email: <?php echo $_POST["email"]; ?></p>
  <p>Comments: <?php echo $_POST["comments"]; ?></p>
</body>
</html>