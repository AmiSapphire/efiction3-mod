<?php
// Cookie section

// handles initial session settings so it won't be duplicated
function initial_session_settings() {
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
	// this setting should technically be set in either the following:
	// php.ini, .htaccess, or .user.ini; otherwise uncomment
	//ini_set('session.gc_maxlifetime', '2592000');

	return true;
}

// handles both authenticated regular sessions and remember me sessions
function session_settings_start() {
	// shorthand for initial session settings
	initial_session_settings();
	
	// 14-day value session cookie for authenticated remember me sessions
	if (isset($_POST['cookiecheck'])) {
		ini_set('session.cookie_lifetime', '1209600');
	}
	// 1-day default value session cookie for authenticated remember me sessions
	// you may override the regular session initial lifetime cookie value in this else
	// statement - otherwise it uses the value set in a set ini file [using '0' is no
	// longer advised]
	else ini_set('session.cookie_lifetime', '86400');

	return session_start();
}

// handles unauthenticated sessions and logged out status
function session_settings_logged_out() {
	// shorthand for initial session settings
	initial_session_settings();
	
	// 30-day value session cookie for unauthenticated sessions
	ini_set('session.cookie_lifetime', '2592000');

	return session_start();
}

// handles regular authenticated session cookie extension and expiration behavior
function session_retime() {
	// setup for sitekey info
	include(_BASEDIR.'config.php');
	$sitekeygrab = dbquery("SELECT sitekey from ".$settingsprefix."fanfiction_settings");
	$sitekeyarray = dbassoc($sitekeygrab);
	$sitekey = implode("",$sitekeyarray);

	// shorthand for hardening remember me cookie checks
	if(isset($_COOKIE[$sitekey."_useruid"]) && !empty($_COOKIE[$sitekey."_useruid"]) && 
	  is_string($_COOKIE[$sitekey."_useruid"]))
		$cookieuseruid = $_COOKIE[$sitekey."_useruid"];
	if(isset($_SESSION[$sitekey."_useruid"]) && !empty($_SESSION[$sitekey."_useruid"]) && 
	  is_string($_SESSION[$sitekey."_useruid"]))
		$sessionuseruid = $_SESSION[$sitekey."_useruid"];
	if(isset($_COOKIE[$sitekey."_salt"]) && !empty($_COOKIE[$sitekey."_salt"]) && 
	  is_string($_COOKIE[$sitekey."_salt"]))
		$cookiesalt = $_COOKIE[$sitekey."_salt"];
	if(isset($_SESSION[$sitekey."_salt"]) && !empty($_SESSION[$sitekey."_salt"]) && 
	  is_string($_SESSION[$sitekey."_salt"]))
		$sessionsalt = $_SESSION[$sitekey."_salt"];
	
	// harden the remember me cookie check against the current regular session
	if ((!isset($cookieuseruid) && (isset($sessionuseruid) && (!empty($sessionuseruid)))) &&
	  (!isset($cookiesalt) && (isset($sessionsalt) && (!empty($sessionsalt))))) {
		// used if upgrading from a version that does not use _last_activity
		if(empty($_SESSION[$sitekey."_last_activity"])) $_SESSION[$sitekey."_last_activity"] = time();
		// extend session after 1 hour has elapsed (but is just under the 24 hour expiration)
		if ((time() - $_SESSION[$sitekey."_last_activity"] > 3600) && (time() - $_SESSION[$sitekey."_last_activity"] < 86400))  {
			session_regenerate_id(true);
			$securecookiecheck = in_array(strtolower((string)(isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : '')), array('on', '1'), true);
			if (version_compare(PHP_VERSION, '7.3.0', '>=')) {
				setcookie(session_name(), session_id(), array('expires' => time()+60*60*24, 'path' => ''.basename(__DIR__).'', 'secure' => $securecookiecheck || (bool)ini_get('session.cookie_secure'), 'httponly' => true, 'samesite' => 'Lax'));
				}
			else setcookie(session_name(), session_id(), time()+60*60*24, ''.basename(__DIR__).'', '', $securecookiecheck || (bool)ini_get('session.cookie_secure'), true);
			$_SESSION[$sitekey."_last_activity"] = time();
		}
		// expire session after 24 hours have elapsed
		else if (time() - $_SESSION[$sitekey."_last_activity"] > 86400) {
			$securecookiecheck = in_array(strtolower((string)(isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : '')), array('on', '1'), true);
			if (version_compare(PHP_VERSION, '7.3.0', '>=')) {
				setcookie(session_name(), session_id(), array('expires' => time()-1000, 'path' => ''.basename(__DIR__).'', 'secure' => $securecookiecheck || (bool)ini_get('session.cookie_secure'), 'httponly' => true, 'samesite' => 'Lax'));
				}
			else setcookie(session_name(), session_id(), time()-1000, ''.basename(__DIR__).'', '', $securecookiecheck || (bool)ini_get('session.cookie_secure'), true);
			session_destroy();
		}
	return true;
	}
}

