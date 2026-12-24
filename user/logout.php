<?php
if(!defined("_LOGOUTCHECK")) exit( );
	define("_BASEDIR", "");
	include("config.php");
	// as of CVE-2026-115560, you can no longer set these settings if
	// session.upload_progress.enabled is set to 'On'
	$sessionuploadprogress = ini_get('session.upload_progress.enabled');
	if ($sessionuploadprogress == false) {
		session_name('eFiction3Mod');
		session_start( );
	}
	else session_start( );
	require_once(_BASEDIR.'includes/session_cookies.php');
	if (session_status() === PHP_SESSION_ACTIVE) {
		foreach ($_SESSION as $VarName => $Value)  { 
			if(substr($VarName, 0, strlen($sitekey)) == $sitekey) {
				// Original code preserved the selected skin through logout if ever set during login
				// This is blown away with the current regeneration behavior, making this line useless now
				if(strpos($VarName, "skin")) continue;
				$_SESSION[$VarName] = "";
				unset($_SESSION[$VarName]);
				unset($_COOKIE[$VarName]);
				setcookie($VarName, '', time() - 1000, ''.basename(__DIR__).'', '', '' );
			}
		} 
		//this gets rid of the cookie in the client's browser upon logout (or it should, yes...)
		setcookie(session_name(), '', time() - 1000, ''.basename(__DIR__).'', '', '' );
		foreach ($_COOKIE as $VarName => $Value)  { 
			if(substr($VarName, 0, strlen($sitekey)) == $sitekey) {
				unset($_COOKIE[$VarName]);
				setcookie($VarName, "", time() - 1000, ''.basename(__DIR__).'', '', '' );
			}
		}
	}
	// now to remove the session info from the server from there, post-logout, a new session ID is used
	// session_regenerate_id() alone does not immediately remove the info stored in the session cookie
	// from the server; the setcookie session_name() does that along with this line
	session_destroy();
require_once("header.php");
//make a new TemplatePower object
if(file_exists("$skindir/default.tpl")) $tpl = new TemplatePower( "$skindir/default.tpl" );
else $tpl = new TemplatePower("default_tpls/default.tpl");
if(file_exists("$skindir/listings.tpl")) $tpl->assignInclude( "listings", "./$skindir/listings.tpl" );
else $tpl->assignInclude( "listings", "./default_tpls/listings.tpl" );
include("includes/pagesetup.php");

$output .= write_message(_ACTIONSUCCESSFUL);
$tpl->assign("output", $output);
$tpl->printToScreen( );
exit( );
?>
