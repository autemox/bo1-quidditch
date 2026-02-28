<?PHP

include "header-Top.php";

include "header-PHPFunctions.php";

echo "<HEAD><TITLE>Brooms Online - A Multiplayer Online Quidditch Game</TITLE>


";

//include("header-JavaFunctions.php");



$userFind=$HTTP_COOKIE_VARS[bsoUser];
if(isset($userFind)) 
{
	$data=database("SELECT xp FROM BSO WHERE username='$userFind'");
	while ($row=mysql_fetch_array($data))
	{
		$xp=$row["xp"];
	}

	$xp++;

	$date=dateTime();
	$ip=$_SERVER['REMOTE_ADDR'];
	$data=database("UPDATE BSO SET logged='$date',xp='$xp',ip='$ip' WHERE username='$userFind'");
}


if($redir=="index.php") echo "<SCRIPT LANGUAGE=\"JavaScript\">
				<!-- Original:  desypfa@hotmail.com -->
				<!-- Modified:  Benjamin Wright, Editor -->
				<!-- This script and many more are available free online at -->
				<!-- The JavaScript Source!! http://javascript.internet.com -->
				<!-- Begin
				redirTime = \"1000\";
				redirURL = \"index.php\";
				function redirTimer() { self.setTimeout(\"self.location.href = redirURL;\",redirTime); }
				//  End -->
				</script>";

if($JavaFunctions==true) echo "

<script language=\"Javascript\" type=\"text/javascript\">
function insemot(emot) {

		if (document.shoutit.content.createTextRange && document.shoutit.content.caretPos) {

			var caretPos = document.shoutit.content.caretPos;

			caretPos.text = caretPos.text.charAt(caretPos.text.length - 1) == ' ' ? emot + ' ' : emot;

			document.shoutit.content.focus();

		} else {

			document.shoutit.content.value+=emot;

			document.shoutit.content.focus();

		}

}
</script>

<SCRIPT LANGUAGE=\"JavaScript\"><!-- 
function openURL()
{ 

// grab index number of the selected option
selInd = document.theForm.aaa.selectedIndex; 

// get value of the selected option
goURL = document.theForm.aaa.options[selInd].value;

// redirect browser to the grabbed value (here a URL)
top.location.href = goURL; 

}

//--> 
</SCRIPT>
";

echo "



<style type=\"text/css\">

			<!--
			BODY
			{
			font-family:arial;
			}
			 .fixed {font-size:13px;font-family:arial;}
			-->

			body {background-color:#FFFFFF; }

			a.link:link {text-decoration:none; color:#CC3333; }
			a.link:visited {text-decoration:none; color:#CC3333; }
			a.link:active {text-decoration:none; color:#FF0000; }
			a.link:hover {text-decoration:none; color:#FF0000; }

			a.dblink:link {text-decoration:none; color:#CC3333; }
			a.dblink:visited {text-decoration:none; color:#CC3333; }
			a.dblink:active {text-decoration:none; color:#FF0000; }
			a.dblink:hover {text-decoration:none; color:#FF0000; }


			</style> 

			
<!-- Copy and Paste it just above </BODY> </HTML> tags in your HTML Document--> 

<SCRIPT type=\"text/javascript\">
/*
Snoopy Follow Cursor Trail
Visit http://www.rainbow.arch.scriptmania.com/scripts/
*/

var Ver4=parseInt(navigator.appVersion.charAt(0))>=4
var IE=navigator.appName.indexOf(\"Microsoft\")!=-1
var al, imagesrc, ex=-32, ey=-32, x0=-32, y0=-32
  
function MoveSnoop()
{
  if (Math.abs(ex-x0)>=10) { x0+=Math.floor((ex-x0)*0.1) }
  else if (ex!=x0) { x0+=Math.abs(ex-x0)/(ex-x0) }
  if (Math.abs(ey-y0)>=10) { y0+=Math.floor((ey-y0)*0.1) }
  else if (ey!=y0) { y0+=Math.abs(ey-y0)/(ey-y0) }
  
  imagesrc=\"\"
  if ( (ex<x0) && ( (x0-ex) > Math.abs(y0-ey)/2 ) )
  { imagesrc=\"snoopl.gif\"
    if ( (x0-ex) < Math.abs(y0-ey)*2 )
    { if (ey<y0) imagesrc=\"snoopl.gif\"
      if (ey>y0) imagesrc=\"snoopl.gif\"
    }
  }
  if ( (ex>x0) && ( (ex-x0) > Math.abs(y0-ey)/2) )
  { imagesrc=\"snoopr.gif\"
    if ( (ex-x0) < Math.abs(y0-ey)*2 )
    { if (ey<y0) imagesrc=\"snoopr.gif\"
      if (ey>y0) imagesrc=\"snoopr.gif\"
    }
  }
  if (imagesrc==\"\")
  { if (ey<y0) imagesrc=\"snoopr.gif\"
    if (ey>y0) imagesrc=\"snoopr.gif\"
    if ((ex==x0)&&(ey==y0)) imagesrc=\"snoop.gif\"
  }
  
  if (Ver4)
  { if (!IE)
    { document.FlyLayer.document.images.fly.src=imagesrc }
    else document.all.FlyLayer.document.images.fly.src=imagesrc
  }
  al.left=x0-47
  al.top=y0

  setTimeout(\"MoveSnoop();\",100)
}

function MainMouseEvent(e)
{ 
  if (Ver4)
  { if (!IE)
    { ex=e.pageX
      ey=e.pageY }
    else
    { ex=event.clientX + document.body.scrollLeft
      ey=event.clientY + document.body.scrollTop }
  }
}

function ScriptSetup()
{ 
  isIm = (document.images) ? 1 : 0
  if (isIm)
  { arImLoad = new Array
    ('snoop','snoopl','snoopr')
    arImList = new Array ()
    for (counter in arImLoad)
    { arImList[counter] = new Image()
      arImList[counter].src = arImLoad[counter] + '.gif'
    }
  }
  
  if (Ver4)
  { if (!IE)
    { al=document.FlyLayer
      document.captureEvents(Event.MOUSEMOVE)
    }
    else
    { al=document.all.FlyLayer.style }
    document.onmousemove = MainMouseEvent
    MoveSnoop()
  }
}

function ShowSnoop()
{ 
  if(Ver4)
  { s ='<DIV STYLE=\"visibility:hidden\"></DIV>'
    s+='<DIV ID=\"FlyLayer\" STYLE=\"position:absolute; '
    s+='top:-32; left:-32; width:32; height:32\">'
    s+=''
    s+='<IMG NAME=\"fly\" SRC=\"snoop.gif\" border=0>'
    s+='</A></DIV>'
    document.writeln(s)
  }
}

window.onload = ScriptSetup
ShowSnoop()

</SCRIPT>


</HEAD>";

if($redir=="index.php") echo "<body onLoad=\"if(parent.frames.length!=0)top.location='$thisdir';redirTimer()\">";
else echo "<body>";


echo "<font face=arial>

<center>

<br><br>

<table cellspacing=8 bgcolor=CC0000 width=500><tr><td bgcolor=white><center><a href=http://xanthians.com/bo/><img border=0 alt=\"Brooms Online:  A Multiplayer Online Harry Potter Quidditch Arcade-Style 2D Ad-free Free-ware Homemade Flash Game\" src=\"bo title.PNG\"></a></td></tr><tr><td bgcolor=white><center>
<table cellpadding=5 border=1><tr><td align=center width=166><b><a class=link href=index.php>Launcher</a> </td><td align=center width=166><b> <a class=link href=show.php?s=updates>Updates</a> </td><td align=center width=166><b> <a class=link href=\"show.php?s=instructions\">Instructions</a> </td></tr><tr><td align=center width=166><b> <a class=link href=\"list.php\">Player List</a> </td><td align=center width=166><b> <a class=link href=brooms-Index.php>Discussion Board</a> </td><td align=center width=166><b> <a class=link href=http://xanthians.com/bo/myAccount.php>My Account</a></table></table><p>

<table width=700><tr><td>

<p>
";

?>