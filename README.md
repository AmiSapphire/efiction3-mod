# eFiction 3 Mod

This version is essentially a version of 'future 3.5.9' wiith some of my internal modifications. Support of bcrypt passwords with old MD5 fallback, new user registrations control, and more choices of tinyMCE are a few of my modifications.


## Requirements

- Minimum: PHP 7.4, MySQL 5.7.7 or MariaDB 10.6
- Recommended: PHP 8.4+, MySQL 8.0+ or MariaDB 11.4+
- Tested Working: PHP: 7.4.33, 8.5.8; MariaDB: 10.6, 10.11, 11.4


## Installation

Same as the usual eFiction 3.x installs.


## Updating

Just place the script over your current install like any upgrade. This script can upgrade to future 3.5.9 with a few eFiction 3 Mod entries by upgrading over versions 3.5.3 to 3.5.8. After that, go to the conversion page in the Archive Conversion Panel to convert the database to eFiction 3 Mod. If you have already upgraded to a clean version of future 3.5.9, you can just go straight to the Archive Conversion page and run the Mod conversion script, as the upgrade.php file will not run at that point.


## Notes


### PHP

This script is being tested for issues with future (now released 2026/11/19) PHP 8.6.0, and anything actually unique to 8.6 was likely fixed. The other stuff would be related to older PHP 8 versions. Since some patches over time (starting in 2016) use PHP 7+ only behavior, this meant that you can no longer use eFiction with PHP 5.6 and earlier. However, since 2026/10/29, such coalescing patches were removed and PHP 5.6 could be used again. PHP should also use the UTF-8 character set to use this script. The entry in the ini file should say UTF-8 for default_charset.

default_charset = "UTF-8"


Just caught on 2026/11/19: session cookie settings behavior is changed: as of CVE 2026-115560, ini session settings cannot be set with a PHP file when session.upload_progress.enabled is set to On, as that will bring up an Uncaught Error in patched versions (**yes, this includes using session_set_cookie_params**, as this is the same as using ini_set to set session settings in runtime - this was tested twice!); either disable the aforementioned setting or set session.cookie_httponly to 1 and session.cookie_samesite to Lax in php.ini. PHP 8.6.0 sets these to 1 and Lax by default. The samesite session cookie entry was introduced in PHP 7.3.0, so that one will not work on anything earlier than this.

session.upload_progress.enabled = Off

or

session.cookie_httponly = 1
session.cookie_samesite = "Lax"

You may want this as well:

session.use_strict_mode = 1

Though, as of version 0.9.7, you're better off having session upload progress disabled entirely, as the rewritten session cookie behavior will not work properly otherwise. In PHP 8.6.1 (and not 8.6.0, despite defaulting to off there), this is stated in php.ini for session.upload_progress.enabled:

**When On, session INI settings cannot be changed at runtime.**


As of version 0.9.7, it is recommended that if possible, a .user.ini if PHP-FPM is running (or .htaccess if mod_php is running) is to be used in the top level directory of your eFiction install with the following entries:

session.save_path
session.gc_divisor
session.gc_maxlifetime

This is specific to most webhosts (especially shared ones), so this line is relatively undocumented (this will NOT work on stock PHP):

session.force_path = 0

This is meant for php.ini if possible, can try .user.ini or .htaccess; it enables you to use a custom session save path.

Reference: https://stackoverflow.com/questions/28413689/php-sessions-with-cookies-lifetime-and-files


### Database

Due to the community changes to this script over the years, it now handles text and data as UTF-8 as opposed to ISO-8859-1. Further changes to this script here should fully handle multibyte characters now. Yes, eFiction can now finally use emoji! To fully take advantage of this archive's character set, the database server does need to connect and use the utf8mb4 collation. This is just a sample for my.cnf or equivalent, needed for older installs and versions. Note: character_set_system is hardcoded and cannot be user-set.

