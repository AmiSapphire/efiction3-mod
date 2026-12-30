<?php

// Some DB functions 
if(!function_exists("dbconnect")) { // just in case.  Some people seemed to be having an issue and this was the easiest fix.

function dbconnect($dbhost, $dbuser, $dbpass, $dbname ) {
	$mysqli_access = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
 
	try
	{
		$mysqli_access = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
	}
	catch (mysqli_sql_exception $e)
	{
		if (mysqli_connect_error())
		{
			include(_BASEDIR . "languages/en.php"); // Because we haven't got a language set yet.
			die(_FATALERROR . " " . _NOTCONNECTED);
		}
	}
	//mysqli_query($mysql_access, "SET SESSION sql_mode = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION'");
	//mysqli_query($mysqli_access, "SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");
	// MariaDB seems to disable ONLY_FULL_GROUP_BY strict mode by default - needed for MySQL 8.0 and above...
	// HIGH_NOT_PRECEDENCE was part of MYSQL40 compat mode
	mysqli_query($mysqli_access, "SET SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION,HIGH_NOT_PRECEDENCE'");

	// comment UTF8 and uncomment UTF8MB4 if needed - especially when converted to Mod
    //mysqli_set_charset($mysqli_access, "utf8mb4");
    mysqli_set_charset($mysqli_access, "utf8");

	// comment UTF8 and uncomment UTF8MB4 if needed - especially when converted to Mod
    //mysqli_query($mysqli_access, "SET NAMES UTF8MB4;");
    mysqli_query($mysqli_access, "SET NAMES UTF8;");

	// if SET NAMES UTF8MB4 is uncommented, uncomment this along with UTF8MB4, especially when converted to Mod
	//mysqli_query($mysqli_access, "SET collation_connection = utf8mb4_bin;");

	return $mysqli_access;
}

// Error text of the last statement, for diagnostics in die() strings: "(errno) message".
function dberror() {
	global $dbconnect;
	if(!($dbconnect instanceof mysqli)) return "";
	return "(".$dbconnect->errno.") ".$dbconnect->error;
}

function dbquery($query) {
	global $debug, $headerSent, $dbconnect;
	if($debug && $headerSent) echo "<!-- $query -->\n";
	$result = NULL;
	try
	{
			$result = $dbconnect->query($query);
	}
	catch (mysqli_sql_exception $e)
	{
		if(function_exists('accessDenied')) {
			accessDenied(_FATALERROR . (isADMIN ? "Query: " . $query . "<br />Error: " . dberror() : ""));
		}
		else {
			// this is very rare case. Uncomment this if you really lost what is doing. This is before pagesetup.php, so Admin is not set
			//	echo "Query: " . $query . "<br />Error: " . dberror() . "<br />" ;
			die(" <b>A fatal MySQL error was encountered.</b><br /> Check tableprefix. ");
		}

	}
	return $result;
}

function dbnumrows($query) {
	global $debug, $dbconnect;
	if ($query === false && $debug) {
		echo "<!-- dbnumrows ".($dbconnect ? $dbconnect->error : "")." -->\n";
	}
	return $query === false ? 0 : $query->num_rows;
}

function dbfetcharray($query) {
	global $debug, $dbconnect;
	if ($query === false && $debug) {
		echo "<!-- dbfetcharray ".($dbconnect ? $dbconnect->error : "")." -->\n";
	}
	return $query === false ? null : $query->fetch_array();
}

function dbassoc($query) {
	global $debug, $dbconnect;
	if ($query === false && $debug) {
		echo "<!-- dbassoc ".($dbconnect ? $dbconnect->error : "")." -->\n";
	}
	return $query === false ? null : $query->fetch_assoc();
}

function dbinsertid($tablename = 0) {
	global $dbconnect;
	return $dbconnect->insert_id;
}

function dbrow($query) {
	global $debug, $dbconnect;
	if ($query === false && $debug) {
		if($dbconnect->error) echo "<!-- dbrow ".($dbconnect ? $dbconnect->error : "")." -->\n";
	}
	return $query === false ? null : $query->fetch_row();
}

function dbclose() {
	global $dbconnect;
	if($dbconnect instanceof mysqli) $dbconnect->close();
}

// Used to escape text being put into the database.
function escapestring($str) {
	global $dbconnect;
   if (!is_array($str)) return $dbconnect->real_escape_string(($str===null) ? "NULL" : $str);
   return array_map('escapestring', $str);
}

// eFiction 4: prepared statements. Write ? where a value goes, pass the values
// after the query. Ints and floats are sent as numbers, everything else as text.
//   $r = dbq("SELECT title FROM ".TABLEPREFIX."fanfiction_stories WHERE sid = ? AND uid = ?", $sid, $uid);
//   while($row = dbassoc($r)) ...
// Returns a result like dbquery() for SELECT, true for other statements. An
// array can be passed instead of separate values.
function dbq($query, ...$params) {
	global $debug, $headerSent, $dbconnect;
	if(count($params) == 1 && is_array($params[0])) $params = array_values($params[0]);
	if($debug && $headerSent) echo "<!-- ".htmlspecialchars($query)." -->\n";
	$stmt = $dbconnect->prepare($query);
	$ok = $stmt !== false;
	if($ok && $params) {
		$types = '';
		foreach($params as $i => $p) {
			if(is_int($p) || is_bool($p)) { $types .= 'i'; $params[$i] = (int)$p; }
			else if(is_float($p)) $types .= 'd';
			else { $types .= 's'; $params[$i] = $p === null ? null : (string)$p; }
		}
		$ok = $stmt->bind_param($types, ...$params);
	}
	if($ok) $ok = $stmt->execute();
	if(!$ok) {
		$err = $stmt ? "(".$stmt->errno.") ".$stmt->error : dberror();
		error_log("eFiction dbq failed: ".$query." -- ".$err);
		$msg = (defined("_FATALERROR") ? _FATALERROR : "Database error. ").((defined("isADMIN") ? isADMIN : false) ? "Query: ".htmlspecialchars($query)."<br />Error: ".htmlspecialchars($err) : "");
		if(function_exists("accessDenied")) accessDenied($msg); else die($msg);
	}
	$res = $stmt->get_result();
	if($res === false) { $GLOBALS['ef_dbq_affected'] = $stmt->affected_rows; $GLOBALS['ef_dbq_insertid'] = $stmt->insert_id; $stmt->close(); return true; }
	$stmt->close();
	return $res;
}

// One row (assoc) or null.
function dbq_row($query, ...$params) { $r = dbq($query, ...$params); return $r instanceof mysqli_result ? $r->fetch_assoc() : null; }
// The first column of the first row, or null.
function dbq_value($query, ...$params) { $r = dbq($query, ...$params); if(!($r instanceof mysqli_result)) return null; $x = $r->fetch_row(); return $x ? $x[0] : null; }

// End DB functions

}
?>
