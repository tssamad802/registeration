<?php
require_once 'includes/view.php';
$view = new view();
if (isset($_SESSION['user_id']) && isset($_SESSION['user_name'])):
  header('Location: ./home.php');
  exit;

else:
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

  <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-sm">
    <h2 class="text-2xl font-bold text-center mb-6">Login</h2>
    
    <form action="includes/login.inc.php" method="POST" class="space-y-4">
      
      <!-- Email -->
      <div>
        <label for="email" class="block text-gray-700">Email</label>
        <input type="text" id="email" name="email" placeholder="you@example.com" autocomplete="off" 
               class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">
      </div>
      
      <!-- Password -->
      <div>
        <label for="password" class="block text-gray-700">Password</label>
        <input type="text" id="password" name="password" placeholder="Enter Password" autocomplete="off" 
               class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">
        <!-- Forgot Password Link -->
        <div class="text-right mt-1">
          <a href="./forget.php" class="text-sm text-blue-500 hover:underline">Forgot Password?</a>
        </div>
      </div>
      
      <!-- Submit -->
      <button type="submit"
              class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition-colors">
        Login
      </button>
      
    </form>

    <p class="text-sm text-gray-500 text-center mt-4">Don't have an account? <a href="index.php" class="text-green-500 hover:underline">Register</a></p>
    <?php $view->login_errors(); ?>
    <?php $view->wrong_login(); ?>
  </div>

</body>
</html>
<?php
endif;
?>