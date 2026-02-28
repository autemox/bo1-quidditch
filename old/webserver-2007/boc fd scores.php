<?php

include "worgHeader.php";

$data=database("SELECT * FROM hs_fd ORDER BY score ASC");
while ($row = mysql_fetch_array($data)) 
{
	$player = $row["player"];
	$score = $row["score"];
	$datanum = $row["datanum"];

	echo "temp_$sentScore = $score <br>";

	if($stoploop!=true&&$sentScore>$score)
	{
		$stoploop=true;
		$save=$datanum;
		
	}
}

if(isset($save)==true)
{
	$data=database("UPDATE hs_fd SET player='$user',score='$sentScore' WHERE datanum='$save'");
	echo "topScore=1";
}


?>