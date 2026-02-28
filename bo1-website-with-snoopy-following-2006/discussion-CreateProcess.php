<?php

include "header-Top.php";

if($boardname=="xanth") $fancyboardname="<b><font size=+1>Xanth Discussion Board</font></b>";
if($boardname=="offTopic") $fancyboardname="<b><font size=+1>Off-Topic Discussion Board</font></b>";
if($boardname=="rolePlaying") $fancyboardname="<b><font size=+1>Role-Playing Board</font></b>";
if($boardname=="brooms") $fancyboardname="<b><font size=+1>Brooms Online Discussion Board</font></b>";



$pagename="Create Thread";

include "header-Main.php";


$content=str_replace("<", "<i>&lt;</i>", $content);
$content=str_replace(">", "<i>&gt;</i>", $content);
$content=nl2br(trim($content));
$content=str_replace("ass", "<i>bleep</i>", $content);
$content=str_replace("whore", "<i>bleep</i>", $content);
$content=str_replace("fuck", "<i>bleep</i>", $content);
$content=str_replace("shit", "<i>bleep</i>", $content);
$content=str_replace("bitch", "<i>bleep</i>", $content);
$content=str_replace("cum", "<i>bleep</i>", $content);
$content=str_replace("penis", "<i>bleep</i>", $content);


$subject=str_replace("<", "<i>&lt;</i>", $subject);
$subject=str_replace(">", "<i>&gt;</i>", $subject);
$subject=nl2br(trim($subject));
$subject=str_replace("ass", "<i>bleep</i>", $subject);
$subject=str_replace("whore", "<i>bleep</i>", $subject);
$subject=str_replace("fuck", "<i>bleep</i>", $subject);
$subject=str_replace("shit", "<i>bleep</i>", $subject);
$subject=str_replace("bitch", "<i>bleep</i>", $subject);
$subject=str_replace("cum", "<i>bleep</i>", $subject);
$subject=str_replace("penis", "<i>bleep</i>", $subject);


$subject=str_replace("[sticky]", "", $subject);




$date=date("Y-n-d H:i:00");

if(isset($HTTP_COOKIE_VARS[bsoUser])==true) $creator=$HTTP_COOKIE_VARS[bsoUser];
else $creator="Anonymous";

$data=boardDB("INSERT INTO xo_".$boardname."_tableList (subject, creator, lastpost_user,  lastpost_date, replies) VALUES ('$subject', '$creator', '$creator', '$date', '0')");

$data=boardDB("SELECT datanum FROM xo_".$boardname."_tableList WHERE lastpost_date='$date'");

$datanum=get_single("datanum", $data);


$data=boardDB("CREATE TABLE xo_".$boardname."_".$datanum." (
`datanum` TINYINT NOT NULL AUTO_INCREMENT,
`creator` VARCHAR( 50 ) NOT NULL ,
`subject` VARCHAR( 100 ) NOT NULL ,
`content` TEXT NOT NULL ,
`date` DATETIME NOT NULL ,
`edited` DATETIME NOT NULL ,
PRIMARY KEY ( `datanum` ) ,
INDEX ( `creator` , `subject` , `date`, `edited`  ) 
);");

$data=boardDB("INSERT INTO xo_".$boardname."_".$datanum." (subject, creator, content, date) VALUES ('$subject', '$creator', '$content', '$date')");

log_event("<font color=993399>...Has created a ".$boardname." Thread</font>", "<b>Subject:</b> $subject <p><b>Content:</b> $content", "$creator"); 


echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Your thread has been posted.  You can view your thread by clicking <a class=dblink href=".$boardname."-view.php?postid=$datanum&&page=1>here</a>.<p>



";

include "header-End.php";


?>