<?php
// The list of page titles used around the script - custom page title sample
// This was done because editing header.php directly became too unwieldy
// This is the start of the eFiction 3 Mod custom title layout - if you know how eFiction
// works, custom page titles can be used as the HTML <title> tag behavior


// Original Titles (Modified)

// Story Link - used when viewing a story - was from header.php (modified)
if($current == "viewstory"){
	if(isset($chapid)) {
		$squery = dbquery("SELECT sid, inorder FROM ".TABLEPREFIX."fanfiction_chapters WHERE chapid = ".$chapid." LIMIT 1");
		list($sid, $chapter) = dbrow($squery);
	}
	if(empty($sid)) $sid = isset($_GET['sid']) && isNumber($_GET['sid']) ? $_GET['sid'] : false;
	$titlequery = dbquery("SELECT story.title, story.coauthors, "._PENNAMEFIELD." as penname, story.summary FROM ".TABLEPREFIX."fanfiction_stories as story, "._AUTHORTABLE." WHERE sid = '".$sid."' AND "._UIDFIELD." = story.uid LIMIT 1");
	if($story = dbassoc($titlequery)) { 
			$authlink[] = $story['penname'];
		if($story['coauthors']) {
			$coquery = dbquery("SELECT "._PENNAMEFIELD." as penname FROM "._AUTHORTABLE." LEFT JOIN ".TABLEPREFIX."fanfiction_coauthors as ca ON "._UIDFIELD." = ca.uid WHERE ca.sid = '$sid'");
			while($co = dbassoc($coquery)) {
				$authlink[] = $co['penname'];
			}
		}
		$titleinfo = "Story: ".stripslashes($story['title'])." "._BY." ".implode(", ", $authlink)." ⁓ ".$sitename ." :: ".$slogan."";
		$metaDesc = htmlspecialchars(stripslashes($story['summary']));
		$filename = basename($titleinfo.".html");
		$ie = strpos("msie", strtolower($_SERVER['HTTP_USER_AGENT'])) !== false ? true : false;
		if ($ie) $filename = rawurlencode($filename);
 	}
}

// User Profile - used when viewing a user profile - was from header.php (modified)
if($current == "viewuser" && (isNumber(isset($uid) ? $uid : null))) {
	$author = dbquery("SELECT "._PENNAMEFIELD." as penname FROM "._AUTHORTABLE." WHERE "._UIDFIELD." = '".$uid."'");
	list($penname) = dbrow($author);
	
	// Stories By User
	if($action == "storiesby") {
		$titleinfo = "$penname's Stories ⁓ $sitename :: $slogan";
	}
	
	// Series By User
	if($action == "seriesby") {
		$titleinfo = "$penname's Series ⁓ $sitename :: $slogan";
	}
	
	// Reviews By User
	if($action == "reviewsby") {
		$titleinfo = "$penname's Reviews ⁓ $sitename :: $slogan";
	}
	
	// User Favorites
	if($action == "favlist") {
		$titleinfo = "$penname's Favorites ⁓ $sitename :: $slogan";
	}
	
	// Challenges By User
	if($action == "challengesby") {
		$titleinfo = "$penname's Challenges ⁓ $sitename :: $slogan";
	}
	
	// User's Favorite Authors
	if($action == "favau") {
		$titleinfo = "$penname's Favorite Authors ⁓ $sitename :: $slogan";
	}

	// User's Favorite Series
	if($action == "favse") {
		$titleinfo = "$penname's Favorite Series ⁓ $sitename :: $slogan";
	}

	// User's Favorite Stories
	if($action == "favst") {
		$titleinfo = "$penname's Favorite Stories ⁓ $sitename :: $slogan";
	}
	
	// Contact User
	if($action == "contact") {
		$titleinfo = "Contact $penname ⁓ $sitename :: $slogan";
	}
	
	// User Profile main page
	else if(!$action) {
		$titleinfo = "User Profile: $penname ⁓ $sitename :: $slogan";
	}
}


// General

// used on the home page
if($current == "home") {
	$titleinfo = "Home ⁓ $sitename :: $slogan";
}

// used on the browse authors page
if($current == "authors") {
	$titleinfo = "Browse: Authors ⁓ $sitename :: $slogan";
}

// used on the browse members page
if($current == "members") {
	$titleinfo = "Browse: Members ⁓ $sitename :: $slogan";
}

