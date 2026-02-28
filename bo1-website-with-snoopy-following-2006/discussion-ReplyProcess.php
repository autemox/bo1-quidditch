<?php

include "header-Top.php";

if($boardname=="xanth") $fancyboardname="<b><font size=+1>Xanth Discussion Board</font></b>";
if($boardname=="offTopic") $fancyboardname="<b><font size=+1>Off-Topic Discussion Board</font></b>";
if($boardname=="rolePlaying") $fancyboardname="<b><font size=+1>Role-Playing Board</font></b>";
if($boardname=="brooms") $fancyboardname="<b><font size=+1>Brooms Online Discussion Board</font></b>";


$pagename="Reply to Thread";

include "header-Main.php";

$content=bleeper($content);




$date=date("Y-n-d H:i:00");

if(isset($HTTP_COOKIE_VARS[bsoUser])==true) $creator=$HTTP_COOKIE_VARS[bsoUser];
else $creator="Anonymous";

$data=boardDB("SELECT replies FROM xo_".$boardname."_tableList WHERE datanum='$datanum'");

$replies=get_single("replies", $data);
$replies++;

$data=boardDB("UPDATE xo_".$boardname."_tableList SET replies='$replies',lastpost_user='$creator',lastpost_date='$date' WHERE datanum='$datanum'");

$data=boardDB("INSERT INTO xo_".$boardname."_".$datanum." (creator, content, date) VALUES ('$creator', '$content', '$date')");

$data=boardDB("SELECT datanum FROM xo_".$boardname."_".$datanum." WHERE date='$date'");
$view=get_single("datanum", $data);

log_event("<font color=CC00CC>...Has replied to a thread</font>", "<b>Subject:</b> $subject <p><b>Content:</b> $content", "$creator"); 


echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Your thread has been posted.  You can view your thread by clicking <a class=dblink href=".$boardname."-view.php?postid=".$datanum."&&page=recent#".$view.">here</a>, or you can <a class=dblink href=".$boardname."-Index.php>Return to the Discussion Index</a>.<p>

&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 


";

include "header-End.php";


?>