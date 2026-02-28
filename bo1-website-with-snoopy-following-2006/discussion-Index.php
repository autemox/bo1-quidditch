<?php

include "header-Top.php";

if($boardname=="xanth") $fancyboardname="<b><font size=+1>Xanth Discussion Board</font></b>";
if($boardname=="offTopic") $fancyboardname="<b><font size=+1>Off-Topic Discussion Board</font></b>";
if($boardname=="rolePlaying") $fancyboardname="<b><font size=+1>Role-Playing Board</font></b>";
if($boardname=="brooms") $fancyboardname="<b><font size=+1>Brooms Online Discussion Board</font></b>";

$pagename="Discussion";
$noSoftBg=true;

include "header-Main.php";

echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Please keep the adult conspiricy in mind while posting anything on the discussion boards!  Do not create a new thread unless you have a good reason to do so (instead, post in thread already talking about your topic).  Only the top 20 threads are shown normally, but you can <a class=dblink href=".$boardname."-Index.php?allthreads=true>view all threads here</a>.  Thanks for posting!  Have fun! <p>

<table width=700><tr><td align=right>
<table cellspacing=0 cellpadding=0><tr><td width=500>$fancyboardname</td><td><table bgcolor=#CC3333 cellspacing=3 cellpadding=5><tr><td bgcolor=#CC3333>

<a class=dblink href=".$boardname."-Create.php><b><font color=white>Create a Thread</b></a>

</td></tr></table></table><table cellpadding=2 bgcolor=#CC3333><tr><td bgcolor=#CC3333 width=550>

<b><font color=white size=-1>Thread Subject:</td><td bgcolor=#CC3333 width=110><b><font color=white size=-1>Posted by:</td><td bgcolor=#CC3333 width=80><b><font color=white size=-1>Replies:</td><td bgcolor=#CC3333 width=150><b><font color=white size=-1>Last Response:</td></tr><tr><td colspan=4>

<table bgcolor=gray cellspacing=1 cellpadding=3>

";

$data=boardDB("SELECT datanum, subject, creator, lastpost_user, lastpost_date, replies FROM xo_".$boardname."_tableList ORDER BY lastpost_date DESC");  

$threadcount=0;
$color=FFFFCC;
while ($row=mysql_fetch_array($data))
{


$creator=$row["creator"];
$subject=$row["subject"];
$lastpost_user=$row["lastpost_user"];
$lastpost_date=$row["lastpost_date"];
$replies=$row["replies"];
$datanum=$row["datanum"];

if($subject=="") continue;


$threadcount++;
if($threadcount>20&&$allthreads!=true) continue;


if($color==FFFFFF) $color=FFFFCC;
else $color=FFFFFF;



$month=month_short("".$lastpost_date[5]."".$lastpost_date[6]."");


echo "<tr bgcolor=$color><td bgcolor=white width=500><a class=dblink href=".$boardname."-view.php?postid=$datanum&&page=1>$subject</a><font size=-10>";

if($replies>20)
	{
		$pages=$replies/20;
		$pages=ceil($pages);
		$pageset=true;
	}
else $pageset=false;

if($pageset==true) 
	{
	echo "$pagecount</a> ";
	echo " [page <a class=dblink href=".$boardname."-view.php?postid=$datanum&page=1>1</a> - <a class=dblink href=".$boardname."-view.php?postid=$datanum&page=$pages>$pages</a>]";
	}


echo "</td><td bgcolor=white width=100><font size=-1>";

$sitelink="members-ViewProfile.php?name=$creator";

$width=getProfileWidth($creator);
echo "<a class=link href=list.php#$creator>$creator</a>";

echo "</td><td bgcolor=white width=50 align=center><font size=-1>$replies</td><td bgcolor=white width=170><font size=-1> ";

$sitelink="members-ViewProfile.php?name=$lastpost_user";

if($replies==0) echo "no responses";
else
	{
 echo "<a class=link href=list.php#$lastpost_user>$lastpost_user</a>";

echo " on $month $lastpost_date[8]$lastpost_date[9]";

	}
echo "</td></tr>";

}

echo "

</table></table></table>



";




include "header-End.php";


?>