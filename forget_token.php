<?php
require_once 'includes/config.session.inc.php';
require_once 'includes/view.php';

$view = new view();

if (!isset($_SESSION['forget_id']) && !isset($_SESSION['forget_email'])):
    header('Location: ./login.php');
    exit;
else:
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OTP Verification</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

  <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-sm text-center">
    <h2 class="text-2xl font-bold mb-4">Verify OTP</h2>
    <p class="text-gray-600 mb-6">Please enter the 6-digit OTP we sent to <span><?php $view->forget_info(); ?></span><p>
    
    <form action="includes/forget_token.inc.php" method="POST" class="space-y-4">
      <input type="text" name="token" placeholder="Enter OTP"
             class="w-full px-4 py-3 border rounded-lg text-center tracking-widest text-xl focus:outline-none focus:ring-2 focus:ring-blue-400">
      
      <button type="submit"
              class="w-full bg-blue-500 text-white py-3 rounded-lg hover:bg-blue-600 transition">
        Verify
      </button>
    </form>

    <p class="text-sm text-gray-500 mt-4">
      Didn't receive the OTP? <a href="#" class="text-blue-500 hover:underline">Resend</a>
    </p>
    <?php $view->forget_token_errors(); ?>
    <?php $view->wrong_info_by_forget(); ?>
  </div>
</body>
</html>
<?php endif; ?>