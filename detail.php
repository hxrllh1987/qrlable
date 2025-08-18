<?php
include "conn.inc.php";
if(!isset($_GET['sn']))exit;

$sql='select Mark,QTY as Quantity,Profile,Length,Width,Height,Weight,Revision,Date from drawing where sn="'.$_GET['sn'].'"';
$result = $mysqli->query($sql);
$row=$result->fetch_assoc();

if($row == NULL){
	$str.="<tr><td width='100'>The member don't existing...</td></tr>";
}
else{
	$str='<tr><td colspan="2" align="center"><span style="font-size: 60px">'.$row['Mark'].'</span></td></tr>';
	$str.="<tr><td width='100'><span>Name</span></td><td><span>{$_COOKIE['name']}</span></td></tr>";
	$str.="<tr><td><span>Number</span></td><td><span>{$_COOKIE['num']}</span></td></tr>";
	$str.="<tr><td>&nbsp;</td></tr>";
	if(isset($_COOKIE['stage']))
	    if($_COOKIE['stage']!='')$str.="<tr><td><span>Stage</span></td><td><span>{$_COOKIE['stage']}</span></td></tr>";
	foreach($row as $k => $v){
		if($v=='')continue;
	    if($k=='id' || $k=='Mark')continue;
	    else if($k=='Weight')$v.='&nbsp; kg';
	    else if($k=='Length' || $k=='Height' || $k=='Width')$v.='&nbsp; mm';
	    else if($k=='Date')$v=date("d/m/Y", strtotime($v));
		else if($k=='Revision')$v=strval($v);
	    $str.="<tr><td><span>{$k}</span></td><td><span>{$v}</span></td></tr>";
	    if($k=='Quantity' || $k=='Profile' || $k=='Weight')$str.="<tr><td>&nbsp;</td></tr>";
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Assembly Detail</title>
<style>
 @font-face {
    font-family: 'Bahnschrift';
    src: url('Bahnschrift.ttf') format('truetype');
}
body {
font-family: 'Bahnschrift', sans-serif;
font-size: 20px;
color: white;
background-color: black;
}
tr {
    vertical-align: top;
}
	@media (max-width: 370px) {
		#contentFrame {width: 100%;}
    }
</style>
</head>

<body>
	<table width="350" border="0" align="center" id="contentFrame">
		<?php echo $str?>
    </table>
	<script>
		let startX, startY, moveX, moveY;
		document.addEventListener('touchstart', (e)=>{
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
		});
		document.addEventListener('touchmove', (e) => {
            moveX = e.touches[0].clientX;
            moveY = e.touches[0].clientY;
        });
    	document.addEventListener('touchend', ()=>{
			const deltaX = moveX - startX;
			const deltaY = moveY - startY;
			if (Math.abs(deltaX) > Math.abs(deltaY)*1.5 && Math.abs(deltaX)>100) {
				if(deltaX < 0)parent.postMessage('partlist', '*');
			}
		});
	</script>
</body>
	
</html>