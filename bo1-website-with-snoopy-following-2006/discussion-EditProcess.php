<?php

include "header-Top.php";

if($boardname=="xanth") $fancyboardname="<b><font size=+1>Xanth Discussion Board</font></b>";
if($boardname=="offTopic") $fancyboardname="<b><font size=+1>Off-Topic Discussion Board</font></b>";
if($boardname=="rolePlaying") $fancyboardname="<b><font size=+1>Role-Playing Board</font></b>";
if($boardname=="brooms") $fancyboardname="<b><font size=+1>Brooms Online Discussion Board</font></b>";

$pagename="Post Edited";

include "header-Main.php";




$data=boardDB("SELECT creator FROM xo_".$boardname."_".$thread." WHERE datanum='$post'");

	while($row=mysql_fetch_array($data))
	{
		$creator=$row["creator"];
	}

$user=$HTTP_COOKIE_VARS[bsoUser];
if($user!=$creator&&$HTTP_COOKIE_VARS[xoadmin]!=1)
{
echo "Error:  You must login under the proper syntax to edit this post.";
exit;
}


if($delete==true)
{

	$data=boardDB("DELETE FROM xo_".$boardname."_".$thread." WHERE datanum='$post'");
	log_event("<font color=CC00CC>...Has deleted a post</font>", "", "$user");

	echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Your post has been deleted.  You cannot view this post by clicking <a class=dblink href=".$boardname."-view.php?postid=$thread&&page=recent>here</a>, because its deleted.  Its gone.  Forget about it.<p>firstpost: $firstpost <P> postid: $postid";

	$data4=boardDB("SELECT replies FROM xo_".$boardname."_tableList WHERE datanum='$postid'");  

	while($row4=mysql_fetch_array($data4))
	{
		$replyCount=$row4["replies"];
	}

	$replyCount--;

	$data=boardDB("UPDATE xo_".$boardname."_tableList SET replies='$replyCount' WHERE datanum='$postid'");

	if($firstpost==true) $data=boardDB("DELETE FROM xo_".$boardname."_tableList WHERE datanum='$postid'");

}
else
{


$content=bleeper($content);




$date=date("Y-n-d H:i:00");

$data=boardDB("UPDATE xo_".$boardname."_".$thread." SET subject='$subject', content='$content', edited='$date' WHERE datanum='$post'");

log_event("<font color=CC00CC>...Has edited a post</font>", "<b>Subject:</b> $subject <p><b>Content:</b> $content", "$creator"); 


echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Your post has been modified.  You can view this thread by clicking <a class=dblink href=".$boardname."-view.php?postid=$thread&&page=recent>here</a>.<p>



";

}

include "header-End.php";


?>