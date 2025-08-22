<?php
require_once 'includes/config.session.inc.php';
require_once 'includes/view.php';
$view = new view();
if (!isset($_SESSION['user_id']) && !isset($_SESSION['user_name'])):
  header('Location: ./login.php?you_are_not_login_user');
  exit;
else:
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - MyApp</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

  <!-- Navbar -->
  <nav class="bg-white shadow-md">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
      <div class="text-2xl font-bold text-blue-600">myapp</div>
      <div class="space-x-4">
        <a href="#" class="text-gray-700 hover:text-blue-600">Home</a>
        <a href="#" class="text-gray-700 hover:text-blue-600">Features</a>
        <a href="#" class="text-gray-700 hover:text-blue-600">Pricing</a>
        <a href="includes/logout.inc.php" class="text-white bg-blue-500 px-4 py-2 rounded hover:bg-blue-600 transition">Logout</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="bg-white mt-8 rounded-lg shadow-md max-w-6xl mx-auto p-12 text-center">
    <h1 class="text-4xl font-bold mb-4 text-gray-800">Welcome to <?php $view->login_user();?>!</h1>
    <p class="text-gray-600 mb-6">Your personal space to manage your account and explore features effortlessly.</p>
    <a href="#" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition">Get Started</a>
  </section>

  <!-- Features Section -->
  <section class="container mx-auto mt-12 px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition text-center">
      <h3 class="text-xl font-semibold mb-2">Profile Management</h3>
      <p class="text-gray-600">Easily update and manage your personal details securely.</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition text-center">
      <h3 class="text-xl font-semibold mb-2">Secure Messaging</h3>
      <p class="text-gray-600">Send and receive messages safely and quickly.</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition text-center">
      <h3 class="text-xl font-semibold mb-2">Analytics & Reports</h3>
      <p class="text-gray-600">Track your activity and performance with detailed insights.</p>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-white mt-12 shadow-inner">
    <div class="container mx-auto px-6 py-6 text-center text-gray-500">
      &copy; 2025 MyApp. All rights reserved.
    </div>
  </footer>

</body>
</html>
<?php
endif;
?>