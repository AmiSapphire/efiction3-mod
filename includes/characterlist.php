<?php
define("_BASEDIR", "../");
include("../config.php");
include("../includes/dbfunctions.php");
list($tableprefix, $lang) = dbrow(dbquery("SELECT tableprefix, language FROM ".$settingsprefix."fanfiction_settings WHERE sitekey = '$sitekey'"));
define("TABLEPREFIX", $tableprefix);
include(_BASEDIR."languages/$lang.php");
//header("Content-Type: text/html; charset=".CHARSET,true);
include("../includes/queries.php");
// Checks that the given $num is actually a number.  Used to help prevent XSS attacks.
function isNumber($num) {
	if(empty($num)) return false;
	return (preg_match("/^[0-9]+$/", $num) || $num == "-1" ? true : false);
}

$catid = isset($_GET['catid']) && is_string($_GET['catid']) ? explode(',', $_GET['catid']) : array('-1');
$catid = array_filter($catid, function($id) { return $id === '-1' || preg_match('/^[0-9]+$/D', $id); });
if(!$catid) $catid = array('-1');
$characters = dbquery("SELECT * FROM ".TABLEPREFIX."fanfiction_characters WHERE catid IN (".implode(',', $catid).") ORDER BY charname");
if(!isset($_GET['element']) || !is_string($_GET['element']) || !preg_match('/^[A-Za-z_][A-Za-z0-9_.-]*$/D', $_GET['element'])) $_GET['element'] = '';
echo "var element = '".addslashes($_GET['element'])."';\n";
$x = 0;
$find = array ('"', chr(150), chr(147), chr(148), chr(146));
$replace = array ('\"', "-", "\"", "\"", "'");
while($char = dbassoc($characters)) {
	echo "characters[$x] = new Array(".$char['charid'].", \"". str_replace($find, $replace, stripslashes($char['charname'])) ."\");\r\n";
	$x++;
}
?>