// used on the browse site admins page - required modifying the authors.php file
if($current == "admins") {
	$titleinfo = "Browse: Site Admins ⁓ $sitename :: $slogan";
}

// used for the contact us page
if($current == "contactus") {
	$titleinfo = "Contact Us ⁓ $sitename :: $slogan";
}

// used for the terms of service page
if($current == "tos") {
	$titleinfo = "Terms of Service ⁓ $sitename :: $slogan";
}

// used for the site rules page
if($current == "rules") {
	$titleinfo = "Site Rules ⁓ $sitename :: $slogan";
}

// used for the site help page
if($current == "help") {
	$titleinfo = "Site Help ⁓ $sitename :: $slogan";
}

// used on the search page
if($current == "search") {
	$searchtype = (isset($_REQUEST['searchtype']) ? $_REQUEST['searchtype'] : "simple");
	if($searchtype == "advanced") {
		$titleinfo = "Advanced Search ⁓ $sitename :: $slogan";
		}
	else $titleinfo = "Search ⁓ $sitename :: $slogan";
}

// used on the search results page
if($current == "searchresults") {
	$titleinfo = "Search Results ⁓ $sitename :: $slogan";
}

// used on the news page
if($current == "news") {
	if(isset($_REQUEST['nid'])) $nid = $_REQUEST['nid'];
	if(!isset($nid) || !isNumber($nid)) $nid = false;
	// News Title
	if($current == "news" && (isNumber(isset($nid) ? $nid : null))) {
		$news = dbquery("SELECT news.title as newstitle FROM ".TABLEPREFIX."fanfiction_news as news WHERE news.nid = '".$nid."'");
		list($newstitle) = dbrow($news);
		$titleinfo = "News: $newstitle ⁓ $sitename :: $slogan";
	}
	// News Archive
	else $titleinfo = "News Archive ⁓ $sitename :: $slogan";
}

// part of ePubVersion module
if($current == "epubversion") {
	$usid=USERUID;
	$userdir="stories/".$usid."/images/";
	if($userdir) {
	$titleinfo = "Manage ePub Books ⁓ $sitename :: $slogan";
	}
}


// Stories

// These entries are special. This behavior is directly tied to functions
// (well, except the delete story function), so they do not work with the
// $current variable, especially unlike the other half, series.

// used on the new story page
if(isset($_GET['action']) && $_GET['action'] == "newstory") {
	$titleinfo = "Add New Story ⁓ $sitename :: $slogan";
}

// used on the new story page with admin privileges
if(isset($_GET['action']) && ($_GET['action'] == "newstory") &&
  (isset($_GET['admin'])) && ($_GET['admin'] == 1)) {
	$titleinfo = "Add New Story (Admin) ⁓ $sitename :: $slogan";
}

//used on the edit story page
if(isset($_GET['action']) && $_GET['action'] == "editstory") {
	$titleinfo = "Edit Story ⁓ $sitename :: $slogan";
}

//used on the delete story page
if(($current == "stories") && (isset($_GET['action'])) && ($_GET['action'] == "delete")) {
	$titleinfo = "Delete Story ⁓ $sitename :: $slogan";
}

// used on the manage stories page
if(isset($_GET['action']) && $_GET['action'] == "viewstories") {
	$titleinfo = "Manage Stories ⁓ $sitename :: $slogan";
}

// used on the add new chapter page
if(isset($_GET['action']) && $_GET['action'] == "newchapter") {
	$titleinfo = "Add New Chapter ⁓ $sitename :: $slogan";
}

// used on the edit chapter page
if(isset($_GET['action']) && $_GET['action'] == "editchapter") {
	$titleinfo = "Edit Chapter ⁓ $sitename :: $slogan";
}


// Series

// used on the series page
if($current == "series") {
	$seriesid = (isset($_GET['seriesid']) && is_numeric($_GET['seriesid'])) ? escapestring($_GET['seriesid']) : false;

	// Add New Series
	if(isset($_GET['action']) && $_GET['action'] == "add") {
		$titleinfo = "Add New Series ⁓ $sitename :: $slogan";
	}
		
	// Manage Series
	if(isset($_GET['action']) && $_GET['action'] == "manage") {
		$titleinfo = "Manage Series ⁓ $sitename :: $slogan";
	}

	// Delete Series
	if(isset($_GET['action']) && $_GET['action'] == "delete") {
		$titleinfo = "Delete Series ⁓ $sitename :: $slogan";
	}

	// Series Title
	else if($current == "series" && (isNumber(isset($seriesid) ? $seriesid : null))) {
		$series = dbquery("SELECT series.title as seriestitle FROM ".TABLEPREFIX."fanfiction_series as series WHERE series.seriesid = '".$seriesid."'");
		list($seriestitle) = dbrow($series);
		$titleinfo = "Series: $seriestitle ⁓ $sitename :: $slogan";
	}
}

