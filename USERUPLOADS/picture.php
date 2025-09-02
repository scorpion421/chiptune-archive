<?php
//nemdet
//$xdebug=2;
$time_start=time()+microtime();
session_start();
/*******************************
*/ $v="1.26";/*
*******************************/

//main settings

$startdir			= './';			// Dir where listing starts ('./' is this dir)
$gfxdir			= '.source/';		// Folder with file-pics
$indexes			= Array(
				'index.html',
				'index.php',
				'index.htm'
				);		// included files for indexing

$allow['tooltip']		= 1; 			// show long filenames as tooltip while holding mouse over it
$dlext			= Array('*'); 		// Extension for downloadable files (fe: 'php'), '*' for all
$allow['sfv']		= 0; 			// check files with sfv or md5 checksums

//imagedisplay settings

$allow['imgresize']		= 1; 			// used for pics which are larger than $previewsize to be previewed with gdlib
$imgmaxwidth		= 400; 			// max width for $allow['imgresize']
$imgmaxheight		= 300; 			// max height for $allow['imgresize']
$previewsize		= 0; 			// max. File Size for Picture Preview in byte
$previewquality		= 40; 			// JPG Quality for gdlib output

//display settings

$allow['hiding']		= 1; 			// Hides files/dirs with a "." in front
$dontshow		= Array(
				'dontshow.fe',
				'nem.cnf',
				'*.php',
				'*.php5'
				);		// this files won't be shown in nemdir

$allow['path']		= 1; 			// shows path right of "Directory Listing"
$maxlengthdir		= 27; 			// maximal name length of folders which are completely displayed
$maxlengthfile		= 26; 			// maximal name length of files which are completely displayed
$allow['dirtree']		= 0; 			// shows directory tree on the left
$maxlengthdirtree		= 17; 			// maximal name length of folders which are displayed in the dirtree
$allow['filesize']		= 1; 			// shows filesize in kB/MB/GB, if 0 only in Bytes
$allow['diskspace']		= 1; 			// shows free and full space of hdd

//settings for guests

$allow['edit']		= 0; 			// edit files
$allow['renamefile']		= 0; 			// rename files
$allow['renamedir']		= 0; 			// rename dirs
$allow['deletefile']		= 0; 			// delete files
$allow['deletedir']		= 0; 			// delete empty directories
$allow['chmodfile']		= 0; 			// Chmod files
$allow['chmoddir']		= 0; 			// Chmod directories
$allow['createdir']		= 0; 			// create new directory
$allow['upload'] 		= 0; 			// upload new files
$allow['uploadimage']	= 1; 			// only able to upload images
$allow['fxp']		= 0; 			// copy files from other servers via ftp or http
$allow['fxpimage']		= 1; 			// only able to fxp images
$allow['fxpsend']		= 0; 			// send files to ftp or nemDir Servers
$allow['fxpreceive']		= 1; 			// nemDir is allowed to receive fxp files with adminpass
$allow['exec']		= 0; 			// allows files to be executed via nemdir

//highlight settings

$allow['highlight'] 		= 1; 			// highlight new files
$highlighttime		= 72; 			// files are highlighted newer than x hours

//admin settings

$allow['admin']		= 1; 			// password support to be a super admin
$adminpass		= 'test';			// password to override all settings
$usechmod		= 1; 			// Only need on some Unixservers for creating/editing/deleting files

//some fixes for webspace

$serverfix			= 1; 			// to get to work on some webspaces (fe: lycos)
$removead['lycos']		= 0; 			// removes lycos ads
$removead['cybton']		= 0; 			// removes cybton.com ads
$removead['cwcity']		= 1; 			// removes cwcity.de ads

//external settings support

$allow['ini']		= 1; 			// change config by cnf files
$ininame			= 'nem.cnf';		// use external configuration file

//buffering & other settings

$buffer['send']		= 180000;
$buffer['receive']		= 1024000;
$supportcoder		= 0; 			// if you want to support me set this to 

//language settings

//text messages

$msg['name']		= 'nemDir Directory Listing';
$msg['deactivated']		= 'Function deactivated';
$msg['preview']		= 'Picture Preview';
$msg['yes']		= 'OK';
$msg['no']			= 'Cancel';

//Rename function

$msg['rename']		= 'rename to';
$msg['renamefileempty']	= 'You must type in a name for the file';
$msg['renamefileexists']	= 'A file with this name already exists';
$msg['renamefileerror']	= 'File could not be renamed';
$msg['renamefilesuccess']	= 'File renamed successfully';
$msg['renamedirempty']	= 'You must type in a name for the directory';
$msg['renamedirexists']	= 'A directory with this name already exists';
$msg['renamedirerror']	= 'Directory could not be renamed';
$msg['renamedirsuccess']	= 'Directory renamed successfully';

//CHMOD function

$msg['chmod']		= 'change chmod to';
$msg['chmodsuccess']	= 'CHMOD successful';
$msg['chmoderror']		= 'CHMOD could not be changed';
$msg['emptychmod']		= 'You must type in the new CHMOD';

//Delete function

$msg['askdelete']		= 'Really delete: ';
$msg['deleteerror']		= 'File was not deleted';
$msg['deletesuccess']	= 'File deleted successfully';

//Delete function for directories

$msg['deletedirerror']	= 'Directory was not deleted';
$msg['deletedirsuccess']	= 'Directory successfully deleted';

//Upload function

$msg['uploadempty']		= 'Choose a file to upload';
$msg['uploadexists']		= 'File already exists';
$msg['uploadimage']		= 'You are only allowed to upload images';
$msg['uploadsuccsess']	= 'File uploaded successfully';
$msg['uploaderror']		= 'An error occured while uploading';

//FXP function

$msg['fxpsuccess']		= 'File transferred successfully';
$msg['fxperror']		= 'An error occured while transfering';
$msg['fxperror2']		= 'URL is no allowed protocol';
$msg['fxperror3']		= 'No file specified';
$msg['fxpresumeerror']	= 'no file to resume';
$msg['fxpexists']		= 'File already exists';
$msg['fxpempty']		= 'You must enter an url to fxp';
$msg['fxpimage']		= '<br>but was deleted because it is no image';

//FXPsend function

$msg['fxpsendsuccess']	= 'File transferred successfully';
$msg['fxpsenderror']		= 'An error occured while transfering';
$msg['fxpsenderror2']	= 'URL is no allowed protocol';
//exec function
$msg['exec_output']		= 'Program output:<br>';

//Edit function

$msg['edit_saved']		= 'File saved';

//Dir functions

$msg['emptydirname']	= 'Enter a name for the new dir';
$msg['direxists']		= 'Directory allready exists';
$msg['dirsuccess']		= 'Directory successfully created';
$msg['direrror']		= 'Directory could not be created';

//super admin function

$msg['loginsuccess']	= 'Login successful';
$msg['adminlogout']		= 'logout';
$msg['password']		= 'enter password';

//option-tooltips

$msg['s_sfv']		= 'check files';
$msg['s_win']		= 'open in new window';
$msg['s_edit']		= 'edit file';
$msg['s_renamefile']		= 'rename file';
$msg['s_renamedir']		= 'rename directory';
$msg['s_chmodfile']		= 'chmod file';
$msg['s_chmoddir']		= 'chmod directory';
$msg['s_deletefile']		= 'delete file';
$msg['s_deletedir']		= 'delete directory';

//form infos

$msg['i_uploadfile']		= 'Select a file to upload';
$msg['i_uploadnewname']	= 'target file name';

$msg['i_fxpfile']		= 'http or ftp url of the source file';
$msg['i_fxpnewname']	= 'target file name';

$msg['i_fxpsendfile']		= 'source file';
$msg['i_fxpsendurl']		= 'target server url';
$msg['i_fxpsendpass']	= 'pass for targetserver (http)';

$msg['i_execfile']		= 'command line';
$msg['i_exectype']		= 'Function used for execution';

//fuck you hacker msg ;)

$msg['denied']		='Access denied';		//if so. tries to rename/edit/delete nemDir or enters wrong pswd
$msg['hacker']		='N0T WiTH ME ;)';		//if so. tries to hack nemdir

//kicks some hackers

if($startdir[strlen($startdir)-1]!='/')$startdir.='/';
if(isset($_GET['dir']))$dir=stripslashes($_GET['dir']);
else if(isset($_POST['dir']))$dir=stripslashes($_POST['dir']);
else $dir=$startdir;
if(!is_dir($dir))$dir=$startdir;
if($dir[strlen($dir)-1]!="/")$dir.="/";
if((strlen(realpath($dir)) < strlen(realpath($startdir)) || !strstr(realpath($dir), realpath($startdir))) && $serverfix==0)$dir=$startdir;
if(isset($_GET['action']))$action=$_GET['action'];
else if(isset($_POST['action']))$action=$_POST['action'];
else $action='';
if(empty($_SERVER['PATH_TRANSLATED']))$_SERVER['PATH_TRANSLATED']=$_SERVER['ORIG_PATH_TRANSLATED'];
if(empty($_SERVER['PATH_TRANSLATED']))$_SERVER['PATH_TRANSLATED']=$_SERVER["SCRIPT_FILENAME"];
if(isset($_GET['allow']) || isset($_POST['allow']) || isset($_COOKIE['allow']))die($msg['hacker']);
$superadmin=0;

//systempart - do not change, until you realy know, what you do!

