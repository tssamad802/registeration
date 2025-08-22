<?php
require_once 'includes/config.session.inc.php';
require_once 'includes/view.php';
$view = new view();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

  <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-sm text-center">
    <h2 class="text-2xl font-bold mb-4">Forgot Password</h2>
    <p class="text-gray-600 mb-6">Enter your email to receive a password reset link.</p>
    
    <form action="includes/forget.inc.php" method="POST" class="space-y-4">
      <input type="text" name="email" placeholder="you@example.com" autocomplete="off" 
             class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      
      <button type="submit"
              class="w-full bg-blue-500 text-white py-3 rounded-lg hover:bg-blue-600 transition">
        Send Reset Link
      </button>
    </form>

    <p class="text-sm text-gray-500 mt-4">
      Remember your password? <a href="login.php" class="text-blue-500 hover:underline">Login</a>
    </p>

    <?php $view->forget_errors(); ?>
    <?php $view->wrong_info_by_forget(); ?>
  </div>

</body>
</html>