// Edit Series
if(($current == "series") && isset($_GET['action']) && $_GET['action'] == "edit") {
	$titleinfo = "Edit Series ⁓ $sitename :: $slogan";
}

// Add to Series
if(($current == "series") && isset($_GET['action']) && ($_GET['action'] == "add") && 
  ((isset($_GET['add']) ? $_GET['add'] : false) == "stories")) {
	$titleinfo = "Add to Series ⁓ $sitename :: $slogan";
}


// Top Tens

// used on the top tens page
if($current == "tens") {
	if(isset($_GET['list'])) $list = descript($_GET['list']);
	else $list = false;
	
	// Largest Series
	if ($list == "largeseries") {
		$titleinfo = "Top Tens: Largest Series ⁓ $sitename :: $slogan";
	}
	
	// Smallest Series
	if ($list == "smallseries") {
		$titleinfo = "Top Tens: Smallest Series ⁓ $sitename :: $slogan";
	}
	
	// Favorite Series
	if ($list == "favseries") {
		$titleinfo = "Top Tens: Most Favorite Series ⁓ $sitename :: $slogan";
	}
	
	// Reviewed Series
	if ($list == "reviewedseries") {
		$titleinfo = "Top Tens: Most Reviewed Series ⁓ $sitename :: $slogan";
	}
	
	// Longest Stories
	if ($list == "longstories") {
		$titleinfo = "Top Tens: Longest Stories ⁓ $sitename :: $slogan";
	}
	
	// Shortest Stories
	if ($list == "shortstories") {
		$titleinfo = "Top Tens: Shortest Stories ⁓ $sitename :: $slogan";
	}
	
	// Most Favorite Stories
	if ($list == "favstories") {
		$titleinfo = "Top Tens: Most Favorite Stories ⁓ $sitename :: $slogan";
	}
	
	// Most Reviewed Stories
	if ($list == "reviewedstories") {
		$titleinfo = "Top Tens: Most Reviewed Stories ⁓ $sitename :: $slogan";
	}
	
	// Most Read Stories
	if ($list == "readstories") {
		$titleinfo = "Top Tens: Most Read Stories ⁓ $sitename :: $slogan";
	}
	
	// Most Prolific Authors
	if ($list == "prolificauthors") {
		$titleinfo = "Top Tens: Most Prolific Authors ⁓ $sitename :: $slogan";
	}
	
	// Most Favorite Authors
	if ($list == "favauthors") {
		$titleinfo = "Top Tens: Most Favorite Authors ⁓ $sitename :: $slogan";
	}
	
	// Most Prolific Reviewers
	if ($list == "prolificreviewers") {
		$titleinfo = "Top Tens: Most Prolific Reviewers ⁓ $sitename :: $slogan";
	}
	
	// part of challenges module
	if ($list == "challenges") {
		$titleinfo = "Top Tens: Challenges ⁓ $sitename :: $slogan";
	}
	
	// Top Tens - main page
	else if(!$list) {
		$titleinfo = "Top Tens ⁓ $sitename :: $slogan";
	}
}


// Browse