$PHP_SELF=$_SERVER['PHP_SELF'];
if($allow['ini']==1)
{
foreach(Array("upload","uploadimage","fxp","fxpsend","fxpimage","exec","sfv","edit","deletefile","deletedir","chmodfile","chmoddir","hiding","createdir") as $inicheck)
{
if(iniread($dir.$ininame, $inicheck))$allow[$inicheck]=iniread($dir.$ininame, $inicheck);
}
}
//download code
if(!empty($_GET['df']))
{
$ext=end2(explode(".",basename($_GET['df'])));
if(in_array($ext, $dlext, true) || in_array('*', $dlext, true))
{
if(strlen(realpath($_GET['df'])) < strlen(realpath($startdir)) || !strstr(realpath($_GET['df']), realpath($startdir)) || !isvalid($_GET['df']))die($msg['hacker']);
else
{
$df=$_GET['df'];
$file=basename($df);
header("HTTP/1.1 200 OK");
header("Content-type: download");
header('Content-Length: '.filesize($df));
header('Content-Disposition: attachment; filename="'.$file.'"');
readfile($df);
exit();
}
}
}
elseif(!empty($_GET['rimg']) && $allow['imgresize']==1 && isvalid($_GET['rimg']))
{
ResizeImage($_GET['rimg']);
exit();
}
elseif(!empty($_POST['fxpsend']) && $allow['fxpreceive']==1)
{
	if($_POST['action']=='check' && $_POST['sendpass']==$adminpass)echo '[nem]OK';
	if($_POST['action']=='send'  && $_POST['sendpass']==$adminpass)
	{
		$part=substr($_FILES['file']['name'],-4);
		$filename=substr($_FILES['file']['name'],0,strlen($_FILES['file']['name'])-8);
		if(is_file($filename) && $part==1)echo '[nem]FILEBAD';
		else
		{
			$fp=fopen($filename, 'ab');
			fwrite($fp, implode('', file($_FILES['file']['tmp_name'])));
			fclose($fp);
			echo '[nem]FILEOK';
		}
	}
	exit();
}
?>
<html>
<head>
<meta http-equiv="content-type" content="text/html;charset=iso-8859-1">
<title><?php
if($allow['ini']==1 && iniread($dir.$ininame, "head"))echo iniread($dir.$ininame, "head");else echo $msg['name'];if($allow['path']==1)echo ' - '.realpath($dir)?></title>
<style type="text/css">
HTML
{scrollbar-face-color:#F0F0F0;
scrollbar-shadow-color:#C1C1BB;
scrollbar-highlight-color:#C1C1BB;
scrollbar-3dlight-color:#FFFFFF;
scrollbar-darkshadow-color: #FFFFFF;
scrollbar-track-color:#FFFFFF;
scrollbar-arrow-color:#000000;}
.clDescription{left:0px;top:0px;overflow:visible;padding:0px;border:solid #5297F9 1px;background-color:#F8F8F8}
.clAlt{left:0px;top:0px;overflow:visible;padding:1px;border:solid #000000 1px;background-color:#FFFFE1;}
.clDescriptionCont{position:absolute;visibility:hidden;z-index:200;}
input{font-family:MS Sans Serif;font-size: 8pt;}
input.txt{font-size:10px;border:1px solid #AAAAAA;color:#444444;font-family:Verdana;background-color:#FFFFFF}
textarea{border: 1px solid #5297F9;font-family:FixedSys;color:#333333;background-color:#FFFFFF;overflow:auto;}
a{text-decoration:none;color:#000000;}
a:hover{color: #586079}
a.dir{text-decoration:none;font-weight:bold;color:#444444;}
a.dir:visited{color: #586079}
a.file{text-decoration:none;color:#000000}
a.file:visited{color: #586079}
a.filenew{text-decoration:none;color:#FF0000}
a.filenew:visited{color: #FF6079}
a.filenew:hover{text-decoration:none;color:#880000}
body{font-family:MS Sans Serif;font-size: 8pt;background-color:#FFFFFF;cursor:default;margin:20px;}
td{font-family:MS Sans Serif;font-size: 8pt;cursor:default;}
td.normal{border-bottom: 1px solid #EAEAEA;word-break:break-all;word-wrap:break-word}
td.errormsg{border-bottom:1px solid #DFDFE3;background-color:#F8F8F8}
.full{background-color: #FFFFFF;border: 2px solid #5297F9;}
.full2{border-left: 1px solid #7DB1FB;border-top: 1px solid #7DB1FB;border-right: 1px solid #4B8AE6;border-bottom: 1px solid #4B8AE6;}
.borderright{width:190px;border-right: 2px solid #5297F9;padding:0px;}
div.dirtree{overflow:none;padding:2px;white-space:nowrap;width:190px;}
.titletext{filter:DropShadow(color=#2C60B2, offx=1, offy=1);font-size:10px;color: #FFFFFF;font-weight:bold;width:100%}
td.title{background-color: #5297F9;cursor:default;border-bottom: 1px solid #4B8AE6;padding:1px;}
.xpbut{background-color: #EFEFF3;border: 1px solid #E3E3E3;color: #5C5C5C;}
select{font-family:MS Sans Serif;font-size: 8pt;border: 7px}
</style>
<script language="JavaScript">
function inCell(cell)
{if(!cell.contains(event.fromElement))cell.bgColor="#E0ECFC";}
function outCell(cell){
if(!cell.contains(event.toElement))cell.bgColor="#FFFFFF";}

function sysinfo(){
alrt='PHP:	<?=phpversion()?>\n';
alrt+='GDlib:	<?=gd_version()?>\n';
alrt+='Server:	<?=getenv("SERVER_SOFTWARE")?>\n';
alrt+='System:	<?=@php_uname()?>\n';
alrt+='Admin:	<?=getenv("SERVER_ADMIN")?>\n';
alrt+='Script:	<?=$v?>';
alert(alrt);}

function lib_bwcheck(){
this.ver=navigator.appVersion
this.agent=navigator.userAgent
this.dom=document.getElementById?1:0
this.opera5=this.agent.indexOf("Opera 5")>-1
this.ie5=(this.ver.indexOf("MSIE 5")>-1 && this.dom && !this.opera5)?1:0;
this.ie6=(this.ver.indexOf("MSIE 6")>-1 && this.dom && !this.opera5)?1:0;
this.ie4=(document.all && !this.dom && !this.opera5)?1:0;
this.ie=this.ie4||this.ie5||this.ie6
this.mac=this.agent.indexOf("Mac")>-1
this.ns6=(this.dom && parseInt(this.ver)>=5) ?1:0;
this.ns4=(document.layers && !this.dom)?1:0;
this.bw=(this.ie6 || this.ie5 || this.ie4 || this.ns4 || this.ns6 || this.opera5)
return this}
var bw=new lib_bwcheck()

function makeObj(obj){
this.evnt=bw.dom? document.getElementById(obj):bw.ie4?document.all[obj]:bw.ns4?document.layers[obj]:0;
if(!this.evnt) return false
this.css=bw.dom||bw.ie4?this.evnt.style:bw.ns4?this.evnt:0;
this.wref=bw.dom||bw.ie4?this.evnt:bw.ns4?this.css.document:0;
this.writeIt=b_writeIt;
return this}
var px=bw.ns4||window.opera?"":"px";
function b_writeIt(text){
if(bw.ns4){
this.wref.write(text);this.wref.close()
}
else this.wref.innerHTML=text}
var descx=0
var descy=0
function popmousemove(e){descx=bw.ns4||bw.ns6?e.pageX:event.x; descy=bw.ns4||bw.ns6?e.pageY:event.y}
var oDesc;

function info(text, load){
//Einstellungen für Vorschau
fromX=15
fromY=-95
if(load==1){
fromX=10
fromY=10}
if(document.vorschau.bildvorschau.checked==true || load==1){
if(oDesc){
if(load==0)oDesc.writeIt('<div class="clDescription" id="clDescription">'+text+'</div>')
if(load==1)oDesc.writeIt('<div class="clAlt" id="clDescription">'+text+'</div>')
if(bw.ie5||bw.ie6) descy=descy+document.body.scrollTop
oDesc.css.left=(descx+fromX)+px
oDesc.css.top=(descy+fromY)+px
oDesc.css.visibility="visible"}}}
function infoout(){
if(oDesc){
oDesc.writeIt('');
oDesc.css.visibility="hidden";
oDesc.css.top="0px";}
}
function setPopup(){
if(bw.ns4)document.captureEvents(Event.MOUSEMOVE)
document.onmousemove=popmousemove;
oDesc=new makeObj('divDescription')}

function setstatus(string){
if(string=="clearme")window.status='';
else window.status=string;}

function bglow(button){
button.style.backgroundColor='#E0ECFC';
button.style.borderColor='#A0A7C0';}

function bback(button){
button.style.backgroundColor='#EFEFF3';
button.style.borderColor='#E3E3E3';}

var timestamp=<?=time();?>;
function startCount(){
if(document.upload){
timestamp++;
document.upload.timestamp.value=timestamp;
setTimeout('startCount()',1000);
}
}

var ajaxobj= new Object;
var ajaxtext='';
var dir='<?=addslashes($dir)?>';

function renameform(obj, oldfile, action)
{
ajaxreset();
ajaxtext=obj.innerHTML;
ajaxobj=obj;
if(action==0){
nameold='olddir';
namenew='rdir';
action='renamedir';}
if(action==1){
nameold='oldfile';
namenew='file';
action='renamefile';}
renform='<form method="post" style="margin:0px" action="index.php" name="ajaxrename">';
renform+='<input type="hidden" name="step" value="2">';
renform+='<input type="hidden" name="dir" value="'+dir+'">';
renform+='<input type="hidden" name="'+nameold+'" value="'+oldfile+'">';
renform+='<input type="hidden" value="'+action+'" name="action">';
renform+='<input type="text" name="'+namenew+'" size="28" value="'+oldfile+'" id="ajaxrenfield" class="txt"></form>';
obj.innerHTML=renform;
document.getElementById('ajaxrenfield').focus();
}

function ajaxreset(){
ajaxobj.innerHTML=ajaxtext;}

function setform(name){
if(document.fxpsend)document.fxpsend.fxpsendfile.value=name;}
<?php 
if($removead['lycos']==1 || $removead['cwcity']==1){?>
if(parent.frames['LycosAdFrame'] || parent.frames['CwCityAd']){
parent.document.getElementsByTagName("frameset")[0].cols="100%,0";
if(parent.memberPage && parent.memberPage.document.title )parent.document.title=parent.memberPage.document.title;}
<?php } ?>
</script>
</head>
<body scroll="auto" onload="startCount()">
<div id="divDescription" class="clDescriptionCont"></div>
<div align="center">
<table cellspacing="0" cellpadding="0" border="0" class="full2">
<tr><td>
<table class="full" cellspacing="0" cellpadding="2">
<tr>
<td class="title" align="center" onselectstart="return false" <? if($allow['dirtree']==1)echo 'colspan="2"'; ?>><span class="titletext">
<?php if($allow['ini']==1 && iniread($dir.$ininame, "head"))echo iniread($dir.$ininame, "head"); else echo $msg['name']; if($allow['path']==1)echo ' - /'.checklength(substr($dir,strlen($startdir),-1), "dir"); ?></span></td></tr>
<?php
//logincheck
if($allow['ini']==1)
{
	$inipass=iniread($dir.$ininame, 'pass');
	if($inipass && $inipass==@$_SESSION['pass'])$iniadmin=true;
	else $iniadmin=false;
}
else $iniadmin=false;
if((@$_SESSION['pass']==md5($adminpass) || $iniadmin)&& $allow['admin']==1 && $action!='logout')
{
$superadmin=1;
$allow['sfv']=1;
$allow['edit']=1;
$allow['renamefile']=1;
$allow['renamedir']=1;
$allow['deletefile']=1;
$allow['deletedir']=1;
$allow['chmodfile']=1;
$allow['chmoddir']=1;
$allow['createdir']=1;
$allow['upload']=1;
$allow['uploadimage']=0;
$allow['fxp']=1;
$allow['fxpsend']=1;
$allow['exec']=1;
$allow['fxpimage']=0;
$allow['hiding']=0;
$allow['filesize']=1;
}
if(!empty($action))
{
if($action!='logout')
{
if($allow['dirtree']==1)$tdcolspan=' colspan="2"';
else $tdcolspan='';
echo'<tr><td'.$tdcolspan.' class="errormsg"><font color="#FF0000"><b>';
}
switch($action)
{
case 'sfv': sfvcheck($dir.$_GET['sfvfile']);break;
case 'chmod': setchmod();break;
case 'deletefile': deletefile();break;
case 'upload': doupload();break;
case 'renamefile': renamefile();break;
case 'renamedir': renamedir();break;
case 'edit': edit();break;
case 'createdir': createdir();break;
case 'deletedir': deletedir();break;
case 'fxp': fxp();break;
case 'fxpsend': file2server($_POST['fxpsendfile'], $_POST['fxpsendurl'], $_POST['fxpsendpass']);break;
case 'exec': execfile($_POST['execfile']);break;
case 'logout': session_destroy();break;
case 'login': login();break;
}
if($action!='logout')echo '</b></font></td></form></tr>';
}

?>
<tr><?php if($allow['dirtree']==1)echo '<td class="borderright" valign="top"><div class="dirtree">'.dirtree($dir).'</div></td>'; ?><td valign="top">
<?php
echo'<table border="0" cellspacing="0" cellpadding="0">';
$dh=opendir($dir);
$files=Array();
$dirs=Array();
while(@gettype($datei=readdir($dh))!='boolean')
{
if(($datei{0}!='.' || $allow['hiding']==0) && $datei!='.' && $datei!='..')
{
	if(is_dir($dir.$datei))array_push($dirs,$datei);
	elseif(dontshow(basename($datei)))array_push($files,$datei);
}
}
closedir($dh);
$dirs=sortWithUmlauts($dirs);
$files=sortWithUmlauts($files);
if(isset($_COOKIE['vorschau']) && $_COOKIE['vorschau']=="true")$checked=" checked";
else $checked='';
echo '<tr><td><table cellspacing="0" boder="0" cellpadding="0" width="100%">
<tr><form name="vorschau"><td class="normal"><input type="checkbox" name="bildvorschau" value="1" style="vertical-align:middle" onclick="document.cookie=\'vorschau=\'+vorschau.bildvorschau.checked;+\';\'"'.$checked.'> '.$msg['preview'].'</td></form>
<td class="normal" align="right">';
if($allow['diskspace']==1)echo formatfilesize(@diskfreespace(realpath($dir)),1).' of '.formatfilesize(@disk_total_space(realpath($dir)),1).' free';
echo '</td></tr></table></td></tr>
<tr><td><table cellspacing="0" cellpadding="1" border="0">
<tr>
<td class="normal" width="15">&nbsp;</a></td>
<td class="normal" align="left" width="146"><b>Name</b></td>
<td align="right" class="normal" width="70"><b>Size</b></td>
<td class="normal" align="center" width="70"><b>Date</b></td>
<td class="normal" align="center" width="50"><b>Time</b></td>
<td class="normal" align="center" width="90"><b>Options</b></td>
</tr>
</table></td></tr>';
dirup();
for($x=0;$x<count($dirs);$x++)
{
$opendir='&nbsp;';
foreach($indexes as $index)
{
if(is_file($dir.$dirs[$x].'/'.$index))$opendir='<a href="'.$dir.$dirs[$x].'" target="_blank" onmouseover="info(\''.$msg['s_win'].'\', 1);" onmouseout="infoout();"><img src="'.$gfxdir.'s_win.gif" width="15" height="15" border="0" align="absmiddle"></a> ';
}
if($allow['chmoddir']==1)$opendir.='<a href="'.$PHP_SELF.'?dir='.rawurlencode($dir).'&action=chmod&file='.rawurlencode($dirs[$x]).'" onmouseover="info(\''.$msg['s_chmoddir'].'\',1);" onmouseout="infoout();"><img src="'.$gfxdir.'s_chmod.gif" width="15" height="15" border="0" align="absmiddle"></a> ';
if($allow['renamedir']==1)
{
	$opendir.='<a href="'.$PHP_SELF.'?dir='.rawurlencode($dir).'&action=renamedir&rdir='.rawurlencode($dirs[$x]).'" onmouseover="info(\''.$msg['s_renamedir'].'\',1);" onmouseout="infoout();"><img src="'.$gfxdir.'s_rename.gif" width="15" height="15" border="0" align="absmiddle"></a> ';
	$renamejs=' ondblclick="renameform(this, \''.addslashes($dirs[$x]).'\', 0)"';
}
else $renamejs='';
if($allow['deletedir']==1)$opendir.='<a href="'.$PHP_SELF.'?dir='.rawurlencode($dir).'&action=deletedir&ddir='.rawurlencode($dirs[$x]).'" onmouseover="info(\''.$msg['s_deletedir'].'\',1);" onmouseout="infoout();"><img src="'.$gfxdir.'s_delete.gif" width="15" height="15" border="0" align="absmiddle"></a>';
if(!isset($opendir))$opendir='&nbsp;';
if(checklength($dirs[$x])!=$dirs[$x] && $allow['tooltip']==1)$infodir='onmouseover="info(\''.addslashes($dirs[$x]).'\',1);setstatus(\''.addslashes($dirs[$x]).'\');return true" onmouseout="infoout();setstatus(\'clearme\')"';
else $infodir='onmouseover="setstatus(\''.addslashes($dirs[$x]).'\');return true" onmouseout="setstatus(\'clearme\')"';
echo '<tr><td onmouseover="inCell(this);" onmouseout="outCell(this);">
<table cellspacing="0" cellpadding="1" border="0">
<tr>
<td valign="top" class="normal" width="15"><a href="'.$PHP_SELF.'?dir='.rawurlencode($dir.$dirs[$x]).'/"><img src="'.$gfxdir.'dir.gif" border="0" width="15" heigth="15"></a></td>
<td valign="top" class="normal" align="left" width="193"'.$renamejs.'><a href="'.$PHP_SELF.'?dir='.rawurlencode($dir.$dirs[$x]).'/" class="dir" '.$infodir.'>'.checklength($dirs[$x]).'</a></td>
<td valign="top" align="right" class="normal" width="28">[DIR]</td>
<td valign="top" class="normal" align="right" width="65">'.@date("d.m.Y", filectime($dir.$dirs[$x])).'</td>
<td valign="top" class="normal" align="right" width="50">'.@date("H:i:s", filectime($dir.$dirs[$x])).'</td>
<td valign="top" class="normal" align="right" width="90">'.$opendir.'</td>
</tr>
</table>
</td>
</tr>';
}
$filessize=0;
for($x=0;$x<count($files);$x++)
{
$tempsize=@filesize($dir.$files[$x]);

$filesize=formatfilesize($tempsize);
$filessize+=$tempsize;
$dllink=dllink($dir.$files[$x]);
$file2gfx=file2gfx($files[$x]);
if($file2gfx=='gfx.gif' && ($filesize<=$previewsize || $allow['imgresize']==1))
{
if(checklength($files[$x])!=$files[$x] && $allow['tooltip']==1)$showname=addslashes($files[$x]).'<br>';
else $showname='';
if($allow['imgresize']==1 && $filesize>=$previewsize)$showimg=$PHP_SELF.'?rimg='.rawurlencode($dir.$files[$x]);
else $showimg=$dllink;
$info=' onmouseover="info(\''.$showname.'<img src=\\\''.addslashes($showimg).'\\\'>\',0);setstatus(\''.addslashes($files[$x]).'\');return true" onmouseout="infoout();setstatus(\'clearme\')"';
}
elseif(checklength($files[$x])!=$files[$x] && $allow['tooltip']==1)$info= 'onmouseover="info(\''.addslashes($files[$x]).'\',1);setstatus(\''.addslashes($files[$x]).'\');return true" onmouseout="infoout();setstatus(\'clearme\')"';
else $info=' onmouseover="setstatus(\''.addslashes($files[$x]).'\');return true" onmouseout="setstatus(\'clearme\')"';
$option='';
if($allow['sfv']==1 && $file2gfx=="sfv.gif")$option.='<a href="'.$PHP_SELF.'?dir='.rawurlencode($dir).'&action=sfv&sfvfile='.rawurlencode($files[$x]).'" onmouseover="info(\''.$msg['s_sfv'].'\',1);" onmouseout="infoout();"><img src="'.$gfxdir.'s_sfv.gif" width="15" height="15" border="0" align="absmiddle"></a> ';
if($allow['edit']==1)$option.='<a href="'.$PHP_SELF.'?dir='.rawurlencode($dir).'&action=edit&file='.rawurlencode($files[$x]).'" onmouseover="info(\''.$msg['s_edit'].'\',1);" onmouseout="infoout();"><img src="'.$gfxdir.'s_edit.gif" width="15" height="15" border="0" align="absmiddle"></a> ';
if($allow['chmodfile']==1)$option.='<a href="'.$PHP_SELF.'?dir='.rawurlencode($dir).'&action=chmod&file='.rawurlencode($files[$x]).'" onmouseover="info(\''.$msg['s_chmodfile'].'\',1);" onmouseout="infoout();"><img src="'.$gfxdir.'s_chmod.gif" width="15" height="15" border="0" align="absmiddle"></a> ';
if($allow['renamefile']==1)
{
	$option.='<a href="'.$PHP_SELF.'?dir='.rawurlencode($dir).'&action=renamefile&file='.rawurlencode($files[$x]).'" onmouseover="info(\''.$msg['s_renamefile'].'\',1);" onmouseout="infoout();"><img src="'.$gfxdir.'s_rename.gif" width="15" height="15" border="0" align="absmiddle"></a> ';
	$renamejs=' ondblclick="renameform(this, \''.addslashes($files[$x]).'\', 1)"';
}
else $renamejs='';
if($allow['deletefile']==1)$option.='<a href="'.$PHP_SELF.'?dir='.rawurlencode($dir).'&action=deletefile&file='.rawurlencode($files[$x]).'" onmouseover="info(\''.$msg['s_deletefile'].'\',1);" onmouseout="infoout();"><img src="'.$gfxdir.'s_delete.gif" width="15" height="15" border="0" align="absmiddle"></a>';
if(empty($option))$option='&nbsp;';
if($allow['highlight']==1 && time()-filectime($dir.$files[$x])<=$highlighttime*3600)$class="filenew";
else $class="file";
if($allow['fxpsend']==1)$forminfo=' onclick="setform(\''.addslashes($files[$x]).'\')" onmouseover="setstatus(\'add '.addslashes($files[$x]).' to form\');return true" onmouseout="setstatus(\'clearme\')"';
else $forminfo='';
echo '<tr><td onmouseover="inCell(this);" onmouseout="outCell(this);">
<table cellspacing="0" cellpadding="1" width="100%" border="0">
<tr>
<td valign="top" class="normal" width="15"><img src="'.$gfxdir.$file2gfx.'" border="0" width="15" heigth="15" '.$forminfo.'></a></td>
<td valign="top" class="normal" align="left" width="155"'.$renamejs.'><a href="'.$dllink.'" class="'.$class.'"'.$info.'>'.checklength($files[$x]).'</a></td>
<td valign="top" align="right" class="normal" width="65">'.$filesize.'</td>
<td valign="top" class="normal" align="right" width="65">'.@date("d.m.Y", filectime($dir.$files[$x])).'</td>
<td valign="top" class="normal" align="right" width="50">'.@date("H:i:s", filectime($dir.$files[$x])).'</td>
<td valign="top" class="normal" align="right" width="90">'.$option.'</td>
</tr>
</table>
</td>
</tr>';
}
$cdirs=count($dirs);
$cfiles=count($files);
if($cfiles>0)echo'<tr><td align="right">'.formatfilesize($filessize,1).' in '.$cfiles.' files</td></tr>';
if($cdirs>0)echo'<tr><td align="right">'.$cdirs.' folders</td></tr>';
if($allow['upload']==1)echo'<tr><td align="center"><form enctype="multipart/form-data" action="'.$PHP_SELF.'" method="post" name="upload">
<input name="action" type="hidden" value="upload">
<input name="timestamp" type="hidden">
<input type="hidden" name="dir" value="'.$dir.'">
<input name="file" type="file" size="18" class="txt" onmouseover="info(\''.$msg['i_uploadfile'].'\',1);" onmouseout="infoout();">
<input name="newname" type="text" size="12" class="txt" onmouseover="info(\''.$msg['i_uploadnewname'].'\',1);" onmouseout="infoout();">
<input type="submit" value="upload" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);" style="width:50px">
</form></td></tr>';
$fxpurl='';
$fxpnewname='';
$fxpsendurl='';
$fxpsendfile='';
$fxpsendpass='';
if($action=="fxp")
{
	if(isset($_POST['url']))$fxpurl=htmlentities(stripslashes($_POST['url']));
	if(isset($_POST['newname']))$fxpnewname=htmlentities(stripslashes($_POST['newname']));
}
if($action=="fxpsend")
{
	if(isset($_POST['fxpsendurl']))$fxpsendurl=htmlentities(stripslashes($_POST['fxpsendurl']));
	if(isset($_POST['fxpsendfile']))$fxpsendfile=htmlentities(stripslashes($_POST['fxpsendfile']));
	if(isset($_POST['fxpsendpass']))$fxpsendpass=htmlentities(stripslashes($_POST['fxpsendpass']));
}
if($allow['fxp']==1)echo'<tr><td align="center"><form action="'.$PHP_SELF.'" method="post">
<input name="action" type="hidden" value="fxp" name="fxp">
<input type="hidden" name="dir" value="'.$dir.'">
<input name="url" type="text" size="29" class="txt" value="'.$fxpurl.'" onmouseover="info(\''.$msg['i_fxpfile'].'\',1);" onmouseout="infoout();">
<input type="checkbox" value="1" name="resume">resume 
<input name="newname" type="text" size="12" class="txt" value="'.$fxpnewname.'" onmouseover="info(\''.$msg['i_fxpnewname'].'\',1);" onmouseout="infoout();">
<input type="submit" value="fxp file" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);" style="width:50px">
</form></td></tr>';
if($allow['fxpsend']==1)echo'<tr><td align="center"><form action="'.$PHP_SELF.'" method="post" name="fxpsend">
<input name="action" type="hidden" value="fxpsend">
<input type="hidden" name="dir" value="'.$dir.'">
<input name="fxpsendfile" type="text" size="12" class="txt" value="'.$fxpsendfile.'" onmouseover="info(\''.$msg['i_fxpsendfile'].'\',1);" onmouseout="infoout();">
<input name="fxpsendurl" type="text" size="29" class="txt" value="'.$fxpsendurl.'" onmouseover="info(\''.$msg['i_fxpsendurl'].'\',1);" onmouseout="infoout();">
<input name="fxpsendpass" type="password" size="8" class="txt" value="'.$fxpsendpass.'" onmouseover="info(\''.$msg['i_fxpsendpass'].'\',1);" onmouseout="infoout();">
<input type="submit" value="send file" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);" style="width:50px">
</form></td></tr>';
if($allow['createdir']==1)echo'<tr><td align="center"><form action="'.$PHP_SELF.'" method="post">
<input name="action" type="hidden" value="createdir">
<input type="hidden" name="dir" value="'.$dir.'">
<input name="newdir" type="text" class="txt" size="55">
<input type="submit" value="create dir" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);" style="width:50px">
</form></td></tr>';
if($allow['exec']==1)echo'<tr><td align="center"><form action="'.$PHP_SELF.'" method="post">
<input name="action" type="hidden" value="exec">
<input type="hidden" name="dir" value="'.$dir.'">
<input name="execfile" type="text" class="txt" size="40" onmouseover="info(\''.$msg['i_execfile'].'\',1);" onmouseout="infoout();">
<select name="exectype" size="1" onmouseover="info(\''.$msg['i_exectype'].'\',1);" onmouseout="infoout();">
<option value="1">exec</option>
<option value="2">passthru</option>
<option value="3">shell_exec</option>
</select>
<input type="submit" value="execute" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);" style="width:50px">
</form></td></tr>';
if($allow['admin']==1)echo '<tr><td align="center">'.logintext().'</td></tr>';

?>
<tr><td align="center"><a href="javascript:sysinfo();">SystemInfo</a></td></tr>
</table></td></tr></table></td></tr></table>
<?php
if($allow['ini']==1)echo iniread($dir.$ininame,"foot");
?>
</div><script language="JavaScript">setPopup();</script>
</body>
</html>

<?php
//---FUNKTIONEN
function dirup()
{
global $dir, $startdir, $gfxdir, $PHP_SELF;
$explodedir=explode("/", $dir);
$newdir='';
for($i=0; $i<count($explodedir)-2; $i++)$newdir.=$explodedir[$i].'/';
$newdir=rawurlencode($newdir);
if($startdir!=$dir)echo'<tr><td onmouseover="inCell(this);" onmouseout="outCell(this);">
<table cellspacing="0" cellpadding="1" width="100%">
<tr>
<td class="normal" width="15"><a href="'.$PHP_SELF.'?dir='.$newdir.'"><img src="'.$gfxdir.'dirup.gif" border="0" width="15" heigth="15"></a></td>
<td class="normal" align="left"><a href="'.$PHP_SELF.'?dir='.$newdir.'" class="dir" onmouseover="setstatus(\'Dir up\');return true" onmouseout="setstatus(\'clearme\')">Parent Directory</a></td>
</tr>
</table>
</td>
</tr>';
}

function fxp()
{
	global $msg, $allow, $dir, $buffer;
	if($allow['fxp']==1){
	if(isset($_POST['resume']))$resume=$_POST['resume'];
	else $resume=0;
	if(empty($_POST['url']))$mode="empty";
	elseif(preg_match("/^((ftp):\/\/)([^ \r\n\(\)\*\^\$!`\"'\|\[\]\{\};<>]*)/si",$_POST['url']))
	{
		$mode='ftp';
		$ftp=datafromftp(stripslashes($_POST['url']));
		if(!empty($_POST['newname']))$file=name_convert($_POST['newname']);
		else $file=trim($ftp['file']);
	}
	elseif(preg_match("/^((https?):\/\/)([^ \r\n\(\)\*\^\$!`\"'\|\[\]\{\};<>]*)/si",$_POST['url']))
	{
		$mode='http';
		if(!empty($_POST['newname']))$file=name_convert($_POST['newname']);
		else $file=name_convert(rawurldecode(end2(explode('/', stripslashes($_POST['url'])))));
	}
	else $mode="unknown";
	if($mode=='empty')echo $msg['fxpempty'];
	elseif($mode=="unknown")echo $msg['fxperror2'];
	elseif(!isvalid($dir.$file))echo $msg['denied'];
	elseif(is_file($dir.$file) && $resume!=1)echo $msg['fxpexists'];
	elseif(!is_file($dir.$file) && $resume==1)echo $msg['fxpresumeerror'];
	elseif($mode=="ftp")
	{
		$conn_id=ftp_connect($ftp['address'], $ftp['port']);
		$login_result=ftp_login($conn_id, $ftp['user'], $ftp['pass']);
		if(!$conn_id || !$login_result)echo $msg['fxperror'];
		else
		{
			$start=time()+microtime();
			if($_POST['url']{strlen($_POST['url'])-1}=='/')
			{
				ftp_pasv($conn_id, true);
				// change to source dir
				if(empty($ftp['path']))$ftp['path']='.';
				if(!@ftp_chdir($conn_id, $ftp['path']))echo 'Path not found!';
				else
				{
					$list=ftp_nlist($conn_id, '.');
					echo '<b>Status:</b><br>';
					foreach($list as $isfile)
					{
						$size=ftp_size($conn_id, $isfile);
						if($size>0)
						{
							if(is_file($dir.$isfile) && $resume==1)
							{
								$filesize=filesize($dir.$isfile);
								if($filesize<$size && isvalid($dir.$isfile))
								{
									$start=time()+microtime();
									ftp_get($conn_id, $dir.$isfile, $isfile, FTP_BINARY, $filesize);
									$time=time()+microtime()-$start;
									echo 'transferred '.$isfile.' ('.speed($size-$filesize,$time).')<br>';
								}
								else echo 'skipped file '.$isfile.' (file complete)<br>';
							}
							elseif(is_file($dir.$isfile) && $resume!=1)echo 'skipped file '.$isfile.' (already exists)<br>';
							elseif(!is_file($dir.$isfile) && isvalid($dir.$isfile))
							{
								$start=time()+microtime();
								ftp_get($conn_id, $dir.$isfile, $isfile, FTP_BINARY);
								$time=time()+microtime()-$start;
								echo 'transferred '.$isfile.' ('.speed($size,$time).')<br>';
								
							}
							else echo 'skipped file '.$isfile.' (unknown)<br>';
						}
						else echo 'skipped file '.$isfile.' (0-byte file or folder)<br>';
					}
					if(empty($list[0]))echo 'No files found!';
				}
			}
			else
			{
				if(empty($ftp['file']))echo $msg['fxperror3'];
				else
				{
					if($resume==1)
					{
						$startsize=filesize($dir.$file);
						$fp=fopen($dir.$file, 'ab');
						if(ftp_fget($conn_id, $fp, $ftp['path'].$ftp['file'], FTP_BINARY, $startsize))
						{
							$time=time()+microtime()-$start;
							fclose($fp);
							clearstatcache();
							$size=filesize($dir.$file)-$startsize;
							echo $msg['fxpsuccess']." (".speed($size, $time).")";
						}
						else echo $msg['fxperror'];
					}
					elseif(ftp_get($conn_id, $dir.$file, $ftp['path'].$ftp['file'], FTP_BINARY))
					{
						$time=time()+microtime()-$start;
						$size=filesize($dir.$file);
						echo $msg['fxpsuccess']." (".speed($size, $time).")";
						if(!isimage($dir.$file) && $allow['fxpimage']==1)
						{
							@unlink($dir.$file);
							echo " ".$msg['fxpimage'];
						}
					}
					else
					{
						@unlink($dir.$file);
						echo $msg['fxperror'];
					}
				}
			}
		}
		if($conn_id)ftp_close($conn_id);
	}
	elseif($mode=="http")
	{
		$download=@fopen(stripslashes($_POST['url']), "r");
		if($download)
		{
			$fp=fopen($dir.$file,"ab");
			$seek=true;
			if($resume==1)
			{
				$startsize=filesize($dir.$file);
				if(@fseek($download,$startsize)<0)$seek=false;
			}
			$start=time()+microtime();
			while(!feof($download) && $seek)fwrite($fp,fread($download, $buffer['receive']));
			$time=time()+microtime()-$start;
			fclose($download);
			fclose($fp);
			clearstatcache();
			if($resume==1)$size=filesize($dir.$file)-$startsize;
			else $size=filesize($dir.$file);
			echo $msg['fxpsuccess']." (".speed($size, $time).")";
			if(!isimage($dir.$file) && $allow['fxpimage']==1)
			{
				@unlink($dir.$file);
				echo " ".$msg['fxpimage'];
			}
		}
		else echo $msg['fxperror'];
	}
	}
	else echo $msg['deactivated'];
}
function speed($bytes, $time)
{
	return formatfilesize($bytes).', '.round(($bytes/$time)/1024,2).'kB/s, '.round($time,2).'s';
}

function datafromftp($url)
{
	$server=Array();
	$expurl=explode('/', $url);
	$temp['upserv']=$expurl[2];
	$server['path']='';
	for($i=3; isset($expurl[$i+1]); $i++)$server['path'].="/".$expurl[$i];
	$server['path'].='/';
	$server['path']=rawurldecode($server['path']);
	if(count($expurl)>3)$server['file']=rawurldecode(end2($expurl));
	else $server['file']='';
	$temp['expupserv']=explode("@",$temp['upserv']);
	$newstring='';
	for($i=0;isset($temp['expupserv'][$i]); $i++)
	{
	$newstring.=$temp['expupserv'][$i];
	if(isset($temp['expupserv'][$i+2]))$newstring.='[at]';
	elseif(isset($temp['expupserv'][$i+1]))$newstring.='@';
	}
	$temp['data']=explode('@',$newstring);
	if(!isset($temp['data'][1]))
	{
		$server['user']='anonymous';
		$server['pass']='ano@nym.de';
		$temp['address']=$temp['data'][0];
	}
	else
	{
		$temp['userpass']=explode(':',$temp['data'][0]);
		$server['user']=str_replace('[at]','@',$temp['userpass'][0]);
		$server['pass']=str_replace('[at]','@',$temp['userpass'][1]);
		$temp['address']=$temp['data'][1];
	}
	$temp['expadr']=explode(':',$temp['address']);
	$server['address']=$temp['expadr'][0];
	if(!isset($temp['expadr'][1]))$server['port']=21;
	else $server['port']=$temp['expadr'][1];
	return $server;
}

function renamedir()
{
	global $allow, $msg, $dir, $PHP_SELF, $usechmod;
	if(!empty($_POST['step']))$step=2;
	else $step=1;
	if($allow['renamedir']==1)
	{
		if($step==1 && is_dir($dir.$_GET['rdir']))
		{
			echo'<form action="'.$PHP_SELF.'" method="post" name="rename">
<input name="action" type="hidden" value="renamedir">
<input type="hidden" name="dir" value="'.$dir.'"><input type="hidden" name="step" value="2">
<input type="hidden" name="olddir" value="'.$_GET['rdir'].'">
'.$_GET['rdir'].' '.$msg['rename'].' <input name="rdir" type="text" size="25" value="'.$_GET['rdir'].'" class="txt"> <input type="submit" value="OK" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);">';
		}
		if($step==2)
		{
			if(empty($_POST['rdir']))echo $msg['renamedirempty'];
			elseif(is_dir($dir.$_POST['rdir']))echo $msg['renamedirexists'];
			elseif(isvalid($dir.$_POST['rdir']) && isvalid($dir.$_POST['olddir']))
			{
				if($usechmod==1)@chmod($dir.$_POST['olddir'], 0777);
				if(@rename($dir.$_POST['olddir'],$dir.$_POST['rdir']))echo $msg['renamedirsuccess'];
				else $msg['renamedirerror'];
			}
			else echo $msg['denied'];
		}
	}
	else echo $msg['deactivated'];
}

function renamefile()
{
	global $allow, $msg, $dir, $PHP_SELF, $usechmod;
	if(!empty($_POST['step']))$step=2;
	else $step=1;
	if($allow['renamefile']==1)
	{
		if($step==1 && is_file($dir.$_GET['file']))
		{
			echo'<form action="'.$PHP_SELF.'" method="post" name="rename">
<input name="action" type="hidden" value="renamefile">
<input type="hidden" name="dir" value="'.$dir.'"><input type="hidden" name="step" value="2">
<input type="hidden" name="oldfile" value="'.$_GET['file'].'">
'.$_GET['file'].' '.$msg['rename'].' <input name="file" type="text" size="25" value="'.$_GET['file'].'" class="txt"> <input type="submit" value="OK" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);">';
		}
		if($step==2)
		{
			if(empty($_POST['file']))echo $msg['renamefileempty'];
			elseif(is_file($dir.$_POST['file']))echo $msg['renamefileexists'];
			elseif(isvalid($dir.$_POST['file']) && isvalid($dir.$_POST['oldfile']))
			{
				if($usechmod==1)@chmod($dir.$_POST['oldfile'], 0777);
				if(@rename($dir.$_POST['oldfile'],$dir.$_POST['file']))echo $msg['renamefilesuccess'];
				else $msg['renamefileerror'];
			}
			else echo $msg['denied'];
		}
	}
	else echo $msg['deactivated'];
}

function setchmod()
{
	global $dir, $PHP_SELF, $allow, $msg, $usechmod;
	if(!isset($_GET['file']))$_GET['file']='';
	if(($allow['chmodfile']==1 && is_file($dir.$_GET['file'])) xor ($allow['chmoddir']==1 && is_dir($dir.$_GET['file'])))
	{
	if(!isvalid($dir.$_GET['file']))echo $msg['denied'];
	elseif(!empty($_GET['file']))echo'<form action="'.$PHP_SELF.'" method="post" name="rename">
<input name="action" type="hidden" value="chmod">
<input type="hidden" name="dir" value="'.$dir.'">
<input type="hidden" name="file" value="'.$_GET['file'].'">
'.$_GET['file'].' '.$msg['chmod'].' <input name="chmod" type="text" size="4" value="'.substr(decoct(fileperms($dir.$_GET['file'])),2).'" class="txt"> <input type="submit" value="OK" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);">';
	else if(!empty($_POST['chmod']))
	{
		if(chmod($dir.$_POST['file'], $_POST['chmod']))echo $msg['chmodsuccess'];
		else echo $msg['chmoderror'];
	}
	else echo $msg['emptychmod'];
	}
	else echo $msg['deactivated'];
}

function file2gfx($datei)
{
$datei=basename($datei);
$endung=strtolower(end2(explode(".",$datei)));
$filetypes=Array(
"exe"=>"exe",
"bat"=>"exe",
"msi"=>"exe",
"png"=>"gfx",
"bmp"=>"gfx",
"gif"=>"gfx",
"jpg"=>"gfx",
"jpeg"=>"gfx",
"swf"=>"flash",
"php"=>"php",
"php3"=>"php",
"php4"=>"php",
"php5"=>"php",
"phtml"=>"php",
"html"=>"web",
"shtml"=>"web",
"htm"=>"web",
"txt"=>"text",
"js"=>"text",
"css"=>"text",
"nfo"=>"text",
"cnf"=>"text",
"ini"=>"text",
"doc"=>"text",
"zip"=>"compressed",
"uha"=>"compressed",
"rar"=>"compressed",
"ace"=>"compressed",
"gz"=>"compressed",
"mp3"=>"music",
"mp4"=>"music",
"wma"=>"music",
"wav"=>"music",
"wma"=>"music",
"ogg"=>"music",
"sfv"=>"sfv",
"md5"=>"sfv",
"mov"=>"video",
"mpg"=>"video",
"mpeg"=>"video",
"avi"=>"video",
"wmv"=>"video",
"rm"=>"video");
if(isset($filetypes[$endung]))return $filetypes[$endung].'.gif';
else return "file.gif";
}

function deletefile()
{
	global $dir, $allow, $msg, $usechmod, $PHP_SELF, $ininame;
	if($allow['deletefile']==1)
	{
		if(!isvalid($dir.$_GET['file']))echo $msg['denied'];
		elseif(empty($_GET['del']))
		{
			echo $msg['askdelete'].'"'.checklength($_GET['file']).'" &nbsp;&nbsp;<a href="'.$PHP_SELF.'?action=deletefile&dir='.rawurlencode($dir).'&file='.rawurlencode($_GET['file']).'&del=1">'.$msg['yes'].'</a> <a href="javascript:history.back();">'.$msg['no'].'</a>';
		}
		elseif($_GET['del']==1)
		{
			$file=stripslashes($dir.$_GET['file']);
			if($usechmod==1)@chmod($file, 0777);
			if(@unlink($file))echo $msg['deletesuccess'];
			else echo $msg['deleteerror'];
		}
	}
	else echo $msg['deactivated'];
}

function delDirRecursive($file)
{
	global $usechmod, $allow, $deldirinfo;
	if($usechmod==1)@chmod($file,0777);
	if(is_dir($file))
	{
		$handle = opendir($file);
		while(false !== ($filename = readdir($handle)))
		{
			if($filename!="." && $filename!="..")
			{
				delDirRecursive($file."/".$filename);
			}
		}
		closedir($handle);
		if(@rmdir($file))$deldirinfo['folders']++;
	}
	elseif(isvalid($file))
	{
	$size=filesize($file);
		if(@unlink($file))
		{
			$deldirinfo['files']++;
			$deldirinfo['size']+=$size;
		}
	}
	return true;
}

function deletedir()
{
	global $dir, $allow, $msg, $usechmod, $PHP_SELF, $deldirinfo;
	if($allow['deletedir']==1 && empty($_GET['del']))echo $msg['askdelete'].'"'.checklength(stripslashes($_GET['ddir'])).'" &nbsp;&nbsp;<a href="'.$PHP_SELF.'?action=deletedir&dir='.rawurlencode($dir).'&ddir='.rawurlencode(stripslashes($_GET['ddir'])).'&del=1">'.$msg['yes'].'</a> <a href="javascript:history.back();">'.$msg['no'].'</a>';
	elseif($allow['deletedir']==1 && $_GET['del']==1)
	{
		$deldir=$dir.stripslashes($_GET['ddir']);
		if($usechmod==1)@chmod($deldir, 0777);
		$deldirinfo['files']=0;
		$deldirinfo['folders']=0;
		$deldirinfo['size']=0;
		if(delDirRecursive($deldir))
		{
			clearstatcache();
			$info=' (deleted: '.$deldirinfo['files'].' files and '.$deldirinfo['folders'].' folders - '.formatfilesize($deldirinfo['size']).')';
			if(!is_dir($deldir))echo $msg['deletedirsuccess'].$info;
			else echo $msg['deletedirerror'].$info;
			unset($deldirinfo);
		}
		else echo $msg['deletedirerror'];
	}
	else echo $msg['deactivated'];
}

function createdir()
{
	global $dir, $allow, $msg, $usechmod;
	if($allow['createdir']==1)
	{
		if($usechmod==1)@chmod($dir, 0777);
		if(empty($_POST['newdir']))echo $msg['emptydirname'];
		elseif(is_dir($dir.$_POST['newdir']))echo $msg['direxists'];
		else{
			if(@mkdir($dir.$_POST['newdir'], 01777))
			{
				@chmod($dir.$_POST['newdir'], 0777);
			 	echo $msg['dirsuccess'];
			}
			else echo $msg['direrror'];
		}
	}
	else echo $msg['deactivated'];
}
function doupload()
{
	global $dir, $allow, $msg, $usechmod, $ininame;
	if($allow['upload']==1)
	{
		if($usechmod==1)@chmod($dir, 0777);
		$time=time()-$_POST['timestamp'];
		$tempname=$_FILES['file']['tmp_name'];
		$size=$_FILES['file']['size'];
		if(!empty($_POST['newname']))$name=name_convert($_POST['newname']);
		else $name=$_FILES['file']['name'];
		if(empty($_FILES['file']['name']))echo $msg['uploadempty'];
		elseif(!isvalid($dir.$name))echo $msg['denied'];
		elseif(file_exists($dir.$name))echo $msg['uploadexists'];
		elseif(!isimage($tempname) && $allow['uploadimage']==1)echo $msg['uploadimage'];
		elseif(copy($tempname, $dir.$name))
		{
			if($time==0)$time=0.1;
			$speed=round(($size/$time)/1024,2);
			echo $msg['uploadsuccsess']." (".formatfilesize($size).", ".$speed."kb/s, ".$time."sec)";
		}
		else echo $msg['uploaderror'];
	}
	else echo $msg['deactivated'];
}

function edit()
{
	global $dir, $allow, $msg, $PHP_SELF, $usechmod, $ininame;
	if($allow['edit']==1)
	{
		if(!isvalid($dir.$_GET['file']))echo $msg['denied'];
		elseif(!isset($_POST['source']))
		{
			$file=$_GET['file'];
			if($allow['dirtree']==1)$cols=78;
			else $cols=54;
			if(file_exists($dir.$file))echo '<form method="post" action="'.$PHP_SELF.'">
			<input type="hidden" name="sfile" value="'.$dir.$file.'">
			<input type="hidden" name="dir" value="'.$dir.'">
			<input type="hidden" name="action" value="edit">
			<center><textarea name="source" rows="10" cols="'.$cols.'" wrap="off">'.htmlentities(implode("", file($dir.$file))).'</textarea></center>
			<div align="right"><input type="submit" value="save" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);" style="width:50px"><input type="reset" value="reset" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);" style="width:50px"></div>';
		}
		else
		{
			if($usechmod==1)@chmod($_POST['sfile'], 0777);
			$fp=fopen($_POST['sfile'],"w+");
			fwrite($fp,stripslashes($_POST['source']));
			fclose($fp);
			echo $msg['edit_saved'];
		}
	}
	else echo $msg['deactivated'];
}

function whitereplace($string)
{
	return str_replace('  ', '&nbsp;&nbsp;', $string);
}
function checklength($name, $use="")
{
	global $maxlengthfile,$maxlengthdir, $dir, $maxlengthdirtree;

	if((@is_dir($dir.$name) && strlen($name)>$maxlengthdir) || ($use=="dt" && strlen($name)>$maxlengthdirtree) || (@is_file($dir.$name) && strlen($name)>$maxlengthfile))
	{
		if(is_dir($dir.$name) && $use!='dt')$newname=substr($name, 0, $maxlengthdir).'..';
		elseif($use=="dt")$newname=substr($name, 0, $maxlengthdirtree).'..';
		else
		{
			$end=end2(explode(".", $name));
			$endl=strlen($end);
			$newname=substr($name, 0, $maxlengthfile-$endl).'..'.$end;
		}
		return whitereplace($newname);
	}
	else if($use=="dir" && strlen($name)>30)
	{
		$newname=substr($name,0,15)."..".substr($name,-15);
		return whitereplace($newname);
	}
	else return whitereplace($name);

}

function dontshow($file)
{
	global $dontshow, $superadmin;
	if((in_array($file, $dontshow, true) || in_array('*.'.end2(explode(".", $file)), $dontshow, true)) && $superadmin==0)return false;
	else return true;
}

//DIRtree by Renatus
function dirtree($dir)
{
	global $gfxdir, $startdir, $allow, $PHP_SELF;
	$dis=explode('/',$dir);
	$dirs=Array();
	$z=0;
	$iplusplus=0;
	for($i=0;$i<count($dis);$i++)
	{
		$j=0;
		$d='';
		while($j<=$i)
		{
			$d.=$dis[$j].'/';
			$j++;
		}
		if($d==$startdir || $z==1)
		{
			$z=1;
			$dirs[]=$d;
		}
		else $iplusplus++;
	}
	array_pop($dirs);
	$end='<table width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td><a href="'.$PHP_SELF.'" class="dir" onmouseover="setstatus(\'root\');return true" onmouseout="setstatus(\'clearme\')"><img src="'.$gfxdir.'diropen.gif" border="0"> root</a><td></tr>%%platz%%</table>';
	$i=0;
	while(stristr($end,'%%platz%%')){
		$d=readdirs($dirs[$i]);
		$tmp='';
		foreach($d as $di){
			$platz='';
			$x=0;
			while($x<=$i){
				$platz.='&nbsp;&nbsp;';
				$x++;
			}
			$iplus=$i + 1 + $iplusplus;
			$cont=$di;
			if(checklength($di)!=$di && $allow['tooltip']==1)$infodir='onmouseover="info(\''.addslashes($di).'\',1);setstatus(\''.addslashes($di).'\');return true" onmouseout="infoout();setstatus(\'clearme\')"';
			else $infodir='onmouseover="setstatus(\''.addslashes($di).'\');return true" onmouseout="setstatus(\'clearme\')"';
			$temp1='<tr><td><nobr>'.$platz.'<a href="'.$PHP_SELF.'?dir='.rawurlencode($dirs[$i].$di).'/" class="dir" '.$infodir.'><img src="'.$gfxdir;
			$temp2=' border="0">&nbsp;'.checklength($cont, "dt").'</nobr></td></tr>';
			if(count($dirs)>1 && $di==$dis[$iplus])$tmp.=$temp1.'diropen.gif"'.$temp2.'%%platz%%';
			else $tmp.=$temp1.'dir.gif"'.$temp2;
		}
		$end=str_replace('%%platz%%',$tmp,$end);
		$i++;
	}
	return $end;
}
function readdirs($dir){
	global $allow;
	$dh=opendir($dir);
	$dirs=Array();
	while(gettype($datei=@readdir($dh))!='boolean')
	{
		if($datei!='.' && $datei!='..' && @is_dir($dir.$datei))
		{
			if($datei[0]!='.' || $allow['hiding']==0)$dirs[]=$datei;
		}
	}
	closedir($dh);
	$dirs=sortWithUmlauts($dirs);
	return $dirs;
}

function formatfilesize($size, $end=0)
{
	global $allow;
	if($allow['filesize']==1)$ext="B";else $ext='';
	$ex=Array("kB","MB","GB");
	for($i=0;$allow['filesize']==1 && $size>1024 && isset($ex[$i]); $i++)
	{
		$ext=$ex[$i];
		$size/=1024;
	}
	if(empty($ext) && $end==1)$ext=" Bytes";
	elseif(!empty($ext))$ext=' '.$ext;
	$size=round($size, 2);
	return str_replace(",00","",number_format($size,2,',', '.').$ext);
}

function sortWithUmlauts($array)
{
	$dblValues=array();
	$sortedArray=array();
	foreach($array as $str)
	{
		$orig=$str;
		$str=strtolower($str);
		$str=str_replace(Array('_','ä','ö','ü','ß'), Array(' ', 'ae', 'oe', 'ue', 'ss'), $str);
		$in=array($str, $orig);
		array_push($dblValues, $in);
	}
	sort($dblValues);
	foreach($dblValues as $a)array_push($sortedArray,$a[1]);
	return $sortedArray;
}
function logintext()
{
	global $adminpass, $allow, $msg, $PHP_SELF, $dir, $action, $ininame;
	if($allow['ini']==1)
	{
		$inipass=iniread($dir.$ininame, 'pass');
		if($inipass && $inipass==@$_SESSION['pass'])$iniadmin=true;
		else $iniadmin=false;
	}
	else $iniadmin=false;
	if((@$_SESSION['pass']==md5($adminpass) || $iniadmin)&& $allow['admin']==1 && $action!='logout')return '<a href="'.$PHP_SELF.'?action=logout&dir='.rawurlencode($dir).'">'.$msg['adminlogout'].'</a>';
	elseif($allow['admin']==1)return '<form method="post" action="'.$PHP_SELF.'">
	<input type="hidden" name="dir" value="'.$dir.'">
	<input type="hidden" name="action" value="login">
	'.$msg['password'].': <input type="password" size="29" name="pass" class="txt"> <input type="submit" value="login" class="xpbut" onmouseover="bglow(this);" onmouseout="bback(this);" onblur="bback(this);" onfocus="bglow(this);" style="width:50px">
	</form>';
}

function login()
{
	global $allow, $msg, $adminpass, $PHP_SELF, $dir, $ininame;
	if(($adminpass==$_POST['pass'] || (md5($_POST['pass'])==iniread($dir.$ininame, "pass")) && $allow['ini']==1) && $allow['admin']==1)
	{
		$_SESSION['pass']=md5($_POST['pass']);
		echo '<meta http-equiv="refresh" content="0; URL='.$PHP_SELF.'?dir='.rawurlencode($dir).'">';
	}
	else echo $msg['denied'];
}
function dllink($path)
{
	global $dlext, $PHP_SELF;
	$ext=end2(explode('.',$path));
	if(in_array($ext, $dlext, true) || in_array('*', $dlext, true))
	return $PHP_SELF.'?df='.rawurlencode($path);
	else return $path;
}

function iniread($ini,$search)
{
	global $allow;
	if($allow['ini']==1)
	{
	$conf=@file($ini);
	if($conf)
	{
		$he=0;
		for($i=0; isset($conf[$i]) && $he!=1; $i++)
		{
			$length=strlen($search)+1;
			$opt=substr($conf[$i],0,$length);
			if($opt==$search.'=')
			{
				$value=substr($conf[$i],$length);
				$he=1;
			}
		}
		if(isset($value))
		{
			$value=trim(str_replace("\\n", "\n", $value));
			if($value=='0')$value='null';
			return $value;
		}
		else return false;
	}
	else return false;
	}
	else return false;
}

function isvalid($file)
{
	global $allow, $ininame, $startdir, $serverfix, $PHP_SELF;
	$file=stripslashes($file);
	$filename=end2(explode('/', $file));
	//check for dontshow
	if(!dontshow($filename))return false;
	//check if nemdir
	if(strtolower($_SERVER['PATH_TRANSLATED'])==strtolower(realpath($file)) && $serverfix!=1)return false;
	//check for hiding
	if($allow['hiding']==1 && $filename[0]=='.')return false;
	//check if ini
	if(strtolower($filename)==strtolower($ininame))return false;
	//check if file in startdir
	if((strlen(realpath($file)) < strlen(realpath($startdir)) || !strstr(realpath($file), realpath($startdir))) && $serverfix!=1 && file_exists($file))return false;
	return true;
}

function execfile($file)
{
	global $allow, $dir, $msg;
	if($allow['exec']==1)
	{
		if(!empty($file))
		switch($_POST['exectype'])
		{
			case '1': $output=exec($file);
			break;
			case '2': $output=passthru($file);
			break;
			case '3': $output=shell_exec($file);
			break;
		}
		else $output='no command input';
		echo $msg['exec_output'].nl2br(htmlentities($output));
	}
	else echo $msg['deactivated'];
	
}
function gd_version()
{
static $gdversion=null;
if($gdversion===null)
{
ob_start();
phpinfo(8);
$module_info=ob_get_contents();
ob_end_clean();
if(preg_match("/\bgd\s+version\b[^\d\n\r]+?([\d\.]+)/i", $module_info,$matches))$gdversion=$matches[1];
else $gdversion=0;
}
return $gdversion;
}

function ResizeImage($file)
{
	global $imgmaxwidth, $imgmaxheight, $previewquality;
$size = getimagesize($file);
if($size[2]==1)$create=imagecreatefromgif($file);
if($size[2]==2)$create=imagecreatefromjpeg($file);
if($size[2]==3)$create=imagecreatefrompng($file);
if($size[2]==4)$create=imagecreatefromwbmp($file);
if($size[1]/$imgmaxheight>1 || $size[0]/$imgmaxwidth>1)
{
if($size[0]/$imgmaxwidth>$size[1]/$imgmaxheight){
$breite=$imgmaxwidth;
$hoehe=$imgmaxwidth/$size[0]*$size[1];}
else{
$hoehe=$imgmaxheight;
$breite=$imgmaxheight/$size[1]*$size[0];}
}
else
{
$breite=$size[0];
$hoehe=$size[1];
}

if(gd_version()>=2)
{
$bild=imagecreatetruecolor($breite,$hoehe);
imagefill($bild,0,0,imagecolorallocate($bild,255,255,255));
imagecopyresampled($bild,$create,0,0,0,0,$breite,$hoehe,$size[0],$size[1]);
}
else
{
$bild=imagecreate($breite,$hoehe);
imagecolorallocate($bild,255,255,255);
imagecopyresized($bild,$create,0,0,0,0,$breite,$hoehe,$size[0],$size[1]);
}
imagejpeg($bild,'',$previewquality);
}

function name_convert($string)
{
return trim(str_replace(Array('?','"','/','\\','|','*'), '_', $string));
}

function isimage($file)
{
$data=@getimagesize($file);
if(isset($data[1]))return true;
else return false;
}

function file2server($localfile,$url,$httpremotepass)
{
	global $dir, $msg, $buffer, $allow;
	if($allow['fxpsend']==1)
	{
		$localfile=stripslashes($localfile);
		$url=stripslashes($url);
		$httpremotepass=stripslashes($httpremotepass);
		if(empty($url))$mode="empty";
		elseif(preg_match("/^((ftp):\/\/)([^ \r\n\(\)\*\^\$!`\"'\|\[\]\{\};<>]*)/si",$url))
		{
			$mode='ftp';
			if($url{strlen($url)-1}!='/')$url.='/';
			$ftp=datafromftp($url);
		}
		elseif(preg_match("/^((https?):\/\/)([^ \r\n\(\)\*\^\$!`\"'\|\[\]\{\};<>]*)/si",$url))
		{
			$mode='http';
		}
		else $mode='wrongprot';
		if($mode=="ftp")
		{
			$conn_id=ftp_connect($ftp['address'], $ftp['port']);
			$login_result=ftp_login($conn_id, $ftp['user'], $ftp['pass']);
			if(!$conn_id || !$login_result)echo $msg['fxpsenderror'];
			else
			{
				$start=time()+microtime();
				if(ftp_put($conn_id, $ftp['path'].$localfile, $dir.$localfile, FTP_BINARY))
				{
					$time=time()+microtime()-$start;
					$size=filesize($dir.$localfile);
					echo $msg['fxpsendsuccess']." (".speed($size, $time).")";
				}
				else echo $msg['fxpsenderror'];
			}
			if($conn_id)ftp_close($conn_id);
		}
		elseif($mode=='http')
		{
			$src=$dir.$_POST['fxpsendfile'];
			if(isvalid($src) && !empty($_POST['fxpsendfile']))
			{
				$target=parse_url($url);
				$filename=end2(explode('/', $src));
				if(!isset($target['port']))$target['port']=80;
				$fp=fopen($src, 'rb');
				if(http_parse(PostToHost($target['host'], $target['port'], $target['path'], $url, Array('action'=>'check', 'fxpsend'=>"1", 'sendpass'=>$_POST['fxpsendpass'])))=='OK')
				{
					$i=1;
					$error=0;
					$start=time()+microtime();
					while(!feof($fp))
					{
						$data["file\"; filename=\"".$filename.".nem".str_pad($i, 4, "0", STR_PAD_LEFT)]=fread($fp, $buffer['send']);//512000
						$data['action']='send';
						$data['fxpsend']='1';
						$data['sendpass']=$_POST['fxpsendpass'];
						if(http_parse(PostToHost($target['host'], $target['port'], $target['path'], $url, $data))!='FILEOK')
						{
							echo 'Error while transferring';
							$error=1;
							break;
						}
						$data=Array();
						$i++;
					}
					if($error==0)
					{
						$time=time()+microtime()-$start;
						$size=filesize($src);
						echo $msg['fxpsendsuccess']." (".speed($size, $time).")";
					}
				}
				else echo 'Error while connecting';
				fclose($fp);
			}
			else echo 'not valid send file';
		}
		else echo $msg['fxpsenderror2'];
	}
	else echo $msg['denied'];
}

function sfvcheck($sfvfile)
{
global $allow;
if($allow['sfv']==1)
{
if(is_file($sfvfile))
{
if(strtolower(end2(explode(".", $sfvfile)))=='sfv')$type="sfv";
else $type="md5";
$data=file($sfvfile);
$checkdir=dirname($sfvfile);
foreach($data as $check)
{
	$check=trim($check);
	if($type=="sfv" && !empty($check) && $check{0}!=";")
	{
		$filename=substr($check,0,-9);
		$crc=substr($check,-8,8);
		if(is_file($checkdir."/".$filename))
		{
			$filecrc=DecHex(crc32(implode('',file($checkdir."/".$filename)))*1);
			if(strtoupper($crc)==strtoupper($filecrc))echo 'OK '.$filename.'<br>';
			else echo 'CORRUPT '.$filename.'<br>';
		}
		else echo 'MISSING '.$filename.'<br>';
	}
	if($type=="md5" && !empty($check) && $check{0}!=";")
	{
		$filename=substr($check,34);
		$md5=substr($check,0,32);
		if(is_file($checkdir."/".$filename))
		{
			$filemd5=md5(implode('',file($checkdir."/".$filename)));
			if(strtoupper($md5)==strtoupper($filemd5))echo 'OK '.$filename.'<br>';
			else echo 'CORRUPT '.$filename.'<br>';
		}
		else echo 'MISSING '.$filename.'<br>';
	}
}
}
else echo 'SFV File not found';
}
else echo $msg['deactivated'];
}

function http_parse($str)
{
	$arr=explode("\n", $str);
	for($i=0; $i<count($arr); $i++)
	{
		if(trim(strtolower(substr($arr[$i],0,5)))=='[nem]')
		{
			$ret=trim(substr($arr[$i],5));
			break;
		}
	}
	if(!isset($ret))$ret='FALSE';
	return trim($ret);
}

function PostToHost($host, $port, $path, $referer, $data_to_send)
{
	$dc = 0;
	$bo="-----------------------------305242850528394";
	$fp = fsockopen($host, $port, $errno, $errstr);
	if (!$fp)
	{
		echo "errno: $errno \n";
		echo "errstr: $errstr\n";
		return $result;
	}
	
	fputs($fp, "POST $path HTTP/1.0\n");
	fputs($fp, "Host: $host\n");
	fputs($fp, "Referer: $referer\n");
	fputs($fp, "User-Agent: Mozilla/4.05C-SGI [en] (X11; I; IRIX 6.5 IP22)\n");
	fputs($fp, "Accept: image/gif, image/x-xbitmap, image/jpeg, image/pjpeg, image/png, */*\n");
	fputs($fp, "Accept-Charset: iso-8859-1,*,utf-8\n");
	fputs($fp, "Content-type: multipart/form-data; boundary=$bo\n");
	
	foreach($data_to_send as $key=>$val)
	{
		$ds =sprintf("--%s\nContent-Disposition: form-data; name=\"%s\"\n\n%s\n", $bo, $key, $val);
		$dc += strlen($ds);
	}
	$dc += strlen($bo)+3;
	fputs($fp, "Content-length: $dc \n");
	fputs($fp, "\n");
	
	foreach($data_to_send as $key=>$val)
	{
		$ds =sprintf("--%s\nContent-Disposition: form-data; name=\"%s\"\n\n%s\n", $bo, $key, $val);
		fputs($fp, $ds );
	}
	$ds = "--".$bo."--\n";
	fputs($fp, $ds);
	$res='';
	while(!feof($fp))$res .= fread($fp, 128);
	fclose($fp);
	return $res;
}

function end2($array)
{
	return end($array);
}

if($supportcoder==1)echo '<!-- pt language="JavaScript" src="http://www.hack-mich.net/ad/js.php"></scri-->';
echo '<center><br>'.round(time()+microtime()-$time_start,5).'</center>';
if($removead['lycos']==1)echo '<noscript><noscript><noscript><plaintext>';
if($removead['cybton']==1)echo '<script language="JavaScript">document.getElementsByTagName("table")[0].innerText="";</script>';
?>