<?php

include "header-Top.php";


if($boardname=="xanth") $fancyboardname="<b><font size=+1>Xanth Discussion Board</font></b>";
if($boardname=="offTopic") $fancyboardname="<b><font size=+1>Off-Topic Discussion Board</font></b>";
if($boardname=="rolePlaying") $fancyboardname="<b><font size=+1>Role-Playing Board</font></b>";
if($boardname=="brooms") $fancyboardname="<b><font size=+1>Brooms Online Discussion Board</font></b>";


$pagename="Reply to Thread";

$JavaFunctions=true;
$noSoftBg=true;

include "header-Main.php";

$RSubject=str_replace("_", " ", $subject);

if(isset($HTTP_COOKIE_VARS[bsoUser])!=true) 
{
	echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sorry, you cannot create or reply to threads if you are not logged in.  This is done to ensure the quality of our discussion boards.";
	exit;
}

echo "

<center><form type=post name=shoutit action=".$boardname."-ReplyProcess.php>

<table width=700><tr><td align=right><table bgcolor=#CC3333 cellspacing=3><tr><td align=center>

  <b><font color=white>Subject:</b> Re: $RSubject
</td></tr><tr><td bgcolor=white valign=bottom>

<table><tr><td>

	<table bgcolor=gray cellspacing=1 width=165><tr><td bgcolor=white colspan=4 align=center>
<a class=dblink href=\"Javascript:insemot(' [b]  [/b] ')\"><font size=2><b>Bold Text</a> </td><td bgcolor=white colspan=4 align=center> <i><a class=dblink href=\"Javascript:insemot(' [i]  [/i] ')\"><font size=2>Italic Text</a>

</td></tr><tr>
	
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot(':-)')\"><img src='graphics/smilies/smile.gif' border=0 alt=':-) '></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot(':-(')\"><img src='graphics/smilies/unhappy.gif' border=0 alt=':-( '></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot(':-D')\"><img src='graphics/smilies/biggrin.gif' border=0 alt=':-D '></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot('-_-')\"><img src='graphics/smilies/sleeping.gif' border=0 alt='-_-'></a></table></td></tr><tr>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot(':-/')\"><img src='graphics/smilies/eh.gif' border=0 alt=':-/ '></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot(':-O')\"><img src='graphics/smilies/omg.gif' border=0 alt=':-O '></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot(';-)')\"><img src='graphics/smilies/sly.gif' border=0 alt=';-)'></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot(':-P')\"><img src='graphics/smilies/tounge.gif' border=0 alt=':-P '></a></table></td></tr><tr>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot('-_o')\"><img src='graphics/smilies/dozingoff.gif' border=0 alt='-_o'></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot('>:O')\"><img src='graphics/smilies/crazy.gif' border=0 alt='>:O'></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot('>_<')\"><img src='graphics/smilies/angry.gif' border=0 alt='>_<'></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot('>.>')\"><img src='graphics/smilies/sneaky.gif' border=0 alt='>.>'></a></table>
		</td></tr><tr>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot('9_9')\"><img src='graphics/smilies/rolleyes.gif' border=0 alt='9_9'></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot(':blush:')\"><img src='graphics/smilies/blush.gif' border=0 alt=':b:'></a></table></td>
		<td colspan=2 bgcolor=white align=center><table cellpadding=3><tr><td><a href=\"Javascript:insemot(':hmmm:')\"><img src='graphics/smilies/hmmm.gif' border=0 alt=':hm:'></a></table></td>
		<td colspan=2 bgcolor=white>

</td></tr><tr><td colspan=8 bgcolor=white><br></td></tr><tr>

<td bgcolor=black><center><a href=\"Javascript:insemot('[color=red]')\"><img border=0 src=graphics/color_pa.gif></a></td>

<td bgcolor=blue><a href=\"Javascript:insemot('[color=blue]')\"><img border=0 src=graphics/color_pa.gif></a></td>
<td bgcolor=green><a href=\"Javascript:insemot('[color=green]')\"><img border=0 src=graphics/color_pa.gif></a></td>
<td bgcolor=red><a href=\"Javascript:insemot('[color=red]')\"><img border=0 src=graphics/color_pa.gif></a></td>

<td bgcolor=orange><a href=\"Javascript:insemot('[color=orange]')\"><img border=0 src=graphics/color_pa.gif></a></td>
<td bgcolor=purple><a href=\"Javascript:insemot('[color=purple]')\"><img border=0 src=graphics/color_pa.gif></a></td>
<td bgcolor=gray><a href=\"Javascript:insemot('[color=gray]')\"><img border=0 src=graphics/color_pa.gif></a></td>
<td bgcolor=pink><a href=\"Javascript:insemot('[color=pink]')\"><img border=0 src=graphics/color_pa.gif></a></td>

</table>


</td><td>

<table><tr><td>
<textarea COLS=50 ROWS=10 WRAP=virtual name=content>$content</textarea>
<input type=hidden value=\"$thread\" name=datanum>
</td></tr><tr><td>

<center><input type=submit value=\"Reply to Thread\"></center>

</table>
</table>
</table>

<table bgcolor=#CC3333 cellspacing=3 cellpadding=5><tr><td bgcolor=#CC3333>

<a class=dblink href=".$boardname."-Index.php><b><font color=white>Back to Index</b></a>

</td></tr></table>


<p>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 


";





include "header-End.php";


?>