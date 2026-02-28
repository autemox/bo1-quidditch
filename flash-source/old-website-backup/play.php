<?PHP

include "header-functions.php";
checkMember($HTTP_COOKIE_VARS[bsoUser2]);

include "header-acceptVars.php";
include "header.php";

// get info for this game
$data4=boDB("SELECT * FROM games WHERE iconFile='$g'");
while ($row4=mysql_fetch_array($data4))
{
	$gameType=$row4["gameType"];
	$gameName=$row4["gameName"];
	$description=$row4["description"];
	$iconFile=$row4["iconFile"];
	$swfFile=$row4["swfFile"];
	$difficulty=$row4["difficulty"];
	$reward=$row4["reward"];
	$disc=$row4["discussUrl"];
	$fun=$row4["fun"];
	$reviewCount=$row4["reviewCount"];
		
	$g=$row4["g_points"];
	$r=$row4["r_points"];
	$s=$row4["s_points"];
	$h=$row4["h_points"];
}

	if($g>$r && $g>$s && $g>$h) $winner="g";
	elseif($r>$g && $r>$s && $r>$h) $winner="r";
	elseif($s>$g && $s>$r && $s>$h) $winner="s";
	else $winner="h";

// calculate the handicap for this game based on a players items stats
$hc=0;


// the function to show top scores
function showTopScores($g,$perm) {
	if($g=="quidditch2"||$g=="quidditch1") {
		echo "<center><table cellpadding=5 width=100%>No scores are kept in this game.</table>";
	}
	else {
		echo "<center><table cellpadding=5 width=100%>";
		$data=boDB("SELECT username,score FROM highscores where perminant='$perm' AND game='$g' ORDER BY score DESC");
		while ($row = mysql_fetch_array($data)) {
			$user=$row["username"];
			$user[0]=strtoupper($user[0]);
			echo "<tr><td align=right>".$row["score"]."</td><td>- </td><td><a href=\"list.php?f=$user\">".$user."</a></td><td>";
		}
		if(isset($user)==false) echo "<tr><td align=center>No Recent Games</td></tr>";
		echo "</table>";
	}
}

if($iconFile=="sample"||$iconFile=="quidditch2"||$iconFile=="quidditch1") {
	$myTopScore="<center>This game does not record scores.";
}
else {
// get your top score
$data4=boDB("SELECT game_".$iconFile."_score FROM BSO WHERE username='$loggedAs'");
while ($row4=mysql_fetch_array($data4))
{
	$myTopScore=$row4["game_".$iconFile."_score"];
}
if($myTopScore==0) $myTopScore="never played.";
else $myTopScore.="&nbsp; &nbsp; &nbsp; (<a href=list.php?f=$loggedAs>".getDisplayName($loggedAs)."</a>)";
}

echo "<br><br><center><h2>Play A Game</h2><br><br><a href=games.php>&lt;-- Back to games list</a></center><br><br>";



echo "<center>

<table cellpadding=5 width=100%>
	<tr>
		<td align=center bgcolor=$c1 width=1><img src=\"graphics/icons/".$iconFile.".png\">
		</td>
		<td bgcolor=$c3 width=200>
			<iframe scrolling=\"no\" src =\"rateGame.php?g=$iconFile&n=$gameName\" width=\"470\" height=\"64\">
			</iframe>
		</td>";
		
if($iconFile!="sample"&&$iconFile!="quidditch2"&&$iconFile!="quidditch1") 
		{
echo "
		<td align=left bgcolor=$shade2[$winner] valign=center width=200 rowspan=4>
			<center><b>Score Leader:</b><br><table><tr><td height=10></td></tr><tr><td><img src=graphics/crests/".$winner."_crest.png></table>

			<br><br><center><b>Your Top Score:</b><br><table cellpadding=5><tr><td>$myTopScore</table>
			
			<br><br><b>All Time Top Scores:</b></center>
			
			";showTopScores($iconFile,1);echo "

			<br><br><b><center>Recent Top Scores:</b></center>

			";showTopScores($iconFile,0);echo "

		</td>";
		}
echo "
	</tr>
	<tr>
	<td colspan=2 bgcolor=$c3>
		<center><i>Discuss this game on the discussion board's <a href=\"$disc\">Official $gameName Thread</a>.</i>
	</td></tr><tr>
	<td colspan=2 bgcolor=$c3 width=1>";

	$bonus="none";

	// dumbledores day off game:
	if(isset($art)==true) {
		$bonus=$artist."[userart]".$art;
	}

if($swfFile=="AS2_Quidditch1"||$swfFile=="AS2_Quidditch2") {

	$filename=$swfFile;
	$var="g=".$swfFile."&n=".$loggedAs."&hc=".$hc."&a=".getAppearance($loggedAs);
	
	if($swfFile=="AS2_Quidditch1") { $w=1000; $h=400; }
	elseif($swfFile=="AS2_Quidditch2") { $w=720; $h=524; }
	else { $w=550; $h=400; }
	
	$var=str_replace("&", "[AND]", $var);
	echo "<iframe src =\"http://lysle.no-ip.org/playFlash.php?filename=".$filename."&var=".$var."\" width=\"".($w+20)."\" height=\"".($h+20)."\">
		<p>Your browser does not support iframes.</p>
	</iframe>";
}
elseif($swfFile=="AS2_Escape" || $swfFile=="AS2_Snake" || $swfFile=="AS2_Falldown" || $swfFile=="AS2_Potions" || $swfFile=="AS2_RonsDream") boEmbed($swfFile,"g=".$swfFile."&n=".$loggedAs."&hc=".$hc."&a=".getAppearance($loggedAs));
else boEmbed("Preloader","g=".$swfFile."&n=".$loggedAs."&b=".$bonus."&a=".getAppearance($loggedAs));

echo "
		</td>
	</tr>
	<tr>
		<td colspan=2 bgcolor=$c3>
			$description
		</td>
	</tr>
</table>";


include "footer.php";

?>