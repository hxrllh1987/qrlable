<?php
include "conn.inc.php";
if(!isset($_COOKIE['adminname'])){echo '<script language="javascript" type="text/javascript">window.location.href="login.php"</script>';exit();}

if (strpos($_SERVER['HTTP_HOST'], "bridgefab.tech") !== false){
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
    <title>Product System</title>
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
			<a href="#" class="nav-btn active" data-url="./projectlist.php"><div class="btn-content">Project List</div></a>
			<a href="#" class="nav-btn" data-url="./user.php"><div class="btn-content">Users</div></a>
			<a href="#" class="nav-btn" data-url="./login.php"><div class="btn-content">Logout</div></a>
        </div>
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


            function loadDefaultContent() {
				contentFrame.src = './projectlist.php';
				contentFrame.style.height = `calc(100% - ${header.clientHeight}px)`;
				contentFrame.style.top = `${header.clientHeight}px`;
            }
            navButtons.forEach((button, index) => {
                button.addEventListener('click', function() {
                    navButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    const targetUrl = this.getAttribute('data-url');
					if(targetUrl.indexOf("login") !== -1)window.location.replace('./login.php');
                    else contentFrame.src = targetUrl;
                });
            });
            loadDefaultContent();
            window.addEventListener('resize', function() {
                contentFrame.style.height = `calc(100% - ${header.clientHeight}px)`;
				contentFrame.style.top = `${header.clientHeight}px`;
            });
        });

    </script>
</body>
</html>