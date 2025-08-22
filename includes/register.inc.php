<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$name = $_POST['name'];
	$email = $_POST['email'];
	$password = $_POST['password'];

	require_once 'dbh.inc.php';
	require_once 'config.session.inc.php';
	require_once 'model.php';
	require_once 'control.php';

	$db = new database();
	$conn = $db->connection();
	$controller = new controller($conn);

	$token = rand(100000, 999999);
	$subject = "Email Verification";
	$body = "Your Verification Code Is : " . $token;

	try {
		$errors = [];
		if ($controller->is_empty_inputs_register($name, $email, $password)) {
			$errors[] = 'Please fill in all fields!';
		}

		if ($controller->is_invalid_name($name)) {
			$errors[] = 'Enter the full name';
		}

		if ($controller->is_invalid_email($email)) {
			$errors[] = 'Email invalid format';
		}

		if ($controller->is_invalid_password($password)) {
			$errors[] = "Password must be 10 characters";
		}

		if ($controller->is_taken_email($email)) {
			$errors[] = "Email has exists";
		}

		if ($controller->is_taken_password($password)) {
			$errors[] = "Password Has exists";
		}

		if ($errors) {
			$_SESSION['register_errors'] = $errors;
			header("Location: ../index.php?errors");
			exit;
		}

		if ($controller->verify_email($email, $subject, $body)) {
			$_SESSION['name'] = $name;
			$_SESSION['email'] = $email;
			$_SESSION['password'] = $password;
			$controller->token($token);
			header('Location: ../token.php');
			exit;	
		} else {
			echo 'Mail not sent';
		}
	} catch (PDOException $e) {
		die("Query Failed : " . $e->getMessage());
	}
} else {
	header("Location: ../index.php");
	exit;
}
?>