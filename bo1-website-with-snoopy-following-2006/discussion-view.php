<?php

include "header-Top.php";
include "header-PHPFunctions.php";

if($boardname=="xanth") $fancyboardname="<b><font size=+1>Xanth Discussion Board</font></b>";
if($boardname=="offTopic") $fancyboardname="<b><font size=+1>Off-Topic Discussion Board</font></b>";
if($boardname=="rolePlaying") $fancyboardname="<b><font size=+1>Role-Playing Board</font></b>";
if($boardname=="brooms") $fancyboardname="<b><font size=+1>Brooms Online Discussion Board</font></b>";


if($HTTP_COOKIE_VARS[xoXcsRefuse]!=1)
{

	$thisuser=$HTTP_COOKIE_VARS[bsoUser];
	$data=database("SELECT xcsRefuse FROM xo_profiles WHERE username='$thisuser'"); 

	while ($row=mysql_fetch_array($data))
	{
		$xcsRefuse=$row["xcsRefuse"];
	}

	if($xcsRefuse==1) 
	{
		setcookie('xoXcsRefuse', 1,time()+60*60*24*7*30);
		$warningXcsRefuse=1;
	}
}

$pagename="View Discussion";
$noSoftBg=true;

include "header-Main.php";

echo "<table><tr><td><table cellpadding=0 cellspacing=0><tr><td align=right>";

$data=boardDB("SELECT replies FROM xo_".$boardname."_tableList WHERE datanum='$postid'");

$replies=get_single("replies", $data);

if($replies>20)
{
	$pages=$replies/20;
	$pages=ceil($pages);
	$pageset=true;
}
else $pageset=false;

if($pageset==true) 
{
	echo "<table cellpadding=0 cellspacing=0><tr><td width=400 align=right><b> Page ";
	$comma="";
	for($pagecount=1;$pagecount<=$pages;$pagecount++) 
	{
		echo "$comma ";
		if($pagecount!=$page) echo "<a class=dblink href=".$boardname."-view.php?postid=$postid&page=$pagecount>";
		echo "$pagecount</a>";
		$comma=",";
	}
}
else echo "<table cellpadding=0 cellspacing=0><tr><td width=400>";

echo "</td><td width=10></td><td align=center bgcolor=#CC3333>

<table><tr><td>
<a class=dblink href=".$boardname."-Create.php><font color=white><b>Create a Thread</a>
</table>

</td><td width=10></td><td align=center bgcolor=#CC3333>

<table><tr><td>
<a class=dblink href=".$boardname."-Index.php><font color=white><b>Discussion Index</a>
</table>

</td><td width=10></td><td align=center bgcolor=#CC3333>";


$data=boardDB("SELECT datanum, edited, subject, creator, content, date FROM xo_".$boardname."_".$postid." ORDER BY datanum ASC");  

$post=0;

