<?php
include "conn.inc.php";
include "getfiles.php";
if(!isset($_GET['sn']))exit;

$url = "./{$_COOKIE['client']}/{$_COOKIE['num']}-{$_COOKIE['name']}/";
if(isset($_GET['hisnum']))$hisnum=$_GET['hisnum'];
else $hisnum=-1;
$pagenum=1;
$file = getfiles("{$_COOKIE['client']}/{$_COOKIE['num']}-{$_COOKIE['name']}",$pagenum,$hisnum,'pdf');
if(!$file)exit;
$url.=$file;

if(!isset($_GET['page']))$page=1;
else $page=$_GET['page'];
$fullurl = getpageurl();
$nexturl = $fullurl."&page=".($page+1);
$prevurl = $fullurl."&page=".($page-1);

$chkitems=array('Plate missing check','Plate orientation check','Plate rotation/angle check','Plate location check','Hole missing check','Hole location check','Shaft missing check','Shaft twisted check','Shaft straightness check','Out of square check','3D view check','Welding defct check','Drawing signed check');
$str='';
foreach($chkitems as $i){
	$str.="<tr><td>{$i}</td>";
    $str.='<td><input type="checkbox" name="checklistbox" style="width: 25px;height: 25px"></td>';
    $str.='<td><input type="checkbox" name="checklistbox" style="width: 25px;height: 25px"></td></tr>';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
	<LINK REL='SHORTCUT ICON' HREF='favicon.ico'>
    
    <title>PDF viewer</title>
    <style>
		@font-face {
			font-family: 'Bahnschrift';
            src: url('Bahnschrift.ttf') format('truetype');
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            touch-action: none;
        }
        
        body {
			font-family: 'Bahnschrift', sans-serif;
            background-color: #121212;
            overflow: hidden;
            height: 100vh;
            width: 100vw;
            position: fixed;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }
        
        #pdfContainer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: #2c2c2c;
        }
        
        .pdf-page {
            position: absolute;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.7);
            background: red;
            overflow: hidden;
            transform-origin: 0 0;
            transition: transform 0.1s;
        }
        
        #loading_overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(18, 18, 18, 0.95);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 100;
            transition: opacity 0.3s ease;
        }
		.floating-window{
			position: fixed;
			bottom: 20px;
			right: 20px;
			background: white;
			border: 2px solid #ccc;
			border-radius: 8px;
			padding: 15px;
			box-shadow: 0 4px 8px rgba(0,0,0,0.2);
			z-index: 1000;
			min-width: 120px;
			text-align: center;
		}
		.text-display{
			font-size: 18px;
			font-weight: bold;
			margin-bottom: 10px;
			color: #333;
		}
		.clear_numtext{
			background-color: #ff3b30;
			color: white;
			border: none;
			padding: 8px 16px;
			border-radius: 4px;
			cursor: pointer;
			font-size: 14px;
		}
        
        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(255, 255, 255, 0.1);
            border-top: 5px solid #4a8cff;
            border-radius: 50%;
            animation: spin 1.2s linear infinite;
            margin-bottom: 25px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .loading-text {
            color: rgba(255, 255, 255, 0.85);
            font-size: 18px;
            text-align: center;
            max-width: 85%;
            line-height: 1.6;
        }
        
        .loading-dots::after {
            content: '.';
            animation: dots 1.5s steps(5, end) infinite;
        }
        
        @keyframes dots {
            0%, 20% { content: '.'; }
            40% { content: '..'; }
            60%, 100% { content: '...'; }
        }
        
        #hint {
            position: absolute;
            bottom: 40px;
            left: 0;
            width: 100%;
            text-align: center;
            color:#000000;
            font-size: 16px;
			z-index: 60;
            opacity: 0.7;
            /*animation: fadeInOut 10s ease-in-out;*/
        }
        
        @keyframes fadeInOut {
            0%, 100% { opacity: 0; }
            20%, 80% { opacity: 1; }
        }
        
        .page-info {
            position: absolute;
            top: 12px;
            left: 0;
            width: 100%;
            text-align: center;
            color: #888;
            font-size: 16px;
            z-index: 15;
            opacity: 0.8;
            transition: opacity 0.3s;
		}

		.button-container {
			position:absolute;
			top: 80%;
			margin-top: -30px;
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 10px 2px;
            flex-wrap: wrap;
			opacity: 0.9;
			z-index: 30;
			display: none;
        }
		
		#next-page{
            left: 100%;
            margin-left: -160px;

		}
		#prev-page{
            left: 1%;

		}
        
        .arrow-button {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 10px;
            transform: translateY(0);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            background:#524F4D;
            padding-right: 10px; /* 为箭头留出空间 */
        }
        
        /* 文字部分 */
        .button-text {
            color: blue;
            padding: 9px 15px;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.6px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* 箭头部分 */
        .arrow {
            width: 0;
            height: 0;
            position: relative;
            transition: all 0.3s ease;
            margin: 5px 5px;
        }
        
        /* 右箭头 */
        .next-arrow {
            border-top: 18px solid transparent;
            border-bottom: 18px solid transparent;
            border-left: 18px solid blue;
        }
        
        /* 左箭头 */
        .prev-arrow {
            border-top: 18px solid transparent;
            border-bottom: 18px solid transparent;
            border-right: 18px solid blue;
        }
		#control_panel{
			position: absolute;
			display: none;
            bottom: 40px;
            left: 1%;
			z-index: 40;
			opacity: 0.7;
		}
		.sub_panel{
			flex-direction: column;
			bottom: 0px;
		}
		.logos{
			margin-right: 10px;
			cursor: pointer;
			
		}
		#sign_logo{display: none}
		#draw_logo{display: none}
        #clear_logo{display: none}
		#his_logo{display: none}
		
		#mask {
			position: absolute;
            width: 100%;
            height: 100%;
			background: rgba(0,0,0,0.7);
			display: none;
			z-index: 50;
		}
		.panel{
			position: absolute;
			align-items: center;
            justify-content: center;
			box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
			font-size: 22px;
		}
		#login_panel{
			width: 340px;
            height: 230px;
			left: calc(50% - 170px);
			top:calc(50% - 110px);
			border-radius: 15px;
			background-color: #e74513;
			display: none;
			z-index: 55;
		}
		#sign_panel{
			display: none;
			flex-direction: column;
			align-items: center;
            justify-content: center;
			border-radius: 15px;
			width: 350px;
			left: 15px;
			top: 15px;
			background: rgba(255, 255, 255, 1);
			z-index: 51;
		}
		#sublist_contain{
            display: none;
			overflow-y:auto;
			border-radius: 15px;
			width: 270px;
			height: 420px;
			left: calc(min(395px,100% - 270px));
			top: 15px;
			background: rgba(240, 240, 240, 1);
			z-index: 53;
		}
		#sign_sublist{
			display: flex;
			flex-direction: column;
			width: 100%;
		}
		#triangle {
            display: none;
			position: absolute;
			left: calc(min(365px,100% - 300px));
			top: 55px;
            width: 0;
            height: 0;
            border-top: 30px solid transparent;
            border-bottom: 30px solid transparent;
            border-right: 30px solid rgba(240, 240, 240, 1);
			z-index: 52;
        }
		.panel-title{
			width: 100%;
            height: 40px;
			background-color: #e74513;
			display: flex;
            align-items: center;
            justify-content: center;
			border-radius: 15px 15px 0 0;
		}
		.panel-line{
			width: 100%;
			height: 50px;
			margin-top: 10px;
			display: flex;
			align-items:flex-start;
            justify-content:flex-start;
		}
		.sign-btn{
			margin-left: 10px;
			width: 210px;
			height: 40px;
			left: 10px;
			display: flex;
			align-items: center;
            justify-content: center;
			border-radius: 20px;
			cursor: pointer;
		}
		.sign-state{
			margin-top: 5px;
			margin-left: 15px;
		}
		.sign-text{
			overflow: hidden;
			font-size: 12px;
			opacity: 0.7;
		}
		.complete{
			background-color:#00B40E;
		}
		.incomplete{
			background-color:#FF9E9F;
		}
		.disable_incomplete{
			background-color: #737373;
		}
		.disable_complete{
			background-color:#00B40E;
		}
		.sublist_btn{
			margin-left: 15px;
			height: 50px;
			width: 100px;
			display: flex;
			align-items: center;
			justify-content: center;
			border-radius: 10px;
			cursor: pointer;
		}
		.sublist-num{
			margin-top: 5px;
			margin-left: 15px;
			display: flex;
			align-items: center;
		}
		.btn_big_splace{margin-top: 50px;}
		#miss_info{
			height: 50px;
			width: 210px;
			margin-left: 10px;
			margin-bottom: 15px;
			background-color:#A900FF;
			display: flex;
			align-items: center;
            justify-content: center;
			border-radius: 10px;
			cursor: pointer;
		}
        .color-option {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            margin-left: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            
            /*border: 2px solid rgb(255, 189, 169);*/
            transition: transform 0.2s;
        }
        
        .color-option:hover, .color-option.active {
            transform: scale(1.38);
            box-shadow: 0 0 10px rgba(231,69,19,0.5);
        }
        .color-option.hide {
            display: none;
        }
		.shape-option {
			background-color: #ff3b30;
            width: 28px;
            height: 28px;
            margin-left: 35px;
            margin-bottom: 10px;
            cursor: pointer;
            /*border: 2px solid rgb(255, 189, 169);*/
            transition: transform 0.2s;
        }
        .shape-option:hover, .shape-option.active {
            transform: scale(1.38);
			box-shadow: 0 0 10px rgba(231,69,19,0.5);
        }
		.shape-option.hide {
            display: none;
        }
		#shape-line{
		    clip-path: polygon(0 40%, 100% 40%, 100% 60%, 0 60%);
		}
		#shape-circle{
			border-radius: 50%;
			border: 2px solid #ff3b30;
			background-color: transparent;
		}
		#shape-rectangle{
			background-color: transparent;
			border: 2px solid #ff3b30;
		}
		#shape-hand{
			clip-path: polygon(0 40%, 20% 15%, 80% 75%, 100% 40%, 100% 60%, 80% 85%, 20% 25%, 0 60%);
		}
		#shape-arrows{
			clip-path: polygon(0 40%, 60% 40%, 60% 10%, 100% 50%, 60% 90%, 60% 60%, 0 60%);
		}
        #PdfCanvas{
            position: absolute;
            z-index: 12;
        }
        #hwrCanvas{
            position: absolute;
            z-index: 13;
			opacity: 0.6;
        }
		#signCanvas{
            position: absolute;
            z-index: 15;
        }
		#tempCanvas{
            position: absolute;
            z-index: 14;
			opacity: 0.6;
        }
		.hidden {display: none;}
		#check_list{
			left: 395px;
			top: 15px;
			width: 420px;
			border-radius: 15px;
			background: rgba(240, 240, 240, 1);
			z-index: 54;
			display: none;
			border: 10px solid rgba(240, 240, 240, 1);
		}
		#weld_map{
			width: 420px;
			left: 395px;
			top: 175px;
			border-radius: 15px;
			background: rgba(240, 240, 240, 1);
			z-index: 54;
			display: none;
			border: 10px solid rgba(240, 240, 240, 1);
		}
		.conceal{
            position: absolute;
            top: 95px;
            right: 40px;
            width: 30px;
            height: 15px;
            background-image: url(img/eye.png);
            background-size: 100% 100%;   
            cursor: pointer;
        }
        .conceal.yincang{
            background-image: url(img/closeeye.png);
            background-size: 100% 100%; 
        }
		@media (max-width: 780px) {
			#check_list {
				font-size: 16px;
				width: 330px;
				left: calc(min(395px,100% - 330px));
			}
			#weld_map {
				font-size: 16px;
				width: 330px;
				left: calc(min(395px,100% - 330px));
			}
        }
    </style>
