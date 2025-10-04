<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['admin'])) {
    header('location: admin/home.php');
    exit();
}

if (isset($_SESSION['voter'])) {
    header('location: home.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AcadVote - Voter Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
    /* Reset */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(-45deg, #004080, #007bff, #0056b3, #003366);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Floating icons */
    .floating-icons {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      pointer-events: none;
      z-index: 0;
    }

    .floating-icons svg {
      position: absolute;
      width: 35px; height: 35px;
      opacity: 0;
      animation: floatIcon 20s infinite linear;
    }

    @keyframes floatIcon {
      0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
      10% { opacity: 0.4; }
      50% { opacity: 0.7; }
      90% { opacity: 0.4; }
      100% { transform: translateY(-120px) rotate(360deg); opacity: 0; }
    }

    /* Login box */
    .login-box {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(14px);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.25);
      width: 100%;
      max-width: 420px;
      text-align: center;
      animation: slideIn 0.8s ease;
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateY(50px) scale(0.95); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .login-logo {
      margin-bottom: 25px;
      font-size: 28px;
      font-weight: 700;
      color: #fff;
    }

    .login-logo svg {
      margin-bottom: 10px;
      filter: drop-shadow(0 4px 8px rgba(0,0,0,0.4));
    }

    .login-box-msg {
      color: rgba(255,255,255,0.9);
      margin-bottom: 20px;
      font-size: 16px;
    }

    /* Form */
    .form-group {
      position: relative;
      margin-bottom: 25px;
    }

    .form-control {
      width: 100%;
      padding: 14px 12px;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,0.4);
      background: transparent;
      color: #fff;
      font-size: 15px;
      outline: none;
    }

    .form-control:focus {
      border-color: #00ffcc;
      box-shadow: 0 0 8px rgba(0,255,204,0.5);
    }

    .form-group label {
      position: absolute;
      top: 50%;
      left: 12px;
      transform: translateY(-50%);
      font-size: 15px;
      color: rgba(255,255,255,0.7);
      pointer-events: none;
      transition: all 0.3s ease;
      padding: 0 4px;
    }

    .form-control:focus ~ label,
    .form-control:not(:placeholder-shown) ~ label {
      top: -8px;
      left: 10px;
      font-size: 12px;
      color: #00ffcc;
      background: rgba(0,0,0,0.4); /* ✅ fixed transparent tag */
      padding: 2px 6px;
      border-radius: 6px;
    }

    /* Button */
    .btn {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, #28a745, #20c997);
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(40,167,69,0.4);
    }

    .alt-link {
      display: block;
      margin-top: 15px;
      font-size: 14px;
      color: #fff;
      text-decoration: underline;
    }

    /* Toasts */
    .toast-container {
      position: fixed;
      top: 20px; right: 20px;
      z-index: 999;
    }

    .callout {
      padding: 15px 20px;
      margin-bottom: 12px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 500;
      position: relative;
      backdrop-filter: blur(8px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.2);
      animation: slideInRight 0.5s ease;
    }

    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(80px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .callout-danger {
      background: rgba(248,215,218,0.95);
      color: #721c24;
      border-left: 4px solid #dc3545;
    }

    .callout-success {
      background: rgba(212,237,218,0.95);
      color: #155724;
      border-left: 4px solid #28a745;
    }

    .callout-close {
      position: absolute;
      top: 8px; right: 12px;
      cursor: pointer;
      font-weight: bold;
    }
  </style>
</head>
<body>

    <!-- Floating Background Icons -->
    <div class="floating-icons">
        <svg style="left:10%;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12" stroke="white" stroke-width="2" fill="none"/></svg>
        <svg style="left:30%;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2" stroke="white" stroke-width="2" fill="none"/></svg>
        <svg style="left:50%;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12" stroke="white" stroke-width="2" fill="none"/></svg>
    </div>

    <!-- Login Box -->
    <div class="login-box">
        <div class="login-logo">
    <img src="admin/assets/img/E.png" alt="" style="width:100px; height:100px; object-fit:contain;">
    <br> <b>AcadVote</b>
</div>

        <p class="login-box-msg">Voter Login</p>

        <form action="login.php" method="POST">
            <div class="form-group">
                <input type="text" id="voter" class="form-control" name="voter" placeholder=" " required>
                <label for="voter">Voter's ID</label>
            </div>

            <div class="form-group">
                <input type="password" id="password" class="form-control" name="password" placeholder=" " required>
                <label for="password">Password</label>
            </div>

            <button type="submit" class="btn" name="login">Sign In</button>
        </form>

        <a href="voter_register.php" class="alt-link">Don’t have an account? Register</a>
    </div>

    <!-- Toasts -->
    <div class="toast-container">
        <?php
        if (isset($_SESSION['error'])) {
            echo "<div class='callout callout-danger'>
                    <span class='callout-close'>&times;</span>
                    <p>{$_SESSION['error']}</p>
                  </div>";
            unset($_SESSION['error']);
        }

        if (isset($_SESSION['success'])) {
            echo "<div class='callout callout-success'>
                    <span class='callout-close'>&times;</span>
                    <p>{$_SESSION['success']}</p>
                  </div>";
            unset($_SESSION['success']);
        }
        ?>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const callouts = document.querySelectorAll('.callout');
        callouts.forEach(callout => {
            setTimeout(() => {
                callout.style.transition = "all 0.5s ease";
                callout.style.opacity = "0";
                callout.style.transform = "translateX(50px)";
                setTimeout(() => callout.remove(), 500);
            }, 5000);

            const closeBtn = callout.querySelector('.callout-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    callout.style.transition = "all 0.5s ease";
                    callout.style.opacity = "0";
                    callout.style.transform = "translateX(50px)";
                    setTimeout(() => callout.remove(), 500);
                });
            }
        });
    });
    </script>
</body>
</html>