init-connect = 'SET NAMES utf8mb4'
<br>
character-set-server = utf8mb4
<br>
collation-server = utf8mb4_unicode_ci

- For MySQL versions starting with 8.0, the default setting for collation_server is **utf8mb4_0900_ai_ci**.
- For MariaDB versions starting with 11.8 (introduced in 11.6), the default setting for collation_server is **utf8mb4_uca1400_ai_ci**.

For MariaDB versions 10.6 to 11.4, this is needed:

old-mode =

Setting the old-mode setting as blank overrides the UTF8_IS_UTF8MB3 binding to this variable and uses the current utf8mb4 aliasing.

Reference: https://mariadb.com/docs/server/server-management/variables-and-modes/old_mode

Alternateively, in includes/mysqli_functions, you may comment the line **mysqli_query($mysqli_access, "SET NAMES UTF8;");**  and uncomment the line **mysqli_query($mysqli_access, "SET NAMES UTF8MB4;");** if you are not able to configure the database configuration. It is recommended to uncomment the line **mysqli_query($mysqli_access, "SET collation_connection = utf8mb4_bin;");** if the UTF8MB4 line is used as well.

MySQL uses **ONLY_FULL_GROUP_BY** by default, but MariaDB doesn't seem to. It should be disabled for this script for now; however, the includes/mysqli_functions.php file here already does that for you. I found four queries that **ONLY_FULL_GROUP_BY** complains about so far (three referenced that one column was never in GROUP BY - or at least depended on that column; removing that part of those queries worked...).

Early installs reference **MYSQL40** in the includes/mysqli_functions.php file. MySQL 8.0 actually removed this setting (along with quite a few other options), so MySQL 8.0 and newer will hang using this. As a result, this file does not use this option for sql_mode. MariaDB seems to still have this setting (or it still references it as current in their documentation), but for full compatibility purposes, **HIGH_NOT_PRECEDENCE** is used instead in its place for sql_mode.

Even earlier installs actually never specified an SQL session but rather used the server's sql_mode configuration, which did have inconsistent results when migrated to different servers. **SET SESSION sql_mode** was introduced in upstream eFiction 3.5.6 using the **MYSQL40** option.

**NO_ZERO_IN_DATE**, **NO_ZERO_DATE** - not needed for this fork, as timestamps are stored in the database using the Unix timestamp instead of the datetimes timestamp (for which datetime does not utiilize the timezone data...).


### Installation and Usage

- The directory eFiction will be installed should have read, write and execute permissions. For Unix/Linux, it should technically be chmod'ed to 755 and chown'ed to the web server's user account. The directory should be chown'ed to the webserver user (usually daemon, www-data, or apache). Failing that, you can either chmod 755 (777 if failed somehow, should probably change it back to 755 afterwards) or create a blank config.php file (example: touch /path/to/eFiction3/config.php) in your eFiction directory and chmod that to 666.
- Creating a series entry, adding a story to the series, then removing the story from the series can leave the Number of Stories count unchanged. This is due to the fact that some references aren't calculated automatically. In the Admin Panel > Archive Maintenance section, use 'Recalculate Reviews', 'Recalculate Stories', and 'Recalculate Site Statistics', and it should rectify this issue.
- When using the category 'Only one' setting for a single category, the script strongly assumes to use catid=1 for adding a series to a category, so if that particular category was later removed, the Category: field will be empty. Doesn't help that you can still create more categories after the fact, which may muddy up things a bit. Using 'Fix Category Order' should fix this to some extent, but if that fails, database table editing in 'fanfiction_categories' to change the intended category to catid=1 AND changing AUTO_INCREMENT to 2 should suffice. If, somehow, there are no categories in the database and the AUTO_INCREMENT count is past 2, change AUTO_INCREMENT back to 1 and create the intended category.
- The initial database installation script explicitly removes all the forced latin1 charset and latin1_swedish_ci collation references starting with eFiction 3.5.5 (meaning they were last present in eFiction 3.5.3). The forced latin1 charset in the script would have caused issues with much newer database installs using utf8mb3 or utf8mb4 by default. As a result, it uses the server's database settings. It, however, does force MyISAM for its database engine, and this mod forces that to InnoDB anyway, despite it being the database server default for over 15 years. I have not seen any issues regarding the InnoDB change in eFiction 3 Mod as of yet.