// used on the main browse page - excludes the browse by authors link; which is handled by authors.php
if($current == "browse") {
	if(isset($_GET['type'])) $type = descript($_GET['type']);
	else $type = false;
	
	// Browse: Titles (Stories)
	if ($type == "titles") {
		$titleinfo = "Browse: Titles ⁓ $sitename :: $slogan";
	}
	
	// Browse: Categories
	if ($type == "categories") {
		if (isset($_GET['catid']) && isNumber($_GET['catid'])) $catid = $_GET['catid'];
		if($type == "categories" && (isNumber(isset($catid) ? $catid : null))) {
			$catname = dbquery("SELECT cat.category as cattitle FROM ".TABLEPREFIX."fanfiction_categories as cat WHERE cat.catid = '".$catid."'");
			list($cattitle) = dbrow($catname);
			$titleinfo = "Browse: Categories → $cattitle ⁓ $sitename :: $slogan";
		}
		// Main Section
		else $titleinfo = "Browse: Categories ⁓ $sitename :: $slogan";
	}
	
	// Browse: Characters
	if ($type == "characters") {
		if (isset($_GET['charid']) && isNumber($_GET['charid'])) $charid = $_GET['charid'];
		if(!isset($charid) || !isNumber($charid)) $charid = false;
		// Specific Character page
		if($type == "characters" && (isNumber(isset($charid) ? $charid : null))) {
			$charentry = dbquery("SELECT chara.charname as chartitle FROM ".TABLEPREFIX."fanfiction_characters as chara WHERE chara.charid = '".$charid."'");
			list($charname) = dbrow($charentry);
			$titleinfo = "Browse: Characters → $charname ⁓ $sitename :: $slogan";
		}
		// Main section
		else $titleinfo = "Browse: Characters ⁓ $sitename :: $slogan";
	}
	
	// Browse: Classifications (Handling)
	if ($type == "class") {
		if(isset($_GET['type_id']) && isNumber($_GET['type_id'])) $type_id = $_GET['type_id'];
		if(isset($_GET['classid']) && isNumber($_GET['classid'])) $classid = $_GET['classid'];
		if(!isset($type_id) || !isNumber($type_id)) $type_id = false;
		if(!isset($classid) || !isNumber($classid)) $classid = false;
		// Classifications: Type -> Name
		if($type == "class" && (isNumber(isset($classid) ? $classid : null))) {
			$class = dbquery("SELECT classtype.classtype_title as classtypetitle FROM ".TABLEPREFIX."fanfiction_classtypes as classtype WHERE classtype.classtype_id = '".$type_id."'");
			list($classtypetitle) = dbrow($class);
			$class2 = dbquery("SELECT class.class_name as classname FROM ".TABLEPREFIX."fanfiction_classes as class WHERE class.class_id = '".$classid."'");
			list($classname) = dbrow($class2);
			$titleinfo = "Browse: $classtypetitle → $classname ⁓ $sitename :: $slogan";
		}
		// Classification Type page
		else if($type == "class" && (isNumber(isset($type_id) ? $type_id : null))) {
			$class = dbquery("SELECT classtype.classtype_title as classtypetitle FROM ".TABLEPREFIX."fanfiction_classtypes as classtype WHERE classtype.classtype_id = '".$type_id."'");
			list($classtypetitle) = dbrow($class);
			$titleinfo = "Browse: $classtypetitle ⁓ $sitename :: $slogan";
		}
	}
	
	// Browse: Ratings (Handling)
	if ($type == "ratings") {
		$rating = isset($_REQUEST['rating']) ? $_GET['rating'] : false;
		// Ratings: Title
		if($type == "ratings" && (isNumber(isset($rating) ? $rating : null))) {
			$ratingnamelist = dbquery("SELECT rating.rating as ratingtitle FROM ".TABLEPREFIX."fanfiction_ratings as rating WHERE rating.rid = '".$rating."'");
			list($ratingnametitle) = dbrow($ratingnamelist);
			$titleinfo = "Browse: Ratings → $ratingnametitle ⁓ $sitename :: $slogan";
		}
		// Main section
		else $titleinfo = "Browse: Ratings ⁓ $sitename :: $slogan";
	}
	
	// Most Recent (browse type, but do not title it as such)
	if ($type == "recent") {
		$titleinfo = "Most Recent: Stories ⁓ $sitename :: $slogan";
	}

	// Featured Stories (browse type, but do not title it as such)
	if ($type == "featured") {
		$titleinfo = "Featured Stories ⁓ $sitename :: $slogan";
	}
	
	// Browse: Series
	if ($type == "series") {
		$titleinfo = "Browse: Series ⁓ $sitename :: $slogan";
	}
	
	// part of ePubVersion module
	if ($type == "epubbrowse") {
		$titleinfo = "Browse: ePub Books ⁓ $sitename :: $slogan";
	}

	// part of challenges module
	if ($type == "challenges") {
		$titleinfo = "Browse: Challenges ⁓ $sitename :: $slogan";
	}
	
	// Browse - main page (some skins do send you here)
	else if (!$type) {
		$titleinfo = "Browse ⁓ $sitename :: $slogan";
	}
}


