<?php
	$cookie_name = "user";
	$cookie_value = "John Doe111";

	setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");

	//print_r($_COOKIE);

	print $_COOKIE['user'];
?>
