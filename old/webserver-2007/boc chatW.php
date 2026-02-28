<?PHP


for($count=200;$done!=true&&$count>=0;$count--)
{
	//echo "$count <P>";
	$filename = "boc chatW ".$count.".swf";
	if (file_exists($filename)) $done=true;
	$ver=$count;
}

// Emulate register_globals on 
if (!ini_get('register_globals')) { 
   $superglobals = array($_SERVER, $_ENV, 
      $_FILES, $_COOKIE, $_POST, $_GET); 
   if (isset($_SESSION)) { 
      array_unshift($superglobals, $_SESSION); 
   } 
   foreach ($superglobals as $superglobal) { 
      extract($superglobal, EXTR_SKIP); 
   } 
   ini_set('register_globals', true); 
   }

echo "<HEAD><TITLE>Brooms Online! (build $ver)</TITLE></HEAD><BODY LEFTMARGIN='0' TOPMARGIN='0'>
<center>
<table width=$w cellpadding=0 cellspacing=0 border=0 BGCOLOR=Black>
<tr><td width=100% valign=top align=center>
<OBJECT classid=\"clsid:D27CDB6E-AE6D-11cf-96B8-444553540000\"
codebase=\"http://active.macromedia.com/flash2/cabs/swflash.cab#version=4,0,0,0\"
id=aj
width=$w height=$h>
<PARAM NAME=movie VALUE=\"boc chatW ".$ver.".swf?ip=$ip&userG=$cN&w=$w&h=$h&a=$a\">
<PARAM NAME=quality VALUE=high>
<PARAM NAME=bgcolor VALUE=#ffffff>
<EMBED src=\"boc chatW ".$ver.".swf?ip=$ip&userG=$cN&w=$w&h=$h&a=$a\" quality=high bgcolor=#ffffff
width=$w Height=$h
TYPE=\"application/x-shockwave-flash\"
PLUGINSPAGE=\"http://www.macromedia.com/shockwave/download/index.cgi?P1_Prod_Version=ShockwaveFlash\">
</EMBED>
</OBJECT>
</td></tr></table>
</center>
<center><br>
";

?>