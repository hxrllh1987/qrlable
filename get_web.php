<?php
include "conn.inc.php";
//date_default_timezone_set("Australia/NSW");
$client = strpos($_SERVER["SERVER_NAME"], 'bridgefab') !== false?'BridgeFab':'Ruiqiss';

function uploadsign($client,$name){
	if (isset($_FILES['files'])) {
		$uploadDir = "./sign/{$client}/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        foreach ($_FILES['files']['tmp_name'] as $index => $tmpName) {
            $fileName = basename($_FILES['files']['name'][$index]);
			if(strpos($fileName, 'Signature') !== false)$targetFile = $uploadDir . $name.' - Signature.png';
			else if(strpos($fileName, 'Initials') !== false)$targetFile = $uploadDir . $name.' - Initials.png';
            else continue;
            move_uploaded_file($tmpName, $targetFile);
        }
    }
}


if(isset($_GET['access'])){
	if(!isset($_GET['user']) || !isset($_GET['pw']))exit;
	$sql='select * from users where name="'.$_GET['user'].'" and pin="'.$_GET['pw'].'"';
    $result = $mysqli->query($sql);
    if($row=$result->fetch_assoc()){
		if($row['status']==0)echo 'Frozen';
		else{
			$sql='update users set lastlogin="'.$_GET['date'].'" where name="'.$_GET['user'].'" and pin="'.$_GET['pw'].'"';
            $mysqli->query($sql);
		    echo $row['access'];
		}
	}
	else{
		$msi=@new mysqli("www.ruiqiss.top", "root", "111llh119", "ruiqiss");
		$sql='select * from users where loginname="'.$_GET['user'].'" and pw="'.$_GET['pw'].'"';
		$result = $msi->query($sql);
        if($r=$result->fetch_assoc()){
			if($_GET['user']=='jackie')echo 'full';
			else echo 'basic';
		}
	}
}
else if(isset($_GET['changepassword'])){  //注意添加不同的公司名
	$sql='update users set pin="'.$_GET['pw'].'" where name="'.$_GET['user'].'" and company="'.$client.'"';
    $mysqli->query($sql);
}
else if(isset($_GET['deluser'])){
	$sql='delete from users where id='.$_GET['deluser'];
    $mysqli->query($sql);
}
else if(isset($_GET['deljob'])){
	$sql='delete from project where id='.$_GET['deljob'];
    $mysqli->query($sql);
}
else if(isset($_GET['freeze'])){
	$sql='update users set status=1-status where id='.$_GET['freeze'];
    $mysqli->query($sql);
}
else if(isset($_GET['getusers'])){
	$sql='select * from users where company="'.$client.'"';
    $result = $mysqli->query($sql);
	$str=array();
    while($row=$result->fetch_assoc()){
		$str[]=$row;
	}
	echo json_encode($str);
}
else if(isset($_GET['adduser'])){
	$u = json_decode($_POST['newuser'],true);
	$sql='select id from users where (name="'.$u['name'].'" or initials="'.$u['initials'].'") and company="'.$client.'" and id<>'.$_GET['id'];
    $result = $mysqli->query($sql);
    if($row=$result->fetch_assoc()){
		echo 'User Name '.$u['name'].' or initials '.$u['initials'].' existing';
		exit;
	}
	if($_GET['id']==0){ //新增用户
		$sql='insert into users (company,name,pin,identity,access) value ("'.$client.'","'.$u['name'].'","'.$u['pin'].'","'.$u['identity'].'","'.$u['access'].'")';
		$mysqli->query($sql);
		uploadsign($client,$u['name']);
		echo 'OK';
	}
    else{ //修改已存在用户
	    $sql='update users set name="'.$u['name'].'", pin="'.$u['pin'].'",identity="'.$u['identity'].'",access="'.$u['access'].'",initials="'.$u['initials'].'" where id='.$_GET['id'];
		$mysqli->query($sql);
		uploadsign($client,$u['name']);
		echo 'OK2';
	}
}
else if(isset($_POST['points'])){  //将手写markup记录到数据库
	$sql='select max(id) as id from drawing where sn="'.$_GET['sn'].'"';
	$result = $mysqli->query($sql);
	if(!$r=$result->fetch_assoc())exit;
	$sql='select id from handwrite where drawingid='.$r['id'].' and filename="'.$_GET['filename'].'"';
    $result = $mysqli->query($sql);
    if($row=$result->fetch_assoc())$sql='update handwrite set points='.$_POST['points'].',record=now() where id='.$row['id'];
	else $sql='insert into handwrite (drawingid,filename,points) values ('.$r['id'].',"'.$_GET['filename'].'",'.$_POST['points'].')';
	echo $sql;
	$mysqli->query($sql);
	
}
else if(isset($_GET['type'])){
	$sql='select Process from drawing where sn="'.$_GET['sn'].'"';
	$result = $mysqli->query($sql);
	if(!$row=$result->fetch_assoc())exit;
	if(isset($_GET['gettype'])){
		echo $row['Process'];
		exit;
	}
	
	$process = json_decode($row['Process'],true);
	if($_GET['type']>3 && $_GET['type']<6){
		$value = array("num" => $_GET['num'],"user" => $_GET['user'], "date" => $_GET['date']);
		if($process==NULL)$process=array('#'.$_GET['type'] => $value);
		else $process['#'.$_GET['type']]=$value;
		echo json_encode($process).'<br>';
	}
	else if(isset($_GET['remove'])){
		$a = $process['#'.$_GET['type']];
		unset($a['#'.$_GET['num']]);
		$process['#'.$_GET['type']] = $a;
	}
	else {
		$value = array("user" => $_GET['user'], "date" => $_GET['date']);
		if($_GET['type']==6)$value['pack']=$_GET['pack'];
		if($process==NULL)$process=array('#'.$_GET['type'] => array('#'.$_GET['num'] => $value));
		else if (array_key_exists('#'.$_GET['type'], $process))$process['#'.$_GET['type']]['#'.$_GET['num']]=$value;
		else $process['#'.$_GET['type']]=array('#'.$_GET['num'] => $value);
	}
	$sql='update drawing set Process="'.addslashes(json_encode($process)).'" where sn="'.$_GET['sn'].'"';
    $mysqli->query($sql);
}
else if(isset($_GET['partlist'])){
	$sql='select Parts,Process from drawing where sn="'.$_GET['sn'].'"';
    $result = $mysqli->query($sql);
    $row=$result->fetch_assoc();
	echo json_encode($row);
}
else if(isset($_FILES['files'])) {
	$sql='select * from project where id = (select projectid from drawing where sn="'.$_GET['sn'].'")';
    $result = $mysqli->query($sql);
    if(!$r=$result->fetch_assoc())exit;

    $uploadDir = "./{$r['Client']}/{$r['Number']}-{$r['Name']}/";
    if (!is_dir($uploadDir))mkdir($uploadDir, 0755, true);
    foreach ($_FILES['files']['tmp_name'] as $index => $tmpName) {
        $fileName = basename($_FILES['files']['name'][$index]);
        $targetFile = $uploadDir . $fileName;
        move_uploaded_file($tmpName, $targetFile);
		if(isset($_GET['updatepdf']) && pathinfo($fileName, PATHINFO_EXTENSION)=='pdf'){
			$i = explode(".", $fileName)[0];
			$i = explode(" ", $i);
			$i = end($i);
			if(strlen($i)<3){
				$sql='UPDATE drawing SET Date=Now(),Revision="'.$i.'" where sn="'.$_GET['sn'].'"';
                $mysqli->query($sql);
			}
		}
    }
}
else if(isset($_GET['filename'])){
	$sql='select points from handwrite where drawingid=(select max(id) from drawing where sn="'.$_GET['sn'].'") and filename="'.$_GET['filename'].'"';
    $result = $mysqli->query($sql);
    if(!$row=$result->fetch_assoc())exit;
    echo $row['points'];
}
else if(isset($_GET['getjobs'])){
	$clientname = '33-Bridge';
	$sql='select id,Number,Name,Stage from project where Client="'.$clientname.'" order by Number Desc,Stage Asc';
    $result = $mysqli->query($sql);
	$str=array();
	while($r=$result->fetch_assoc()){
		$str[]=$r;
	}
    echo json_encode($str);
}
else if(isset($_GET['getdgs'])){
	$str=array();
	$sql='select Mark,Profile,Weight,Length,Width,Height,Revision,QTY,Process,sn from drawing where projectid ';
	if(isset($_GET['byid']))$sql.= '='.$_GET['getdgs'];
	else $sql.='in (select id from project where Number = "'.$_GET['getdgs'].'")';
	
	
    $result = $mysqli->query($sql);
    $totalqty=0;
	$totalweight=0;
	while($r=$result->fetch_assoc()){
		$str[]=$r;
		$totalqty+=$r['QTY'];
		$totalweight+=$r['Weight']*$r['QTY'];
	}
	if(isset($_GET['byid']))$sql='select Number,Name,Stage from project where id='.$_GET['getdgs'];
	else $sql='select Number,Name,"ALL" as Stage from project where Number='.$_GET['getdgs'];

    $res = $mysqli->query($sql);
	$r=$res->fetch_assoc();
	$r['qty']=$totalqty;
	$r['weight']=round($totalweight, 1).' Kg';
	$str[]=$r;
    echo json_encode($str);
}
else if(isset($_GET['getsignfile'])){
	$dir = "./sign/{$client}/";
	$files = scandir($dir);
	foreach ($files as $file) {
		if(strpos(basename($file),$_GET['getsignfile']) !== false){
			echo $dir.$file;
		}
	}
}
else if(isset($_GET['getsticker'])){
	$dir = "./33-Bridge/{$_GET['jobname']}/";
	$files = scandir($dir);
	foreach ($files as $file) {
		if(strpos(basename($file),$_GET['getsticker']).' ' !== false && stripos(basename($file),'stickers.pdf') !== false){
			echo $dir.$file;
			break;
		}
	}
}
else if(isset($_GET['getlayout'])){
	$dir = "./33-Bridge/{$_GET['getlayout']}/";
	$files = scandir($dir);
	foreach ($files as $file) {
		if(stripos(basename($file),'layout.pdf') !== false){
			echo $dir.$file;
			break;
		}
	}
}