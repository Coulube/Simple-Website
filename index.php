<!DOCTYPE html>
<html>
<head>
  <title>My Webserver</title>
</head>
<body>
  <h1>Hello from my EC2 Instance!</h1>
  <p>This page is served from: <?php echo $_SERVER['SERVER_ADDR']; ?></p>
</body>
</html>
