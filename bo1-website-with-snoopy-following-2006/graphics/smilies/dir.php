<?php 
echo "<head>
 <title>File Directory!</title>


<STYLE type=text/css>BODY {
	
</STYLE>




<style type=\"text/css\">


<!--
BODY
{
font-family:arial;
}
 .fixed {font-size:13px;font-family:arial;}

-->

body {background-color:#FFFFFF; }

a.link:link {text-decoration:none; color:#0000FF; }
a.link:visited {text-decoration:none; color:#0000FF; }
a.link:active {text-decoration:none; color:#3366FF; }
a.link:hover {text-decoration:none; color:#3366FF; }


</style> 	

</head>
<body><table><tr><td width=400>
<b>Xanthians Online Directory!</b><br>
This directory is <b>not</b> sorted!
</td><td valign=bottom> you can also visit the <a class=link href=index.php>Sorted Directory</a>
</td></tr></table><br>

<table><tr><td>

";
	$count=0;
	if ($handle = opendir('.')) { 
        while (false  !== ($file = readdir($handle))) { 
            if ($file  != "." && $file  != "..") { 
                echo "<a class=link href=".$file.">".$file."</a>";
				
				if($count<2)
				{
					$count++;	
					echo "</td><td width=400>";
				}
				else
				{
					echo "</td></tr><tr><td width=400>";
					$count=0;
				}
            } 
        } 
        closedir($handle); 
    } 

echo "</table>";

?> 
