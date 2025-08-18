<?php
include "conn.inc.php";
include "getfiles.php";
if(!isset($_GET['sn']))exit;
$url = "./{$_COOKIE['client']}/{$_COOKIE['num']}-{$_COOKIE['name']}/";

$filenum=1;
$hisnum=0;
$file = getfiles("{$_COOKIE['client']}/{$_COOKIE['num']}-{$_COOKIE['name']}",$pagenum,$hisnum);

if(!$file){echo "Can't find the model";exit;}
$url.=$file;

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="./styles.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>3D Assembly</title>
    <style>
		body {
            background-color: #000;
            overflow: hidden;
        }
        #loading-overlay {
            position: absolute;
            top: calc(50% - 90px);
            left: 50%;
            width: 180px;
            height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 100;
            transition: opacity 0.3s ease;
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
        
        #loading-text {
            color: rgba(255, 255, 255, 0.88);
            font-size: 18px;
			font-weight: 600;
            text-align: center;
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
        #nav-buttons {
			position: absolute;
            margin-left: calc(50% - 230px);
			width: 460px;
			top: 25px;
            height: 30px;
            display: none;
            justify-content: space-between;
            z-index: 10;
        }
        
        .nav-btn {
			width: 130px;
			border-radius: 15px;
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
            background-color: #888;
			opacity: 0.75;
        }
        
        .nav-btn:hover:not(.active) {
            background-color: #666;
        }
        
        .nav-btn.active {
            background-color: #e74513
        }

        @media (max-width: 480px) {
            #nav-buttons {
				margin-left: calc(50% - 160px);
			    width: 320px;
            }
			.nav-btn {
				width: 100px;
				font-size: 12px;
			}
        }
    </style>
</head>

<body>
	<div id="viewer-container"></div>
    <div id="nav-buttons">
        <div class="nav-btn">Assembly</div>
        <div class="nav-btn">Location</div>
        <div class="nav-btn">Full Model</div>
    </div>
    <div id="loading-overlay">
        <div class="spinner"></div>
        <div id="loading-text">Loading Model...<span class="loading-dots"></span></div>
    </div>
    <script type="module">
        import { IfcViewerAPI,Color,IFCSPACE,IFCOPENINGELEMENT,IFCELEMENTASSEMBLY,IFCRELAGGREGATES } from "./js/3dmodel.js";
        const container = document.getElementById('viewer-container');
        const Buttonbar = document.getElementById('nav-buttons');
	    const navButtons = document.querySelectorAll('.nav-btn');
		const overlay = document.getElementById('loading-overlay');
		const loading_text = document.getElementById('loading-text');
	        
        const viewer = new IfcViewerAPI({ container, backgroundColor: new Color(0x101010)});
        viewer.context.ifcCamera.cameraControls;
        viewer.IFC.loader.ifcManager;
        viewer.IFC.setWasmPath('files/');
        viewer.IFC.loader.ifcManager.applyWebIfcConfig({USE_FAST_BOOLS: true,COORDINATE_TO_ORIGIN: true});

        viewer.context.renderer.postProduction.active = true;
        let model;
		let allpartarr = new Array();

	    async function getFileFromUrl(url, fileName, mimeType) {
            const response = await fetch(url);
            const blob = await response.blob();
            const file = new File(
                [blob], 
                fileName || getFileNameFromUrl(url),{
                    type: mimeType || blob.type || 'application/octet-stream',
                    lastModified: new Date().getTime()
                });
            return file;
        }

        function getFileNameFromUrl(url) {
            return url.substring(url.lastIndexOf('/') + 1).split('?')[0] || 'downloaded-file';
        }

        const fileUrl = <?php echo '"'.$url.'"'?>;
        getFileFromUrl(fileUrl).then(selectedFile => {
            if(!selectedFile) return;
            viewer.IFC.loader.ifcManager.parser.setupOptionalCategories({
                [IFCSPACE]: false,
                [IFCOPENINGELEMENT]: false
            });
            model = viewer.IFC.loadIfc(selectedFile, false);
        });

        async function get_ass_part() {
			let allass = new Array();
			const assemblies = await viewer.IFC.getAllItemsOfType(0, IFCELEMENTASSEMBLY,true);
		    assemblies.forEach((item, index) => {
			    if(<?php echo '"'.$_COOKIE['mark'].'"'?> == item.Tag.value)allass.push(item.expressID);
		    });
			const asspart = await viewer.IFC.getAllItemsOfType(0, IFCRELAGGREGATES,true);
		    asspart.forEach((item, index) => {
				allass.forEach((assid,i) =>{
					if(item.RelatingObject.value==assid)allpartarr.push(item.RelatedObjects);
				});
		    });
		}
        async function show_ass_only() {
            await viewer.IFC.selector.unHighlightIfcItems();
			let parts = allpartarr[0];
			let partids=new Array();
		    parts.forEach((item, index) => {partids.push(item.value)});
            await viewer.IFC.showonlyIfcItemsByID(0, partids,true);
		}
		async function fademodel() {
			let partids=new Array();
			allpartarr.forEach((items, indexs) => {
				items.forEach((item, index) => {partids.push(item.value)});
			});
			await viewer.IFC.highlightIfcItemsByID(0, partids,true);
		}
		
		document.addEventListener('DOMContentLoaded', function() {
            const intervalId = setInterval(() => {
                if (model !== undefined) {
                    clearInterval(intervalId); 
					let trynum=20;
                    const intervalId2 = setInterval(() => {
                        get_ass_part();
                        if (allpartarr.length>0) {
                            overlay.style.display="None";
                            Buttonbar.style.display="flex";
                            navButtons[0].classList.add('active');
                            clearInterval(intervalId2); 
                            show_ass_only();
                        }
						else if(trynum>0) trynum-=1;
						else{
							clearInterval(intervalId2); 
							overlay.style.width="350px";
							overlay.style.left="calc(50% - 180px)";
							loading_text.style.fontSize="24px";
							loading_text.textContent = `Can't find the member <?php echo $_COOKIE['mark']?>`;
							setTimeout(() => {overlay.style.display="None";}, 10000);
						}
                    }, 500);
                }
            }, 500);
			navButtons.forEach((button, index) => {
                button.addEventListener('click', function() {
                    navButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    if(index==0)show_ass_only();
					else if(index==1)fademodel();
                    else{
                        viewer.IFC.showallmodel();
                        viewer.IFC.selector.unHighlightIfcItems();
                    }
                });
            });
		});

    </script>
</body>
</html>