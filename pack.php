<html>
<head>
<title>nemPack</title>
<style>
HTML
{scrollbar-face-color:#D0D7DF;
scrollbar-shadow-color:#8087A0;
scrollbar-highlight-color:#8087A0;
scrollbar-3dlight-color:#FFFFFF;
scrollbar-darkshadow-color: #FFFFFF;
scrollbar-track-color:#FFFFFF;
scrollbar-arrow-color:#191970;}

body{
color: #5C5C5C;
font-family: Verdana;
font-size:9pt;
}

td{
font-family: Verdana;
font-size:9pt;}

.xpbut{
background-color: #E3E3E3;
border: 1px solid #E3E3E3;
color: #5C5C5C;
font-family: Verdana;
font-size:9pt;
}

.input{
background-color: #FFFFFF;
border: 1px solid #FFFFFF;
color: #5C5C5C;
font-family: Verdana;
font-size:9pt;}

a{
color: #000000}

a:hover{
color: #8087A0}

.full{
background-color: #F0F0EF;
border: 2px solid #5097F0;}

.title{
background-color: #5097F0;
font-size:10px;
color: #FFFFFF;
font-weight:bold;
cursor:default}
</style>
<script language="JavaScript">
function bglow(button)
{
button.style.backgroundColor='#D0D7DF';
button.style.borderColor='#8087A0';
}

function bback(button)
{
button.style.backgroundColor='#E3E3E3';
button.style.borderColor='#E3E3E3';
}
</script>
</head>
<body>
<table width="100%" height="100%" cellspacing="0" cellpadding="0" border="0">
<tr>
<td valign="middle" align="center">
<table class="full" cellspacing="0" cellpadding="2" width="300">
<tr>
<td class="title" align="center" onselectstart="return false">nemPACK</td>
</tr>
<tr>
<td>
<?php
if(!isset($action))$action='';
if(empty($action))
{
	echo'Alle Dateien werden jetzt in die extract.dat gepackt. <br>
	<div align="center">
	<input class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);" type="button" value="OK" style="width:60px" onclick="location.href=\'pack.php?action=pack\'">
	</div>';
}
if($action=='pack')
{
	$split1='~Ô”ê';
	$split2='{ž‘º';
	$dh = opendir('.');
	$files=Array();
	while ( gettype( $datei = readdir( $dh ))!='boolean' )
	{
	if(!is_dir($datei) && $datei!='pack.php' && $datei!='unpack.php' && $datei!='extract.dat')
		{
		array_push($files,$datei);
		}
	}
	closedir( $dh );
	$savefile='';
	for($i=0; isset($files[$i]); $i++)
	{
		$filename=$files[$i];
		$fileinhalt=implode('',@file($filename));
		$savefile.=$filename.$split1.$fileinhalt.$split2;
		@unlink($filename);
	}
	
	$fp=fopen('extract.dat',"w");
	fputs($fp,$savefile);
	fclose($fp);
	echo '<div align="center"><br>Dateien erfolgreich in extract.dat gespeichert. <br><br></div>';
}
?>
</td>
</tr>
</table>
</td>
</tr>
</table>
</body>
</html>