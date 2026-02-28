<?PHP

if (function_exists('database')!=true) 
{
;

function database($do)
{

$connection=mysql_connect("localhost","xanthian","supaworm") or die(mysql_error());

$db=mysql_select_db("xanthian_xo",$connection) or die(mysql_error());

$data=mysql_query($do,$connection) or die (mysql_error());

return $data;

}

function boardDB($do)
{

$connection=mysql_connect("localhost","xanthian","supaworm") or die(mysql_error());

$db=mysql_select_db("xanthian_boardDB",$connection) or die(mysql_error());

$data=mysql_query($do,$connection) or die (mysql_error());

return $data;

}

function bleeper($content)
{
$content=str_replace("<", "&lt;", $content);
$content=str_replace(">", "&gt;", $content);
$content=nl2br(trim($content));
$content=str_replace("<br />", " <br /> ", $content);
$content=str_replace(" ass", " [i]bleep[/i]", $content);
$content=str_replace("jackass", " [i]bleep[/i]", $content);
$content=str_replace("jerkass", " [i]bleep[/i]", $content);
$content=str_replace("dumbass", " [i]bleep[/i]", $content);
$content=str_replace("whore", "[i]bleep[/i]", $content);
$content=str_replace("fuck", "[i]bleep[/i]", $content);
$content=str_replace("shit", "[i]bleep[/i]", $content);
$content=str_replace("bitch", "[i]bleep[/i]", $content);
$content=str_replace("cum", "[i]bleep[/i]", $content);
$content=str_replace("penis", "[i]bleep[/i]", $content);

return $content;
}

function smilieIt($content)
{
$content=str_replace("\'", "'", $content);
$content=str_replace("[image=", "<center><img src=\"", $content);
$content=str_replace(".gif]", ".gif\"></center>", $content);
$content=str_replace(".jpg]", ".jpg\"></center>", $content);
$content=str_replace(".bmp]", ".bmp\"></center>", $content);
$content=str_replace(".png]", ".png\"></center>", $content);
$content=str_replace(".GIF]", ".GIF\"></center>", $content);
$content=str_replace(".JPG]", ".JPG\"></center>", $content);
$content=str_replace(".BMP]", ".BMP\"></center>", $content);
$content=str_replace(".PNG]", ".PNG\"></center>", $content);
$content=str_replace("&gt;:O", "<img src=graphics/smilies/crazy.gif>", $content);
$content=str_replace("&gt;:-O", "<img src=graphics/smilies/crazy.gif>", $content);
$content=str_replace(":-D", "<img src=graphics/smilies/biggrin.gif>", $content);
$content=str_replace(":D", "<img src=graphics/smilies/biggrin.gif>", $content);
$content=str_replace(":)", "<img src=graphics/smilies/smile.gif>", $content);
$content=str_replace(":-)", "<img src=graphics/smilies/smile.gif>", $content);
$content=str_replace(":-p", "<img src=graphics/smilies/tounge.gif>", $content);
$content=str_replace(":p", "<img src=graphics/smilies/tounge.gif>", $content);
$content=str_replace(":-P", "<img src=graphics/smilies/tounge.gif>", $content);
$content=str_replace(":P", "<img src=graphics/smilies/tounge.gif>", $content);
$content=str_replace(":-/", "<img src=graphics/smilies/eh.gif>", $content);
$content=str_replace(":-o", "<img src=graphics/smilies/omg.gif>", $content);
$content=str_replace(":o", "<img src=graphics/smilies/omg.gif>", $content);
$content=str_replace(";)", "<img src=graphics/smilies/sly.gif>", $content);
$content=str_replace(";-)", "<img src=graphics/smilies/sly.gif>", $content);
$content=str_replace(":(", "<img src=graphics/smilies/unhappy.gif>", $content);
$content=str_replace(":-(", "<img src=graphics/smilies/unhappy.gif>", $content);
$content=str_replace("-_-", "<img src=graphics/smilies/sleeping.gif>", $content);
$content=str_replace("-_o", "<img src=graphics/smilies/dozingoff.gif>", $content);
$content=str_replace("o_-", "<img src=graphics/smilies/dozingoff.gif>", $content);
$content=str_replace("<i>&gt;</i>.<i>&lt;</i>", "<img src=graphics/smilies/angry.gif>", $content);
$content=str_replace("<i>&gt;</i>_<i>&lt;</i>", "<img src=graphics/smilies/angry.gif>", $content);
$content=str_replace("<i>&lt;</i>.<i>&lt;</i>", "<img src=graphics/smilies/sneaky.gif>", $content);
$content=str_replace("<i>&gt;</i>.<i>&gt;</i>", "<img src=graphics/smilies/sneaky.gif>", $content);
$content=str_replace("9.9", "<img src=graphics/smilies/rolleyes.gif>", $content);
$content=str_replace("9_9", "<img src=graphics/smilies/rolleyes.gif>", $content);
$content=str_replace(":blush:", "<img src=graphics/smilies/blush.gif>", $content);
$content=str_replace(":b:", "<img src=graphics/smilies/blush.gif>", $content);
$content=str_replace(":hmmm:", "<img src=graphics/smilies/hmmm.gif>", $content);
$content=str_replace(":hm:", "<img src=graphics/smilies/hmmm.gif>", $content);
$content=str_replace("[/color]", "<font color=black>", $content);
$content=str_replace("[b]", "<b>", $content);
$content=str_replace("[/b]", "</b>", $content);
$content=str_replace("[u]", "<u>", $content);
$content=str_replace("[/u]", "</u>", $content);
$content=str_replace("[i]", "<i>", $content);
$content=str_replace("[/i]", "</i>", $content);
$content=str_replace("[color=red]", "<font color=red>", $content);
$content=str_replace("[color=blue]", "<font color=blue>", $content);
$content=str_replace("[color=green]", "<font color=green>", $content);
$content=str_replace("[color=purple]", "<font color=purple>", $content);
$content=str_replace("[color=gray]", "<font color=gray>", $content);
$content=str_replace("[color=orange]", "<font color=orange>", $content);
$content=str_replace("[color=brown]", "<font color=brown>", $content);
$content=str_replace("[color=black]", "<font color=black>", $content);
$content=str_replace("[color=pink]", "<font color=pink>", $content);
$content=str_replace("[color: red]", "<font color=red>", $content);
$content=str_replace("[color: blue]", "<font color=blue>", $content);
$content=str_replace("[color: green]", "<font color=green>", $content);
$content=str_replace("[color: purple]", "<font color=purple>", $content);
$content=str_replace("[color: gray]", "<font color=gray>", $content);
$content=str_replace("[color: orange]", "<font color=orange>", $content);
$content=str_replace("[color: brown]", "<font color=brown>", $content);
$content=str_replace("[color: black]", "<font color=black>", $content);
$content=str_replace("[color: pink]", "<font color=pink>", $content);
$content=str_replace("[color:red]", "<font color=red>", $content);
$content=str_replace("[color:blue]", "<font color=blue>", $content);
$content=str_replace("[color:green]", "<font color=green>", $content);
$content=str_replace("[color:purple]", "<font color=purple>", $content);
$content=str_replace("[color:gray]", "<font color=gray>", $content);
$content=str_replace("[color:orange]", "<font color=orange>", $content);
$content=str_replace("[color:brown]", "<font color=brown>", $content);
$content=str_replace("[color:black]", "<font color=black>", $content);
$content=str_replace("[color:pink]", "<font color=pink>", $content);
$content=str_replace("http<img src=graphics/smilies/eh.gif>", "http:/", $content);

return $content;

}

function boxItUp($avatar,$title,$content)
{
	echo "
<table cellpadding=0 cellspacing=0><tr><td width=1><img src=\"".$avatar."\"></td><td width=10000><table cellspacing=5><tr><td> $title </table><img src=graphics/news_underline.bmp><br></td></tr>
<tr><td colspan=2>

<table cellpadding=0 cellspacing=0><tr><td width=5></td><td valign=top><img src=graphics/news_sidebar.bmp></td><td width=5></td><td valign=top>


<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; $content 

</table>

</table>
<p>

";

}

function boxItUpWithCorners($avatar,$title,$content)
{
	echo "

<table cellpadding=0 cellspacing=0><tr><td width=1>
<img src=\"".$avatar."\"></td><td width=10000>
<table cellspacing=5><tr><td>$title</table>
<img src=graphics/news_underline.bmp><br></td></tr>
<tr><td colspan=2>

<table cellpadding=0 cellspacing=0><tr><td width=5></td><td valign=top><img src=graphics/news_sidebar.bmp></td><td width=5></td><td>

<table><tr><td> 

<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; $content 

</td></tr></table>

</td><td width=5></td><td valign=bottom rowspan=2><img src=graphics/news_sidebar2.bmp></td></tr><tr><td colspan=5 align=right><img src=graphics/news_underline2.bmp></table>

</table>
";

}


function DB_code($content)
{
$content=smilieIt($content);

$content=str_replace("</a><", "PLACEHOLDER222", $content);
$content=str_replace("<br><", "PLACEHOLDER223", $content);
$content=str_replace("<p><", "PLACEHOLDER224", $content);
$content=str_replace("</a>.<", "PLACEHOLDER225", $content);
$content=str_replace("<br>.<", "PLACEHOLDER226", $content);
$content=str_replace("<p>.<", "PLACEHOLDER227", $content);

$content=str_replace(">.<", "<img src=graphics/smilies/angry.gif>", $content);
$content=str_replace(">_<", "<img src=graphics/smilies/angry.gif>", $content);
$content=str_replace(">.>", "<img src=graphics/smilies/sneaky.gif>", $content);
$content=str_replace("<.<", "<img src=graphics/smilies/sneaky.gif>", $content);

$content=str_replace("PLACEHOLDER222", "</a><", $content);
$content=str_replace("PLACEHOLDER223", "<br><", $content);
$content=str_replace("PLACEHOLDER224", "<p><", $content);
$content=str_replace("PLACEHOLDER225", "</a>.<", $content);
$content=str_replace("PLACEHOLDER226", "<br>.<", $content);
$content=str_replace("PLACEHOLDER227", "<p>.<", $content);

$content=str_replace("href=http", "PLACEHOLDER_HREF", $content);
$content=str_replace("href=", "PLACEHOLDER_HREF2", $content);

$str=$content;
     $str = preg_replace('#([^\s]*)\@([^\s]*)\.([^\s]*)#','<a class=link href="mailto:\\1@\\2.\\3">\\1@\\2.\\3 </a>',$str);     
	 $str = preg_replace('=([^\s]*)(http://)([^\s]*)=','<a class=link href="\\2\\3" target=\'_new\'>\\2\\3</a>',$str);
     $str = preg_replace('=([^\s]*)(www.)([^\s]*)=','<a class=link href="http://\\2\\3" target=\'_new\'>\\2\\3</a>',$str);
$content=$str;


$content=str_replace("PLACEHOLDER_HREF", "href=http", $content);
$content=str_replace("PLACEHOLDER_HREF2", "href=", $content);


return $content;

}


function month_short($month)
{

if($month=="01") $month="Jan";
elseif($month=="02") $month="Feb";
elseif($month=="03") $month="March";
elseif($month=="04") $month="April";
elseif($month=="05") $month="May";
elseif($month=="06") $month="June";
elseif($month=="07") $month="July";
elseif($month=="08") $month="Aug";
elseif($month=="09") $month="Sep";
elseif($month=="10") $month="Oct";
elseif($month=="11") $month="Nov";
elseif($month=="12") $month="Dec";

return $month;

}


function month_long($month)
{

if($month=="01") $month="January";
elseif($month=="02") $month="February";
elseif($month=="03") $month="March";
elseif($month=="04") $month="April";
elseif($month=="05") $month="May";
elseif($month=="06") $month="June";
elseif($month=="07") $month="July";
elseif($month=="08") $month="August";
elseif($month=="09") $month="September";
elseif($month=="10") $month="October";
elseif($month=="11") $month="November";
elseif($month=="12") $month="December";

return $month;

}

function unaccent($text)
{
$trans = get_html_translation_table(HTML_ENTITIES); //Get the entities table into an array
foreach ($trans as $literal =>$entity){ //Create two arrays, for accented and unaccented forms
   if (ord($literal)>=192){ //Don't contemplate other characters such as fractions, quotes etc
     $replace[]=substr($entity,1,1); //Get 'E' from string '&Eaccute' etc.
     $search[]=$literal;}} //Get accented form of the letter
return str_replace($search, $replace, $text);
}

function get_single($name ,$data)
{
	while($row=mysql_fetch_array($data))
	{
		$name=$row[$name];
	}

	return $name;
}

function log_event($type, $description, $user)
{

	if(isset($HTTP_COOKIE_VARS[xouser])==true) $user=$HTTP_COOKIE_VARS[xouser];

	$ip=$_SERVER['REMOTE_ADDR'];

	$date=date("Y-n-d H:i:00");

	$data=database("INSERT INTO xo_accessLog (user, ip, date, description, type) VALUES ('$user', '$ip', '$date', '$description', '$type')");

}


function yearsPast($time1, $time2)
{
		$year1="$time1[0]$time1[1]$time1[2]$time1[3]";
		$month1="$time1[5]$time1[6]";
		$day1="".$time1[8]."".$time1[9]."";


		$year2="".$time2[0]."".$time2[1]."".$time2[2]."".$time2[3]."";
		$month2="".$time2[5]."".$time2[6]."";
		$day2="".$time2[8]."".$time2[9]."";


		$year=$year1-$year2;
		$month=$month1-$month2;
		$day=$day1-$day2;

		$month += $day/30;
		$year += $month/12;
		
		return $year;
}


function dateTime()
{
	$date=date("Y-m-d H:i:s");

	return $date;
}


function boxIt($iconname,$title,$content)
{


echo "<p>
<table cellpadding=0 cellspacing=0><tr><td width=1>
<img src=\"".$iconname."\"></td><td width=10000>
<table cellspacing=5><tr><td><b> $title </table>
<img src=graphics/news_underline.bmp><br></td></tr>
<tr><td colspan=2>

<table cellpadding=0 cellspacing=0><tr><td width=5></td><td valign=top><img src=graphics/news_sidebar.bmp></td><td width=5></td><td>

$content

</td><td width=5></td><td valign=bottom rowspan=2><img src=graphics/news_sidebar2.bmp></td></tr><tr><td colspan=5 align=right><img src=graphics/news_underline2.bmp></table>

</table>
</font>";


}


function getProfileWidth($name)
{


	$data=database("SELECT xcs FROM xo_profiles WHERE username='$name'");
	while ($row=mysql_fetch_array($data))
	{
		$xcs=$row["xcs"];
	}

	if($xcs!="undefined"&&$xcs!="") $widthofwindow=480;
	else $widthofwindow=340;

	return $widthofwindow;

}

function getProfileWidthEcho($name)
{


	$data=database("SELECT xcs FROM xo_profiles WHERE username='$name'");
	while ($row=mysql_fetch_array($data))
	{
		$xcs=$row["xcs"];
	}

	if($xcs!="undefined"&&$xcs!="") $widthofwindow=480;
	else $widthofwindow=340;

	echo $widthofwindow;

}


function addCharaVer()
	{

		$data=database("SELECT name FROM FLASH WHERE xoUse='theCharacter'"); 

		while ($row=mysql_fetch_array($data))
		{
			$charanum=$row["name"];
		}

		$charanum=str_replace("XCS", "", $charanum);
		$charanum=str_replace(" ", "", $charanum);
		$charanum=str_replace("character", "", $charanum);
		$charanum=str_replace("Character", "", $charanum);
		$charanum=str_replace("chara", "", $charanum);
		$charanum=str_replace(".SWF", "", $charanum);
		$charanum=str_replace(".swf", "", $charanum);

		return "&charanum=".$charanum;

	}


}

?>