// handles 'remember me' authenticated session cookie extension behavior
function session_remember_me_retime() {
	// setup for sitekey info
	include(_BASEDIR.'config.php');
	$sitekeygrab = dbquery("SELECT sitekey from ".$settingsprefix."fanfiction_settings");
	$sitekeyarray = dbassoc($sitekeygrab);
	$sitekey = implode("",$sitekeyarray);

	// shorthand for hardening remember me cookie checks
	if(isset($_COOKIE[$sitekey."_useruid"]) && !empty($_COOKIE[$sitekey."_useruid"]) && 
	  is_string($_COOKIE[$sitekey."_useruid"]))
		$cookieuseruid = $_COOKIE[$sitekey."_useruid"];
	if(isset($_SESSION[$sitekey."_useruid"]) && !empty($_SESSION[$sitekey."_useruid"]) && 
	  is_string($_SESSION[$sitekey."_useruid"]))
		$sessionuseruid = $_SESSION[$sitekey."_useruid"];
	if(isset($_COOKIE[$sitekey."_salt"]) && !empty($_COOKIE[$sitekey."_salt"]) && 
	  is_string($_COOKIE[$sitekey."_salt"]))
		$cookiesalt = $_COOKIE[$sitekey."_salt"];
	if(isset($_SESSION[$sitekey."_salt"]) && !empty($_SESSION[$sitekey."_salt"]) && 
	  is_string($_SESSION[$sitekey."_salt"]))
		$sessionsalt = $_SESSION[$sitekey."_salt"];

	// harden the remember me cookie check against the current remember me session
	if ((isset($cookieuseruid) && (!empty($cookieuseruid)) && ($cookieuseruid === $sessionuseruid)) &&
	  (isset($cookiesalt) && (!empty($cookiesalt)) && ($cookiesalt === $sessionsalt))) {
		// used if upgrading from a version that does not use _last_activity
		if(empty($_SESSION[$sitekey."_last_activity"])) $_SESSION[$sitekey."_last_activity"] = time();
		// extend session after 24 hours have elapsed (no forced expiration)
		if ((time() - $_SESSION[$sitekey."_last_activity"] > 86400) && (time() - $_SESSION[$sitekey."_last_activity"] < 1296000)) {
			session_regenerate_id(true);
			$securecookiecheck = in_array(strtolower((string)(isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : '')), array('on', '1'), true);
			if (version_compare(PHP_VERSION, '7.3.0', '>=')) {
				setcookie(session_name(), session_id(), array('expires' => time()+60*60*24*14, 'path' => ''.basename(__DIR__).'', 'secure' => $securecookiecheck || (bool)ini_get('session.cookie_secure'), 'httponly' => true, 'samesite' => 'Lax'));
				}
			else setcookie(session_name(), session_id(), time()+60*60*24*14, ''.basename(__DIR__).'', '', $securecookiecheck || (bool)ini_get('session.cookie_secure'), true);
			$_SESSION[$sitekey."_last_activity"] = time();
		}
		// remove leftover cookies after 14 days have elapsed
		else if (time() - $_SESSION[$sitekey."_last_activity"] > 1296000) {
			$securecookiecheck = in_array(strtolower((string)(isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : '')), array('on', '1'), true);
			if (version_compare(PHP_VERSION, '7.3.0', '>=')) {
				setcookie(session_name(), session_id(), array('expires' => time()-1000, 'path' => ''.basename(__DIR__).'', 'secure' => $securecookiecheck || (bool)ini_get('session.cookie_secure'), 'httponly' => true, 'samesite' => 'Lax'));
				setcookie($sitekey."_useruid", $cookieuseruid, array('expires' => time()-1000, 'path' => ''.basename(__DIR__).'', 'secure' => $securecookiecheck || (bool)ini_get('session.cookie_secure'), 'httponly' => true, 'samesite' => 'Lax'));
				setcookie($sitekey."_useruid", $cookiesalt, array('expires' => time()-1000, 'path' => ''.basename(__DIR__).'', 'secure' => $securecookiecheck || (bool)ini_get('session.cookie_secure'), 'httponly' => true, 'samesite' => 'Lax'));
				session_destroy();
				}
			else {
				setcookie(session_name(), session_id(), time()-1000, ''.basename(__DIR__).'', '', $securecookiecheck || (bool)ini_get('session.cookie_secure'), true);
				setcookie($sitekey."_useruid", $cookieuseruid, time()-1000, ''.basename(__DIR__).'', '', $securecookiecheck || (bool)ini_get('session.cookie_secure'), true);
				setcookie($sitekey."_salt", $cookiesalt, time()-1000, ''.basename(__DIR__).'', '', $securecookiecheck || (bool)ini_get('session.cookie_secure'), true);
				session_destroy();
			}
		}
	return true;
	}
}
?>