// User Section

// used for the user login section and user panel
if($current == "login") {
	if((empty($action) || $action == "login") && isMEMBER) {
		$titleinfo = "User Panel ⁓ $sitename :: $slogan";
	}
	else $titleinfo = "Login ⁓ $sitename :: $slogan";
}

// used for the user logout page
if($current == "logout") {
	$titleinfo = "Logout ⁓ $sitename :: $slogan";
}

// used on the user registration page
if($current == "register") {
	$titleinfo = "Register ⁓ $sitename :: $slogan";
}

// used on the user lost password page
if($action == "lostpassword") {
	$titleinfo = "Lost Password ⁓ $sitename :: $slogan";
}

// used on the user personal info page
if($current == "editbio") {
	$titleinfo = "Edit Personal Information ⁓ $sitename :: $slogan";
}

// used on the user edit preferences page
if($current == "editprefs") {
	$titleinfo = "Edit Preferences ⁓ $sitename :: $slogan";
}

// used on the user manage favorites page
if($current == "manfavs") {
	$titleinfo = "Manage Favorites ⁓ $sitename :: $slogan";
}

// used on the user favorite authors page
if($current == "favau") {
	$titleinfo = "Favorite Authors ⁓ $sitename :: $slogan";
}

// used on the user favorite series page
if($current == "favse") {
	$titleinfo = "Favorite Series ⁓ $sitename :: $slogan";
}

// used on the user favorite stories page
if($current == "favst") {
	$titleinfo = "Favorite Stories ⁓ $sitename :: $slogan";
}

// used on the user images page
if($current == "manageimages") {
	$titleinfo = "Manage Images ⁓ $sitename :: $slogan";
}

// used on the user review received page
if($current == "revreceived") {
	$titleinfo = "Review Received - Manage Your Reviews ⁓ $sitename :: $slogan";
}

// used on the user statistics page
if($current == "stats") {
	$titleinfo = "Your Statistics ⁓ $sitename :: $slogan";
}

// used on the user reviews page
if($current == "reviewsby") {
	$titleinfo = "Your Reviews ⁓ $sitename :: $slogan";
}


// Admin Panel (Admin Area)

