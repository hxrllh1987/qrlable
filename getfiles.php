<?php
function getpageurl() {
    $pageURL = 'http';
    if(isset($_SERVER['HTTPS']) && $_SERVER["HTTPS"] == "on"){
        $pageURL .= "s";
    }
    $pageURL .= "://";
    if ($_SERVER["SERVER_PORT"] != "80") {
        $pageURL .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $_SERVER["REQUEST_URI"];
    }else{
        $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
    }
    return $pageURL;
}

function getfiles($dir, &$filenum,&$hisnum,$suffix='ifc') {
    $files = scandir($dir);
	$candidate=array();
    foreach ($files as $file) {
		if(pathinfo($file, PATHINFO_EXTENSION)!=$suffix)continue;
		if($suffix=='ifc'){
			if(strpos(strtolower($file), "model")===false)continue;
		}
		else if(strpos($file, $_COOKIE['mark'].' ')===false && strpos($file, $_COOKIE['mark'].'.')===false)continue;
		
		$candidate[]=realpath($dir . DIRECTORY_SEPARATOR . $file);
    }
	if(count($candidate)==0)return false;
	else if(count($candidate)==1)return pathinfo(reset($candidate),PATHINFO_BASENAME);
	
	if($suffix=='ifc')$path = getifcurl($candidate);
	else $path = getpdfurl($candidate,$filenum,$hisnum);
    return pathinfo($path,PATHINFO_BASENAME);
}

function getifcurl(array $filePaths){
    $latestMTime = 0;
    $latestFilePath = '';
	
    foreach ($filePaths as $filePath) {
        // 检查文件是否存在且可读
        if (!is_file($filePath) || !is_readable($filePath))continue;

        // 获取文件修改时间
        $mtime = filemtime($filePath);
        if ($mtime === false) {
            continue; // 获取时间失败则跳过
        }

        // 比较并更新最新文件
		
		if(isset($_COOKIE['stage'])){
			if ($mtime > $latestMTime && strpos(basename($filePath), $_COOKIE['stage'])) {
				$latestMTime = $mtime;
                $latestFilePath = $filePath;
			}
	    }   
        else if ($mtime > $latestMTime) {
            $latestMTime = $mtime;
            $latestFilePath = $filePath;
        }
    }
    if($latestFilePath == '')return $filePaths[0];
    return $latestFilePath;
}

function getpdfurl(array $Paths,&$filenum,&$hisnum){
	$sheet=array();
	foreach ($Paths as $Path) {
		$i=0;
		if (preg_match('/ - \s*(\d+)/', $Path, $matches)) {
			$i=intval($matches[1]);
        }
		if(!array_key_exists($i,$sheet))$sheet[$i]=array();
		$sheet[$i][]=$Path;
	}
	if(!isset($_GET['page']))$page=0;
	else $page=$_GET['page']-1;
	$pdfs = $sheet[$page];
	
	$filenum = count($sheet);
	$files=[];
	foreach ($pdfs as $filePath) {
        if (!is_file($filePath) || !is_readable($filePath))continue;
        $mtime = filemtime($filePath);
        if ($mtime === false) continue;
		$files[] = ['name' => $filePath,'mtime' =>$mtime];
    }
    if(count($files)==0)return false;
	else if(count($files)==1){
		echo $hisnum;
		return $files[0]['name'];
	}
	else{
		usort($files, function($a, $b) {return $b['mtime'] <=> $a['mtime'];});
		$hisnum = $hisnum+1;
		return $files[$hisnum%count($files)]['name'];
	}
}