<br>

# Changelog


### Changes and Fixes - Version 0.9.8

- includes/mysqli_functions.php: add upstream's additional query behavior here, as series.php will be broken otherwise
- series.php: harden permissions check on removing, reoordering, and confirming items regarding series - only the owner, admin, or moderator can touch an assigned series - from upstream
- news.php: somewhat harden editing news comments only to admins with level 3 status and higher-ranked - from upstream
reviews.php: fix revdelete = 2 option to have authors delete any review to their stories as it had anyone delete any review to any story when set to 2; mostly fix drifting review count issues - from upstream
- stories.php: somewhat harden featured and validated flags - only admins should set these; co-authors now cannot take over other authors' chapters after editing them - from upstream
- admin/featured.php: single-quote some array keys because PHP 8 will Uncaught TypeError otherwise
- module/challenges/challenges.php: bring it close to upstream - somewhat harden challenge responses (deleting a challenge with responses was already fixed)
- admin/settings.php: fix very old bug regarding drop-down menu not selecting Next and Previous link style option - also fix label for the link style (also a very old issue)...
- includes/corefunctions.php: have pagination number links only show for First and Last Pages and Both page link style options - fixes very old issue with pagination number links showing up while using Next and Previous Links page link style option



### Changes and Fixes - Version 0.9.7

- general cleanup - dbfunctions includes
- includes/session_cookies.php: fix stupid self-induced typo regarding strict mode setting
- header.php: use upstream hacking prevention behavior as the original's fixed attempt breaks module administration behavior (install/uninstall/modify/update)
- modules/challenges/uninstall.php: Uncaught TypeError in undefined constant _UNINSTALLWARNING preventing module uninstall fix
- modules/challenges/install.php: duplicate entry when installing the module fix
- rewritten session cookie behavior: meaning Remember Me logins actually work this time - authenticated Remember Me sessions have a long cookie lifetime, authenticated regular sessions have a lower lifetime, and unauthenticated sessions are just even longer lifetime sessions but without user data



### Changes and Fixes - Version 0.9.6

- more general script cleanup
- custom pagetitle support: meaning that the HTML title tag behavior can be used by the user, but you need to know PHP and MySQL, especially for new entries (there is a sample file in includes as includes/pagetitles_custom_sample.php - must be renamed to pagetitles_custom.php)
- authors.php: add site admin current variable to enable custom page title support
- browse/categories.php: fix No Results message behavior (properly detect for empty parent category list), as the message showed up in subcategories (which have their own message), effectively doubling the message on those pages
- admin/admins.php: formating fixes
- includes/categories.php: Exclude the Edit Admin Privileges page from showing the multiple categories notice
- admin.php: fix upstream breakage of Edit Admin Privileges - this broke individual category removal as admin/admins.php utilizes the catid id for individual category removal (category additions and purging all categories were perfectly fine)
- admin/categories.php: fix very old (decades) 'array_diff' typo
- admin/submitted.php: fix undefined array key PHP warning (a very old oversight) due to the fact that submitted does show 'cats' by default, but the view was empty if visited directly
- admin/news.php: harden the news editor in admin panel - from upstream
- includes/characterlist.php: array behavior in the picker's element may crash the page causing an Uncaught TypeError fix
- viewuser.php: implement missing user checks for the user contact form panel without the hidden panel check - from upstream
- header.php: an array in a request should no longer crash the page in PHP 8 for a hacking attempt fix - also fix missing BASEDIR and languages file use for it - partly from upstream, partly from original fork