while ($row=mysql_fetch_array($data))
{
	$edited=$row["edited"];
	$postnum=$row["datanum"];
	$subject=$row["subject"];
	$creator=$row["creator"];
	$content=$row["content"];
	$date=$row["date"];

	// subject line
	if($post==0)
	{		
		$RSubject=str_replace(" ", "_", $subject);
	
		echo "
<table><tr><td>
<a class=dblink href=".$boardname."-Reply.php?thread=$postid&subject=".$RSubject."><font color=white><b>Reply</a>
</table>

</td></tr><tr><td colspan=7><table bgcolor=#CC3333>
";

	$ifFirstPost="&firstpost=true";

	}
	else $ifFirstPost="";

	// count which post this is
	$post++;
	//echo "$post <br>";

	// continue if this post shouldnt be on this page
	if($page=='recent'&&$pageset==true) $page=$pages;
	elseif($page=='recent'&&$pageset==false) $page=1;


	if(isset($page)==true&&($page*20-20)>=$post||($page*20)<$post)
	{
		//echo "UH OH";
		if($post==1)
		{
			$RSubject=str_replace(" ", "_", $subject);
			$allsub=$subject;
			$stopsubject=1;
			if($page!=1&&$page!='recent') 
			{
				//echo "ERROR 1";
				continue;
			}
		}
		else 
		{
			//echo "ERROR 2";
			continue;
		}
	}

	echo "<tr><td bgcolor=white rowspan=2 valign=top width=200><br>";

	$user=$HTTP_COOKIE_VARS[bsoUser];

	$userFind=$HTTP_COOKIE_VARS[bsoUser];
	$data4=database("SELECT avatar FROM BSO WHERE username='$userFind'");
	while ($row4=mysql_fetch_array($data4))
	{
		$avatarFind=$row4["avatar"];
	}

	$showicon="<img src=".$avatarFind.".gif>";


	echo "<center><b><a class=link href=list.php#$creator>$creator</a></b><br>";

	$content=DB_code($content);
	$signature=DB_code($signature);

	$month=month_short("".$date[5]."".$date[6]."");

	if($date[8]=="0") $date[8]=" ";

	$time="".$date[11]."".$date[12]."";

	if($time>12)
	{
		$time=$time-12;
		$ext=PM;
	}
	else $ext=AM;

	echo "<table><tr><td><font size=1> </font><br> $showicon </table><br><font size=-10>$time:$date[14]$date[15] $ext ($month $date[8]$date[9], $date[0]$date[1]$date[2]$date[3])</font><br>

</td><td bgcolor=#CC3333>

<table width=100%><tr><td>

<font color=white size=-1><b>Subject: </b> ";




	if($stopsubject!=1) $allsub=$subject;
	else echo "Re: ";

	$stopsubject=1;

	echo "$allsub
	
</td><td align=right><font size=-1>";

	if($user==$creator) $showthatstuff=true;
	elseif($HTTP_COOKIE_VARS[xoadmin]==1&&$webmaster!=1) $showthatstuff=true;
	elseif ($HTTP_COOKIE_VARS[xoadmin]==1&&$ifFirstPost!="") $showthatstuff=true;
	else $showthatstuff=false;

	if($showthatstuff==true) echo "<a class=dblink href=\"".$boardname."-Edit.php?thread=$postid&post=$postnum\"><font color=white>Edit</a> | <a class=dblink href=".$boardname."-Edit.php?thread=$postid&post=$postnum&delete=true&postid=".$postid."".$ifFirstPost."><font color=white>Delete</a> | ";


	echo "<a class=dblink href=".$boardname."-Reply.php?thread=$postid&subject=".$RSubject."><font color=white>Reply</a> </table>

</td></tr><tr><td bgcolor=white>";

	echo "<table cellpadding=5><tr><td valign=top><img src=graphics/board_liner.gif></td><td valign=top> $content &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp";


	if($edited!="0000-00-00 00:00:00") echo "<br><center><table><tr><td><font size=-1000>this post has been edited: $edited[5]$edited[6]-$edited[8]$edited[9]-$edited[2]$edited[3] at $edited[11]$edited[12]:$edited[14]$edited[15] </font></table></center> ";

	$postnum++;


	echo "</table></td></tr>";

}

echo "</table></td></tr><tr><td align=right>";

if($replies>20)
{
	$pages=$replies/20;
	$pages=ceil($pages);
	$pageset=true;
}
else $pageset=false;

if($pageset==true) 
{
	echo " <b>Page ";
	$comma="";
	for($pagecount=1;$pagecount<=$pages;$pagecount++) 
	{
		echo "$comma ";
		if($pagecount!=$page) echo "<a class=dblink href=".$boardname."-view.php?postid=$postid&page=$pagecount>";
		echo "$pagecount</a>";
		$comma=",";
	}		
}

echo "</td><td width=10></td><td align=center bgcolor=#CC3333>

<table><tr><td>
<a class=dblink href=".$boardname."-Create.php><font color=white><b>Create a Thread</a>
</table>

</td><td width=10></td><td align=center bgcolor=#CC3333>

<table><tr><td>
<a class=dblink href=".$boardname."-Index.php><font color=white><b>Discussion Index</a>
</table>

</td><td width=10></td><td align=center bgcolor=#CC3333>

<table><tr><td>
<a class=dblink href=".$boardname."-Reply.php?thread=$postid&subject=".$RSubject."><font color=white><b>Reply</a>
</table>

</td></tr><tr><td colspan=7><table bgcolor=#CC3333></table></table>

&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ;";

include "header-End.php";


?>