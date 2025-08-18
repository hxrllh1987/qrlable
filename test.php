<?php
include "conn.inc.php";
include "getfiles.php";
if(!isset($_GET['sn']))exit;

$url = "./{$_COOKIE['client']}/{$_COOKIE['num']}-{$_COOKIE['name']}/";

$pagenum=1;
$file = getfiles("{$_COOKIE['client']}/{$_COOKIE['num']}-{$_COOKIE['name']}",$pagenum,'pdf');
if(!$file)exit;
$url.=$file;

if(!isset($_GET['page']))$page=1;
else $page=$_GET['page'];
$fullurl = getpageurl();
$nexturl = $fullurl."&page=".($page+1);
$prevurl = $fullurl."&page=".($page-1);