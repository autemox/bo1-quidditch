<?php

include "worgHeader.php";

$password=md5($pass);
$username=strtolower($user);

$lastLoginDate=dateTime();
$data=database("SELECT * FROM accounts WHERE username='$username'");

while ($row = mysql_fetch_array($data)) 
{
	$DBusername = $row["username"];
	$DBpassword = $row["password"];

	$appearance = $row["appearance"];
	$xp = $row["xp"];
	$usernameFormatted = $row["usernameFormatted"];
	$particleEffects = $row["particleEffects"];
	$quidditchStands = $row["quidditchStands"];
	$highRender = $row["highRender"];
	$darkenChat = $row["darkenChat"];
	$hintBoxes = $row["hintBoxes"];
	$directionalKeys = $row["directionalKeys"];
	$actionKey = $row["actionKey"];
	$email = $row["email"];

}

$rec=file_get_contents ("http://lysle.net/bo/newBuild.php?user=".$user."&pass=".$pass."");
$split=explode("&",$rec);
$siteTest=$split[0];
if(isset($split[1])==true&&isset($email)==false) $email=$split[1];


//echo $siteTest."<p>";

if($DBusername==$username||$siteTest=="good"||$siteTest=="bad")
{
	if($DBpassword==$password)
	{
		// login success
		print "logInResponse=success&appearance=$appearance&usernameUnformatted=$username&usernameFormatted=$usernameFormatted&xp=$xp&particleEffects=$particleEffects&quidditchStands=$quidditchStands&highRender=$highRender&darkenChat=$darkenChat&hintBoxes=$hintBoxes&directionalKeys=$directionalKeys&actionKey=$actionKey&email=$email";
	}
	else if($siteTest=="good")
	{
		print "logInResponse=straightToCC&emailS=$email";
	}
	else
	{
		// name already taken
		print "logInResponse=fail";
	}
}
else
{
	// create a new account
	print "logInResponse=createAccount";
}


?>