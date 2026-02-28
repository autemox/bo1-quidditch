<?php

include "worgHeader.php";

$password=md5($pass);
$username=strtolower($user);

$data=database("SELECT * FROM accounts WHERE username='$username'");

while ($row = mysql_fetch_array($data)) 
{
	$DBusername = $row["username"];
	$DBpassword = $row["password"];
}


if($DBusername==""||isset($DBusername)==false)
{
	// make a new account
	//include "http://xanthians.com/worg/updateDatabase.php?username=$username&password=$password&email=$email";
	$lastLoginDate=dateTime();
	$registrationDate=dateTime();
	$xp=0;
	
	$data=database("INSERT INTO accounts (username,password,appearance,email,usernameFormatted,particleEffects,quidditchStands,highRender,darkenChat,hintBoxes,directionalKeys,actionKey,xp) VALUES ('$username', '$password', '$appearance', '$email','$user','1','1','high','0','1','arrows','space','0')");

	$rec=file_get_contents ("http://lysle.net/bo/newBuild_updateAccount.php?new=true&user=".$user."&pass=".$password."&appearance=".$appearance."&email=".$email."&xp=0");

	echo "&logInResponse=success&usernameFormatted=$user&usernameUnformatted=$username&xp=$xp&particleEffects=1&quidditchStands=1&highRender=high&darkenChat=0&hintBoxes=1&directionalKeys=arrows&actionKey=space";
}
elseif($DBpassword==$password)
{
	// change an old account
	
	$display="";
	if(isset($particleEffects)==true) $display.="particleEffects='$particleEffects',";
	if(isset($appearance)==true) $display.="appearance='$appearance',";
	if(isset($quidditchStands)==true) $display.="quidditchStands='$quidditchStands',";
	if(isset($highRender)==true) $display.="highRender='$highRender',";
	if(isset($darkenChat)==true) $display.="darkenChat='$darkenChat',";
	if(isset($hintBoxes)==true) $display.="hintBoxes='$hintBoxes',";
	if(isset($directionalKeys)==true) $display.="directionalKeys='$directionalKeys',";
	if(isset($actionKey)==true) $display.="actionKey='$actionKey',";
	if(isset($xp)==true) $display.="xp='$xp',";
	$display.="usernameFormatted='$user'";

	$rec=file_get_contents ("http://lysle.net/bo/newBuild_updateAccount.php?new=false&user=".$username."&pass=".$pass."&email=".$email."&appearance=".$appearance."&xp=$xp");

	$data=database("UPDATE accounts SET $display WHERE username='$username'");

	echo "&logInResponse=success&usernameFormatted=$user&usernameUnformatted=$username&rec=$rec";
}
else
{
	// failed
	echo "logInResponse=fail2";
}




?>