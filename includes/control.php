<?php
class controller extends model{

	public function is_empty_inputs_register(string $name, string $email, string $password) {
		return empty($name) || empty($email) || empty($password);
	}

	public function is_invalid_name(string $name) {
		return !preg_match("/^[a-zA-Z ]/", $name);
	}

	public function is_invalid_email(string $email) {
		return !filter_var($email, FILTER_VALIDATE_EMAIL);
	}

	public function is_invalid_password(string $password) {
		return strlen($password) != 10;
	}

	public function is_empty_token($token) {
		return empty($token);
	}

	public function is_empty_inputs($email, $password) {
		return empty($email) || empty($password);
	}

	public function is_empty_input_forget(string $email) {
		return empty($email);
	}

	public function is_empty_inputs_new_pwd($new_password, $confirm_password) {
		return empty($new_password) || empty($confirm_password);
	}

	// confirm password does not match
	public function confirm_pwd($new_password, $confirm_password) {
		return $new_password != $confirm_password;
	}
}
?>