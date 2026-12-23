<?php
// Cookie section

function session_settings_start() {
	// we will keep using ini_set here, unlike other forks, as setting session cookie
	// params with cookie lifetime was historically bugged; not sure if it was ever fixed
	ini_set('session.use_cookies', '1');
	// messing with this setting in PHP 8.4.0 and newer trips up a deprecation
	// notice; should be 1 there anyway
	ini_set('session.use_only_cookies', '1');
	ini_set('session.use_strict_mode', '1');
	// messing with this setting in version 8.4.0 and newer trips up a deprecation
	// notice; should be 0 there anyway
	ini_set('session.use_trans_sid', '0');
	//ini_set('session.cookie_lifetime', '0');
	ini_set('session.name', 'eFiction3Mod');
	ini_set('session.cookie_path', ''.basename(__DIR__).'');
	$securecookiecheck = in_array(strtolower((string)(isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : '')), array('on', '1'), true);
	if ($securecookiecheck === true)  {
		ini_set('session.cookie_secure', '1');
	}
	else ini_set('session.cookie_secure', '0');
	ini_set('session.cookie_httponly', '1');
	if (version_compare(PHP_VERSION, '7.3.0', '>=')) {
		ini_set('session.cookie_samesite', 'Lax');
	}
	//ini_set('session.gc_maxlifetime', '86400');
	return session_start();
}

?>
