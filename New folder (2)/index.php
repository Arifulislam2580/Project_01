<!DOCTYPE html>
<html>
  <head>
    <title>Online Restaurant</title>
    <style>
      body,
      html {
        height: 100%;
        margin: 0;
        font-family: Arial, sans-serif;
      }
      .bg {
        background-image: url("home.jpg");
        height: 100%;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        position: relative;
        color: white;
      }
      .centered-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
      }
      h1 {
        color: #fff;
      }
      p {
        color: #f8f8f8;
      }
      .link-btn {
        display: inline-block;
        background-color: #4caf50;
        color: white;
        padding: 14px 20px;
        margin: 8px 0;
        border: none;
        cursor: pointer;
        border-radius: 4px;
        text-decoration: none;
        text-align: center;
      }
      .link-btn:hover {
        background-color: #45a049;
      }
    </style>
  </head>
  <body>
    <div class="bg">
      <div class="centered-content">
        <h1>Online Restaurant</h1>
        <p>Welcome to our restaurant</p>
        <a href="login.html" class="link-btn">Login</a>
        <a href="reg.html" class="link-btn">Registration</a>
      </div>
    </div>
  </body>
</html>
