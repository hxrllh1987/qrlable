<?php
include "conn.inc.php";
if(!isset($_GET['sn'])){
	echo '<script language="javascript" type="text/javascript">window.location.href="login.php"</script>';
	exit;
}

$sql='select * from drawing where sn="'.$_GET['sn'].'"';
$result = $mysqli->query($sql);
if($r=$result->fetch_assoc()){
	$sql='select * from project where id = '.$r['projectid'];
	$result2 = $mysqli->query($sql);
	if($r2=$result2->fetch_assoc()){
		$time = 3600*8;
		setcookie("client", $r2['Client'], time() + $time);
		setcookie("num", $r2['Number'], time() + $time);
		setcookie("name", $r2['Name'], time() + $time);
		setcookie("stage", $r2['Stage'], time() + $time);
		setcookie("mark", $r['Mark'], time() + $time);
        setcookie("qty", $r['QTY'], time() + $time);
	}
	else {echo 'The project not existing';exit;}
}
else {echo 'The sn not existing';exit;}

if($r2['Client']=="33-Bridge"){
	$company_name='<p>+61 7 3373 8777</p><p>62 Murdoch Circuit</p><p>Acacia Ridge QLD 4110</p>';
	$logoimg = '<a href="https://bridgefab.com.au"><img src="./img/bridge_logo.png" width="100" height="50" alt=""></a>';
}
else{
	$company_name='<p>RUIQISS Detailing</p><p>Jackie@ruiqiss.com</p><p>+86 13560473846</p>';
	$logoimg = '<a href="https://www.ruiqiss.com"><img src="./img/Ruiqiss.png" width="50" height="50" alt=""></a>';
}

?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
	<meta name="format-detection" content="telephone=no" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Drawing</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            overflow: hidden;
        }
        
        .header {
            display: flex;
			flex-direction: column;
            justify-content: space-between;
            align-items: center;
			background: rgba(231,69,19,1);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            position: relative;
            z-index: 10;
        }
        
        .logo-container {
			margin-top: 5px;
            display: flex;
			flex-direction: row;
            justify-content: space-between;
			width: 96%;
			left: 2%;
        }
		
		.logo {
            display: flex;
        }
        
        .company-name {
            font-size: 13px;
			font-weight: 400;
			text-align: right;
			color: #000;
        }
        
        .nav-buttons {
            top: 70px;
			width: 480px;
			margin-top: -30px;
            height: 30px;
            display: flex;
            justify-content: center;
            background: inherit;
            z-index: 10;
        }
        
        .nav-btn {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            position: relative;
            transition: all 0.3s ease;
            cursor: pointer;
            z-index: 1;
            background-color: #888;
			<?php echo $r2['Client']!="33-Bridge"?'clip-path: polygon(5% 0, 95% 0, 100% 100%, 0% 100%);':'' ?>
        }
        
        .nav-btn:hover:not(.active) {
            background-color: #666;
        }
        
        /* 选中按钮样式 */
        .nav-btn.active {
            background-color: transparent;
            z-index: 2;
            color: white;

        }
        
        .content-frame {
            position: absolute;
            top: 100px;
            left: 0;
            width: 100%;
            height: calc(100% - 100px);
            border: none;
            transition: opacity 0.3s ease;
        }
        
        .indicator {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
		#loadingOverlay {
            position:absolute;
            top: 50%;
            left: 50%;
            margin-left: -80px;
            margin-top: -20px;
            display: none;
            z-index: 20;
        }

        @media (max-width: 800px) {
            .nav-buttons {
			    width: 100%;
				margin-top: 0px;
            }
        }
        
        @media (max-width: 400px) {
            .nav-btn {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <header class="header" id="header">
		
        <div class="logo-container">
            <div class="logo"><?php echo $logoimg?></div>
            <div class="company-name"><?php echo $company_name?></div>
        </div>
        <div class="nav-buttons">
			<a href="#" class="nav-btn active" data-url="./detail.php"><div class="btn-content">Detail</div></a>
			<a href="#" class="nav-btn" data-url="./partlist.php"><div class="btn-content">Part List</div></a>
			<a href="#" class="nav-btn" data-url="./pdf.php"><div class="btn-content">Drawing</div></a>
			<a href="#" class="nav-btn" data-url="./model.php"><div class="btn-content">3D Model</div></a>
        </div>
		<div id="loadingOverlay"><h3>Loading...</h3></div>
	</header>
    
    <iframe id="contentFrame" class="content-frame"></iframe>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
			if(window.location.host.indexOf("ruiqiss") == -1 && window.location.host.indexOf("bridgefab.tech") == -1)return;
            const navButtons = document.querySelectorAll('.nav-btn');
			navButtons[0].classList.add('active');
            const contentFrame = document.getElementById('contentFrame');
			const Overlay = document.getElementById('loadingOverlay');
            const header = document.getElementById('header');
			var showtitlebar = true;
            function getQueryParams() {
                return window.location.search;
            }
            function loadDefaultContent() {
                const queryParams = getQueryParams();
                const defaultUrl = `./detail.php${queryParams}`;
				contentFrame.src = defaultUrl;
				contentFrame.style.height = `calc(100% - ${header.clientHeight}px)`;
				contentFrame.style.top = `${header.clientHeight}px`;
            }
			function hidetitle(){
                contentFrame.style.height = `100%`;
				contentFrame.style.top = `0px`;
                header.style.display="None";
			}
			function showtitle(){
				header.style.display="flex";
                contentFrame.style.height = `calc(100% - ${header.clientHeight}px)`;
				contentFrame.style.top = `${header.clientHeight}px`;
			}
            navButtons.forEach((button, index) => {
                button.addEventListener('click', function() {
                    navButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    const targetUrl = this.getAttribute('data-url');
                    const queryParams = getQueryParams();
                    contentFrame.src = targetUrl + queryParams;
                });
            });
            loadDefaultContent();
            window.addEventListener('resize', function() {
                contentFrame.style.height = `calc(100% - ${header.clientHeight}px)`;
				contentFrame.style.top = `${header.clientHeight}px`;
            });
			window.addEventListener('message', function(event) {
                if (event.data === 'iframeondblclick') {
					if(showtitlebar){
						hidetitle();
						showtitlebar=false;
						}
					else{
						showtitle();
						showtitlebar=true;
						}
                }
				else if(event.data == 'partlist'){
					contentFrame.src = `./partlist.php${window.location.search}`;
					navButtons.forEach((btn, index) => {
						btn.classList.remove('active')
						if(index===1)btn.classList.add('active');
					});
				}
				else if(event.data == 'detail'){
					contentFrame.src = `./detail.php${window.location.search}`;
					navButtons.forEach((btn, index) => {
						btn.classList.remove('active')
						if(index===0)btn.classList.add('active');
					});
				}
				else if(event.data == 'pdf'){
					contentFrame.src = `./pdf.php${window.location.search}`;
					navButtons.forEach((btn, index) => {
						btn.classList.remove('active')
						if(index===2)btn.classList.add('active');
					});
				}
            });
        });
        
    </script>
</body>
</html>