### Changes and Fixes - Version 0.9.5

- even further session hardening and behavior changes
- stories.php: word-count recalculation when removing stories or chapters bugfix from upstream, co-authors not showing when previewing stories for the first time fix - from upstream (adding a new chapter for existing stories or editing existing stories/chapters always properly showed co-authors' names - and the fact that it didn't when adding a brand new story was a bug, as it would show the author's name twice)
- admin/panels.php: Panel Type is now a drop-down menu that should fail on empty instead of a textbox with no obvious protection
- search.php: searchtypes will no longer use unknown search modes, fulltext search is now limited to mysql setups (and no further - historically, file-based setups could use this through certain means), wordcount not respecting the less than 500 words search function fix (slightly re-implemented upstream patch)
- news.php: deleting comments in news entries should not decrement a comments count into the negatives
- user/revres.php: review response page having story/chapter title displaying as None bugfix (a bug because the title/chapter did show on the review page but not the review response page) - from upstream (commit for this says includes/revres.php - my own oversight)
- includes/characterlist.php: potential Uncaught TypeError when trying to load characters or no characters fix - from upstream
- blocks/shoutbox/shoutbox.php: two security patches (one from @ariadoss, one from upstream)
- admin/categories.php, includes/javascript.js: categories tree expand/collapse behavior update as the code was too old patch - re-implemented from upstream
- includes/categories.php: have the multiple categories notice not show up in Advanced Search
- includes/corefunctions.php: PHP 8.x deprecation fix - null -> empty string (self-induced; was a patch for array to string conversion)
- blocks/skinchange/skinchange.php: potential script execution using a GET parameter in the right place, so they are now entity-escaped and slash-escaped - security patch from @ariadoss


### Changes and Fixes - Version 0.9.4

- further session hardening and behavior changes
- some formatting fixes and changes


### Changes and Fixes - Version 0.9.3

- initial session hardening
- news.php, admin/news.php: use format_story function for rendering news entries - news.php used nl2br (which triple-spaced paragraphs on news entries that used tinyMCE especially), admin/news.php used nothing (which may render newlines as \r, \n, or \r\n in display)
- fanfiction_chapters storytext column is changed from text -> mediumtext
- tinyMCE fine-tuning
- add more missing ids for various textarea boxes
- add tinyMCE toggle boxes for some textareas that lacked them


### Changes and Fixes - Version 0.9.2

- default_tpls/viewstory.tpl: implement prev/next pagination buttons for chapters at the top - already exists for the bottom [existing skins will need to be modified to support this]
- blocks/online/en.php: already defined 'GUESTS' constant fix
- various oversights fixed
- formatting changes


### Changes and Fixes - Version 0.9.1

- includes/categories.php: replace multiple selections constant with the multiple categories constant as it will disappear when 'Only one' setting is used, add selected categories button is now more prominent
- blocks/categories/admin.php: fix inverted tinyMCE checkbox behavior - didn't mention this in the commit, but this was actually internally fixed way back in early 2012
- series.php, includes/storyform.php: relocated the multiple selections constant to where it actually belongs - just before the categories section for stories/chapters; added the multiple selections constant for series to match the story form as it was never present
- includes/storyform.php: remove ancient 'None' option from the Characters section as it was redundant (selecting nothing achieved the same effect); that and any tinyMCE newer than 3.4.9 made it disappear when using the Categories section - it was present ever since eFiction 3.0 - this option also never existed when adding/editing series
- blocks/menu/menu.php: deprecation notice fixes re: using null as an array offset
- blocks/menu/admin.php, blocks/menu/menu.php: further fixes for array keys due to the prior deprecation notice fixes - menu was $pagelinks[$page] -> $page - admin was an if statement for unserialize()
- add missing ids for various textarea boxes (mainly in adminarea)
- blocks/shoutbox/shoutbox.php: have jquery library file become local and no longer bound to Google's servers


### eFiction 3 Mod has the following changes and fixes - up to Version 0.8.5/0.9.0:

- Original eFiction 3 skins restored
- Future 3.5.9 SMTP database table creation oversight fixes (also install.php consistency change)
- SQL database engine change from MyISAM to InnoDB
- SQL database charset changes from latin1 to utf8mb4 (certain fields are utf8mb4 'ci' for sorting purposes and certain count purposes, however)
- Password hashes are now bcrypt with a cost of 12 instead of MD5 (though old MD5 hashed passwords still work until changed by user; they are warned beforehand)
- PHPMailer upgraded to 6.12!
- Ratings guard feature thanks to @ariadoss - can be enabled or disabled
- This script should fully support PHP 5+ again (...)
- includes/button.php: GD captcha font path handling fix for PHP 8.6/GD 2.4.0 users and remove unused variable
- includes/plain.button.php: Undefined variable PHP warning fix
- includes/corefunctions.php: occasional foreach array|object, string given PHP warning fix
- includes/userlist.php: Uncaught TypeError for Co-Authors field in PHP 8.x when searching for a user with the first character yields no results - discovered this one entirely by accident due to a typo... slipped my hand on the keyboard!
- install/install.php: SMTP settings table column creation oversight fix, security fix in Step 1 (eventually re-implemented from eFiction 3.5.72 install), consistency changes, and cleanup
- user/manageimages.php: Add support for WebP images
- search.php: failed penname search causes PHP warning fix for PHP 8.x users - MySQL error message overwriting the Search Results header due to an assumption of an array count of author data, wildcard fixes, search only validated stories/chapters (mysql only), series results fix, dupe stories showing when searching by penname fix, Sorting Order drop-down fix, some patches from upstream (one fixed the completed checkbox in Advanced Search)
- series.php: category settings causing Fatal Error bug for PHP 8.x users and Undefined array key PHP warning fixes
- stories.php: add story with null category using 'Only one' setting causing Fatal Error bug fix for PHP 8.x users, various upstream bugfix and security patches
- categories.php: deleting only category causing Fatal Error bug fix for PHP 8.x users
- header.php: leftover array typo oversight fix with age consent feature
- admin/settings.php: SMTP updates/fixes and test code implementation and oversights breaking Ratings and $storiespath fixes
- blocks/menu/menu.php: Array to string conversion warning when accessing the menu block page fix
- admin/panels.php: Trying to access offset array on null PHP warning when creating a new panel entry fixes, Undefined array key PHP warning when viewing the list that contains a panel with null entries fix
- reviews.php: Prevent users/anons from trying to create/rate nonexistent or no longer existing stories and series fix and reviews page showing up to null stories/series fix (these also had PHP warnings, but the checks made most of them nil), Uncaught TypeError with leaving a review on a story/chapter with co-authors present fix (likely related to newer upstream patches)
- viewstory.php: Add proper chapter checks for missing or nonexistent chapters (was Undefined variable warnings when trying to access a nonexistent or formerly existing chapter for PHP 8 users dirty fix)
- viewseries.php: Add a check for anyone trying to access a nonexistent or no longer existing series - null series page/various PHP warnings fix
- viewuser.php: Add a check for anyone trying to access any nonexistent or formerly existing users - this also applies to UID 0, which should never exist (these also had PHP warnings, but the checks made most of them nil)
- news.php: Add a check for anyone trying to access a nonexistent or no longer existing news entry (these also had PHP warnings - namely Trying to access offset array on null, but the checks made them nil), comment deletion decrementing the comments into the negatives bug - patched
- browse/ratings.php: Uncaught TypeError in PHP 8 with visiting the Browse Ratings page with no ratings listed and Undefined variable PHP warning fixes
- browse/class.php: Uncaught TypeError in PHP 8 with visiting a classification type that has no classifications listed fixes - also Undefined array key, Trying to access array offset on null, and second Uncaught TypeError fixes - also Undefined variable warning fixes (tricky file...)
- includes/corefunctions.php, user/revres.php: Trying to access array offset on null PHP warning when responding to a review fix
- reviews.php, stories.php, viewstory.php, includes/corefunctions.php, includes/storyblock.php, includes/storyform.php, user/revres.php: proper coauthors behavior fixes
- header.php, user/profile.php: Trying to access array on null and Undefined variable PHP warnings dirty fix for trying to access nonexistent or formerly existing user profiles
- docs/config.php, includes/browsecategories.php, includes/categorylist.php, includes/characterlist.php, includes/userlist.php, install/install.php, user/login.php: redundant dbfunctions.php entries including cleanup
- header.php, rss.php, admin/backup.php, admin/backup_utf8.php, includes/categorylist.php, includes/userlist.php, install/install.php, languages/en.php: possible CHARSET definition breakage - mostly reverted as one former config.php line does belong in includes/dbfunctions.php and very old editing typo causing Uncaught ValueError: Unknown format specifier message regarding changing an author with logging enabled fix
- rss.php, includes/button.php (me), includes/plain.button.php (me), languages/en.php (me): error and warning message suppression removal - rss and en were a stupid hack for the actual problem in the next item of the list
- languages/en.php: undefined variables warning fix for PHP 8.x - applies to any other language PHP files, so they should be updated - only needs one line and one additional file in the **includes** directory
- admin/settings.php, install/install.php: Do not parse the mailer directory in the Admin Panel's or installer's language setting's drop-down menus (removed when PHPMailer was upgraded to 6.12)
- admin/viewlog.php, languages/en_admin.php: some hardcoded English entries have been relocated to the Admin Panel language file
- includes/reviewform.php, includes/seriesreviews.php, reviews.php: Number of Likes - unfinished calculation fixes and updates, implement its entry in the review form as well
- includes/mysqli_functions.php: Updated MySQL query behavior - this comes from the eFiction 3.5.72 release
- user/editprefs: the ~20-year-old skin selection bug is finally fixed!
- various blocks and admin pages: textarea id requirements for tinyMCE 6.x and later support fixes
- various sections: passing null to certain functions PHP 8.x deprecations fixes
- admin/members.php, includes/button.php, includes/plain.button.php, user/lostpassword.php: casting from double to float due to PHP 8.5 deprecation notice fix
- admin/mailusers.php: add tinyMCE toggle supoprt, textarea id requirement for tinyMCE 6.x support, formatting fix from early 2012
- modules/challenges/challenges.php: Undefined constant error message for PHP 8.x users due to the fact it was missing the language includes fix
- modules/challenges/otherresults.php: wildcard filter patch
- Some security patches from https://github.com/Hyperion360/efiction fork
- Some security patches from upstream (not all, as some modules have slight issues with them)
- Bridges return! Their removal got rid of the example work, which is now updated as well
- Layout fixes and consistency changes for various sections of the script: admin settings, new/edit story pages, new/edit series pages, installer
- TinyMCE versions added; now you have a choice of TinyMCE versions 2.1.2, 3.4.8, 4.5.12, 5.3.2, and 6.8.6 - replaces eFiction 3.5.x's original 3.0.9
- Setting to enable or disable new user registrations - sorely needed for some archives
- New Archive Conversion page for Unicode database conversions - initial Mod conversion and Unicode versions 4.0, 5.2, 9.0, 14.0


### Future 3.5.9 release has the following changes and fixes - up to commit 5e504cfb515d81877bb8b9273309846e864de938:

- date fields fix
- logs fail typo fix
- PHP warning fixes
- SMTP updates/fixes and an SMTP settings tester

<br>

README_old.md has the noted changes and fixes from 3.5.8.f1 down to 3.5.6.