</head>
<body>
    <div id="pdfContainer">
        <canvas id="PdfCanvas"></canvas>
        <canvas id="hwrCanvas"></canvas>
		<canvas id="signCanvas"></canvas>
		<canvas id="tempCanvas"></canvas>
    </div>
    <input type="text" hidden="true" id="url" value="<?php echo $url?>">
	<input type="text" hidden="true" id="hisnum" value="<?php echo $hisnum?>">
    <div id="loading_overlay">
        <div class="spinner"></div>
        <div class="loading-text">Loading PDF...<span class="loading-dots"></span></div>
    </div>
    
    <div id="hint">Double-tap to hide or show the title bar</div>
    <div class="page-info" id="page-info"></div>
	
	<div class="button-container" id="next-page">
         <a href="<?php echo $nexturl?>" class="arrow-button">
              <div class="button-text">Next Page</div>
              <div class="arrow next-arrow"></div>
         </a>
    </div>
	<div class="button-container" id="prev-page">
         <a href="<?php echo $prevurl?>" class="arrow-button">
			 <div class="arrow prev-arrow"></div>
              <div class="button-text">Prev Page</div>
              
         </a>
    </div>
	<div id="control_panel">
		<div class="sub_panel">
			<div id="back_logo" class="logos"><img src="img/back.png" width="60" height="60"></div>
			<div id="clear_logo" class="logos"><img src="img/clear.png" width="60" height="60"></div>
			<div id="his_logo" class="logos"><img src="img/history.png" width="60" height="60"></div>
			<div id="draw_logo" class="logos"><img src="img/handwrite.png" width="60" height="60"></div>
			<div id="sign_logo" class="logos"><img src="img/sign.png" width="60" height="60"></div>
			<div id="user_logo" class="logos"><img src="img/login.png" width="60" height="60"></div>
		</div>
		<div class="sub_panel">
			<div class="color-option active" style="background-color: #ff3b30;" data-color="#ff3b30" title="red"></div>	
			<div class="color-option" style="background-color: #000000;" data-color="#000000" title="black"></div>
       	    <div class="color-option" style="background-color: #007aff;" data-color="#007aff" title="blue"></div>
        	<div class="color-option" style="background-color: #4cd964;" data-color="#4cd964" title="green"></div>
        	<div class="color-option" style="background-color: #ffcc00;" data-color="#ffcc00" title="yellow"></div>
		</div>
		<div class="sub_panel">
		    <div class="shape-option active" id="shape-hand" data-shape="hand" title="hand"></div>	
			<div class="shape-option" id="shape-circle" data-shape="ellipse" title="circle"></div>	
			<div class="shape-option" id="shape-rectangle" data-shape="rect" title="rectangle"></div>
			<div class="shape-option" id="shape-line" data-shape="line" title="line"></div>
			<div class="shape-option" id="shape-arrows" data-shape="arrow" title="arrows"></div>
		</div>
		
	</div>
	<div id="mask"></div>
	<div id="login_panel" class="panel">
		<table width="320" border="0" align="center">
			<form target="_self" method="post">
				<tr><th colspan="2" align="left"><?php echo $_COOKIE['client']=='33-Bridge'?'BridgeFAB ':'Uesr '?>Login:</th></tr>
                <tr height="40" align="left">
                    <td>User ID:</td>
                    <td><input type="text" name="username" id="username" style="height: 30px;width: 180px;font-size: 16px"></td>
                </tr>
                <tr height="40">
                    <td>Password:</td>
                    <td><input type="password" data="passworedtype" name="pw" id="pw" style="height: 30px;width: 180px;font-size: 16px" autocomplete="off">
						<div class="conceal" id='conceal'></div>
					</td>
                </tr>
				<tr height="40"><td colspan="2" align="left"><div id="login_note" style="font-size: 20px;cursor: pointer">Forgot Password?</div></td></tr>
				<tr height="60"><td colspan="2" align="right">
					<input type="button" id="login_btn" value="Login" style="height: 40px;width: 120px;font-size: 20px">
				</td></tr>
			</form>
		 </table>
	</div>
	<div id="sign_panel" class="panel">
		<div class="panel-title">Sign/Edit</div>
        <div id="miss_info" class="panel-line btn_big_splace">Missing Information</div>
	</div>
	<div id="sublist_contain" class="panel">
	    <div id="sign_sublist" class="panel"></div>
	</div>
	<div id="check_list" class="panel">
	    <table width="95%" border="0">
           <tr><th colspan="3">Workshop QA Checklist</th></tr>
           <tr><td>&nbsp;</td><td width="76">Done</td><td>N/A</td></tr>
           <?php echo $str?>
           <tr><td colspan="3" align="right"><input type="button" value="Submit" id="submit_checklist" style="height: 40px;width: 100px;font-size: 22px"> &nbsp; </td></tr>
        </table>
	</div>
	<div id="weld_map" class="panel">
	    <table width="95%" border="0">
           <tr><th colspan="2">Weld Mapping</th></tr>
           <tr height="50"><td>NDT required?</td>
			   <td> &nbsp; <input type="checkbox" name="weldmap_box" style="width: 25px;height: 25px"> &nbsp; Yes &nbsp; 
			        &nbsp; <input type="checkbox" name="weldmap_box" style="width: 25px;height: 25px"> &nbsp; No</tr>
           <tr><td>Report reference<br>Number(if NDT):</td>
			   <td> &nbsp; <input type="text" name="weldmap_box" style="width:160px;height:30px;font-size: 22px"></td></tr>
		   <tr height="50"><td>Wire Lot Number:</td>
			   <td> &nbsp; <input type="text" name="weldmap_box" style="width:160px;height:30px;font-size: 22px"></td></tr>
           <tr height="60"><td colspan="2" align="right"><input type="button" value="Submit" id="submit_weldmap" style="height: 40px;width: 100px;font-size: 22px"> &nbsp; </td></tr>
        </table>
	</div>
	<div id="triangle"><div>
	
    <script src="./js/pdf.min.js"></script>
	<script type="module" src="pdf_display.js"></script>
	<script type="module" src="pdf_control.js"></script>
    <script>
		const prevpage = document.getElementById('prev-page');
		const nextpage = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');
		let pagestate=<?php echo isset($_GET['hisnum'])?2:0?>;
		pageInfo.textContent = `<?php echo "Page {$page} / Total {$pagenum}"?>`;
		
		function showarrows(){
			if(<?php echo $pagenum>1&&$page<$pagenum?"true":"false" ?>)nextpage.style.display="block";
			if(<?php echo $pagenum>1&&$page>1?"true":"false" ?>)prevpage.style.display="block";
		}
        function hidearrows(){
		    setTimeout(() => {
				nextpage.style.display="None";
                prevpage.style.display="None";
            }, 5000); 
		}
		
        document.addEventListener('dblclick', function(event) {
            parent.postMessage('iframeondblclick', '*');  // '*' 应更换为父页面的确切来源
			showarrows();
			hidearrows();
        });
    </script>
	
</body>
</html>