// used on the main admin area page
if($current == "adminarea") {
	
	// Admin Panel: Admins
	if($action == "admins") {
		$titleinfo = "Admin Panel: Admins ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Profile Information
	else if($action == "authorfields") {
		$titleinfo = "Admin Panel: Profile Information ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Blocks
	else if($action == "blocks") {
		$titleinfo = "Admin Panel: Blocks ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Language Censor
	else if($action == "censor") {
		$titleinfo = "Admin Panel: Language Censor ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Categories
	else if($action == "categories") {
		$titleinfo = "Admin Panel: Categories ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Characters [to be expanded...] *
	else if($action == "characters") {
		$titleinfo = "Admin Panel: Characters ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Classifications [to be expanded...] *
	else if($action == "classifications") {
		$titleinfo = "Admin Panel: Classifications ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Archive Conversion
	else if($action == "convert") {
		$titleinfo = "Admin Panel: Archive Conversion ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Custom Pages
	else if($action == "custpages") {
		$titleinfo = "Admin Panel: Custom Pages ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Featured Stories
	else if($action == "featured") {
		$titleinfo = "Admin Panel: Featured Stories ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Links
	else if($action == "links") {
		$titleinfo = "Admin Panel: Links ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Mail Users
	else if($action == "mailusers") {
		$titleinfo = "Admin Panel: Mail Users ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Archive Maintenance
	else if($action == "maintenance") {
		$titleinfo = "Admin Panel: Archive Maintenance ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Manual
	else if($action == "manual") {
		$titleinfo = "Admin Panel: Manual ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Members [to be expanded...] *
	else if($action == "members") {
		$titleinfo = "Admin Panel: Members ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Message Settings [technically a placeholder...]
	else if($action == "messages") {
		$titleinfo = "Admin Panel: Message Settings ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Modules
	else if($action == "modules") {
		$titleinfo = "Admin Panel: Modules ⁓ $sitename :: $slogan";
	}

	// Admin Panel: News
	else if($action == "news") {
		$titleinfo = "Admin Panel: News ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Panels
	else if($action == "panels") {
		$titleinfo = "Admin Panel: Panels ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Ratings *
	else if($action == "ratings") {
		$titleinfo = "Admin Panel: Ratings ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Settings *
	else if($action == "settings") {
		$titleinfo = "Admin Panel: Settings ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Hidden Skins
	else if($action == "skins") {
		$titleinfo = "Admin Panel: Hidden Skins ⁓ $sitename :: $slogan";
	}

	// Admin Panel: View Submitted
	else if($action == "submitted") {
		$titleinfo = "Admin Panel: View Submitted ⁓ $sitename :: $slogan";
	}

	// Admin Panel: Version Check
	else if($action == "versioncheck") {
		$titleinfo = "Admin Panel: Version Check ⁓ $sitename :: $slogan";
	}

	// Admin Panel: View Action Log
	else if($action == "viewlog") {
		$titleinfo = "Admin Panel: View Action Log ⁓ $sitename :: $slogan";
	}
	
	// admin panel main page
	else $titleinfo = "Admin Panel ⁓ $sitename :: $slogan";
}

// used when editing the admin privileges
if(($action == "admins") && (isset($_GET['do'])) && ($_GET['do'] == "edit")) {
	$titleinfo = "Admin Panel: Admins → Edit Admin Privileges ⁓ $sitename :: $slogan";
}

// used when editing the profile info field
if(($action == "authorfields") && (isset($_GET['edit']))) {
	$titleinfo = "Admin Panel: Profile Information → Edit ⁓ $sitename :: $slogan";
}

// used on the delete profile info confirmation point
if(($action == "authorfields") && (isset($_GET['delete']))) {
	$titleinfo = "Admin Panel: Profile Information → Delete ⁓ $sitename :: $slogan";
}

// used when editing the custom pages
if(($action == "custpages") && (isset($_GET['edit']))) {
	$titleinfo = "Admin Panel: Custom Pages → Edit ⁓ $sitename :: $slogan";
}

// used on the delete custom pages confirmation point (re-implemented by yours truly)
if(($action == "custpages") && (isset($_GET['delete']))) {
	$titleinfo = "Admin Panel: Custom Pages → Delete ⁓ $sitename :: $slogan";
}

// used when creating a new page link 
if(($action == "links") && (isset($_GET['new']))) {
	$titleinfo = "Admin Panel: Links → New ⁓ $sitename :: $slogan";
}

// used when editing the page link
if(($action == "links") && (isset($_GET['edit']))) {
	$titleinfo = "Admin Panel: Links → Edit ⁓ $sitename :: $slogan";
}

// used when creating a new news entry
if(($action == "news") && (isset($_GET["form"])) && ($_GET["form"] == "new")) {
	$titleinfo = "Admin Panel: News → New Entry ⁓ $sitename :: $slogan";
}

// used when editing a news entry
if(($action == "news") && (isset($_GET["form"])) && ($_GET["form"] != "new") && (isNumber($_GET["form"]))) {
	$titleinfo = "Admin Panel: News → Edit Entry ⁓ $sitename :: $slogan";
}

// used on the delete news entry confirmation point
if(($action == "news") && (isset($_GET['delete']))) {
	$titleinfo = "Admin Panel: News → Delete Entry ⁓ $sitename :: $slogan";
}

// used when creating a new panel
if(($action == "panels") && (isset($_GET["edit"])) && ($_GET["edit"] == "new")) {
	$titleinfo = "Admin Panel: Panels → New ⁓ $sitename :: $slogan";
}

// used when editing a panel
if(($action == "panels") && (isset($_GET['edit'])) && ($_GET["edit"] != "new") && (isNumber($_GET["edit"]))) {
	$titleinfo = "Admin Panel: Panels → Edit ⁓ $sitename :: $slogan";
}

// used on the delete panel confirmation point
if(($action == "panels") && (isset($_GET['delete']))) {
	$titleinfo = "Admin Panel: Panels → Delete ⁓ $sitename :: $slogan";
}

// used when editing the rating
if(($action == "ratings") && (isset($_GET['rid']))) {
	$titleinfo = "Admin Panel: Ratings → Edit ⁓ $sitename :: $slogan";
}

// used on the delete rating confirmation point
if(($action == "ratings") && (isset($_GET['delete']))) {
	$titleinfo = "Admin Panel: Links → Delete ⁓ $sitename :: $slogan";
}
?>
