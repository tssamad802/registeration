<?php
require_once 'config.session.inc.php';

class view {

	public function register_errors() {
		if (isset($_SESSION['register_errors'])) {
			$errors = $_SESSION['register_errors'];
			echo '<br>';
			foreach ($errors as $error) {
				echo "<p class='flex items-center gap-2 bg-red-100 border border-red-300 text-red-700 px-4 py-2 mb-2 rounded-lg text-sm'>
				<svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 text-red-500 flex-shrink-0\" viewBox=\"0 0 20 20\" fill=\"currentColor\">
				<path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11.25a.75.75 0 011.5 0v4.5a.75.75 0 01-1.5 0v-4.5zM10 13a1 1 0 100 2 1 1 0 000-2z\" clip-rule=\"evenodd\" />
            </svg>
            " . $error . "
          </p>";
			}
			unset($_SESSION['register_errors']);
		}
	}

	public function token_errors() {
		if (isset($_SESSION['token_errors'])) {
			$errors = $_SESSION['token_errors'];
			echo '<br>';
			foreach ($errors as $error) {
				echo "<p class='flex items-center gap-2 bg-red-100 border border-red-300 text-red-700 px-4 py-2 mb-2 rounded-lg text-sm'>
				<svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 text-red-500 flex-shrink-0\" viewBox=\"0 0 20 20\" fill=\"currentColor\">
				<path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11.25a.75.75 0 011.5 0v4.5a.75.75 0 01-1.5 0v-4.5zM10 13a1 1 0 100 2 1 1 0 000-2z\" clip-rule=\"evenodd\" />
            </svg>
            " . $error . "
          </p>";
			}
			unset($_SESSION['token_errors']);
		}
	}

	public function wrong_token_error() {
		if (isset($_SESSION['wrong_token_error'])) {
			$error = $_SESSION['wrong_token_error'];
			echo '<br>';
				echo "<p class='flex items-center gap-2 bg-red-100 border border-red-300 text-red-700 px-4 py-2 mb-2 rounded-lg text-sm'>
				<svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 text-red-500 flex-shrink-0\" viewBox=\"0 0 20 20\" fill=\"currentColor\">
				<path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11.25a.75.75 0 011.5 0v4.5a.75.75 0 01-1.5 0v-4.5zM10 13a1 1 0 100 2 1 1 0 000-2z\" clip-rule=\"evenodd\" />
            </svg>
            " . $error . "
          </p>";
			unset($_SESSION['wrong_token_error']);
		}
	}

	public function login_errors() {
		if (isset($_SESSION['login_errors'])) {
			$errors = $_SESSION['login_errors'];
			echo '<br>';
			foreach ($errors as $error) {
				echo "<p class='flex items-center gap-2 bg-red-100 border border-red-300 text-red-700 px-4 py-2 mb-2 rounded-lg text-sm'>
				<svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 text-red-500 flex-shrink-0\" viewBox=\"0 0 20 20\" fill=\"currentColor\">
				<path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11.25a.75.75 0 011.5 0v4.5a.75.75 0 01-1.5 0v-4.5zM10 13a1 1 0 100 2 1 1 0 000-2z\" clip-rule=\"evenodd\" />
            </svg>
            " . $error . "
          </p>";
			}
			unset($_SESSION['login_errors']);
		}
}

   public function wrong_login() {
		if (isset($_SESSION['wrong_login'])) {
			$error = $_SESSION['wrong_login'];
			echo '<br>';
				echo "<p class='flex items-center gap-2 bg-red-100 border border-red-300 text-red-700 px-4 py-2 mb-2 rounded-lg text-sm'>
				<svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 text-red-500 flex-shrink-0\" viewBox=\"0 0 20 20\" fill=\"currentColor\">
				<path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11.25a.75.75 0 011.5 0v4.5a.75.75 0 01-1.5 0v-4.5zM10 13a1 1 0 100 2 1 1 0 000-2z\" clip-rule=\"evenodd\" />
            </svg>
            " . $error . "
          </p>";
			unset($_SESSION['wrong_login']);
		}
	}

