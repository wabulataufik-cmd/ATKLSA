<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #ffffff; /* background putih */
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
       background-image: url('Subject Background Design.jpg');
    }

    .login-container {
      background: #f9f9f9;
      padding: 60px 40px;
      border-radius: 10px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
      width: 320px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
      color: #333;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      outline: none;
      transition: 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #dodgerblue;
      box-shadow: 0 0 5px rgba(79, 70, 229, 0.3);
    }

    button {
      width: 100%;
      padding: 10px;
      background: deepskyblue;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s;
    }

    button:hover {
      background: dodgerblue;
    }

    .link {
      margin-top: 15px;
      display: block;
      font-size: 14px;
      color: #4f46e5;
      text-decoration: none;
    }

    .link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login</h2>
    <form action="login.php" method="post">
      <input type="text" name="username" placeholder="Username" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Masuk</button>
 
    </form>
  </div>
</body>
</html>