	public function login_user() {
		if (
			isset($_SESSION['user_id']) &&
			isset($_SESSION['user_name'])
		) {
			$login_user = $_SESSION['user_name'];
			echo "<span class='text-blue-600 font-extrabold'>" . $login_user . "</span>";
		}
	}


	public function forget_errors() {
		if (isset($_SESSION['forget_errors'])) {
			$errors = $_SESSION['forget_errors'];
			echo '<br>';
			foreach ($errors as $error) {
				echo "<p class='flex items-center gap-2 bg-red-100 border border-red-300 text-red-700 px-4 py-2 mb-2 rounded-lg text-sm'>
				<svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 text-red-500 flex-shrink-0\" viewBox=\"0 0 20 20\" fill=\"currentColor\">
				<path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11.25a.75.75 0 011.5 0v4.5a.75.75 0 01-1.5 0v-4.5zM10 13a1 1 0 100 2 1 1 0 000-2z\" clip-rule=\"evenodd\" />
            </svg>
            " . $error . "
          </p>";
			}
			unset($_SESSION['forget_errors']);
		}
	}

	 public function wrong_info_by_forget() {
		if (isset($_SESSION['wrong_info_by_forget'])) {
			$error = $_SESSION['wrong_info_by_forget'];
			echo '<br>';
				echo "<p class='flex items-center gap-2 bg-red-100 border border-red-300 text-red-700 px-4 py-2 mb-2 rounded-lg text-sm'>
				<svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 text-red-500 flex-shrink-0\" viewBox=\"0 0 20 20\" fill=\"currentColor\">
				<path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11.25a.75.75 0 011.5 0v4.5a.75.75 0 01-1.5 0v-4.5zM10 13a1 1 0 100 2 1 1 0 000-2z\" clip-rule=\"evenodd\" />
            </svg>
            " . $error . "
          </p>";
			unset($_SESSION['wrong_info_by_forget']);
		}
	}

	public function forget_info() {
		if (isset($_SESSION['forget_id']) && isset($_SESSION['forget_email'])) {
			$id = $_SESSION['forget_id'];
			$email = $_SESSION['forget_email'];
			echo $email;
		}
	}

	public function forget_token_errors() {
		if (isset($_SESSION['forget_token'])) {
			$errors = $_SESSION['forget_token'];
			echo '<br>';
			foreach ($errors as $error) {
				echo "<p class='flex items-center gap-2 bg-red-100 border border-red-300 text-red-700 px-4 py-2 mb-2 rounded-lg text-sm'>
				<svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 text-red-500 flex-shrink-0\" viewBox=\"0 0 20 20\" fill=\"currentColor\">
				<path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11.25a.75.75 0 011.5 0v4.5a.75.75 0 01-1.5 0v-4.5zM10 13a1 1 0 100 2 1 1 0 000-2z\" clip-rule=\"evenodd\" />
            </svg>
            " . $error . "
          </p>";
			}
			unset($_SESSION['forget_token']);
		}
	}

	public function new_pwd_errors() {
	if (isset($_SESSION['new_pwd_errors'])) {
		$errors = $_SESSION['new_pwd_errors'];
		echo '<br>';
		foreach ($errors as $error) {
			echo "<p class='flex items-center gap-2 bg-red-100 border border-red-300 text-red-700 px-4 py-2 mb-2 rounded-lg text-sm'>
			<svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 text-red-500 flex-shrink-0\" viewBox=\"0 0 20 20\" fill=\"currentColor\">
			<path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11.25a.75.75 0 011.5 0v4.5a.75.75 0 01-1.5 0v-4.5zM10 13a1 1 0 100 2 1 1 0 000-2z\" clip-rule=\"evenodd\" />
        </svg>
        " . $error . "
      </p>";
		}
		unset($_SESSION['new_pwd_errors']);
	}
}
}
?>