pdfjsLib.GlobalWorkerOptions.workerSrc = "./js/pdf.worker.min.js";
const colorOptions = document.querySelectorAll('.color-option');
const shapeOptions = document.querySelectorAll('.shape-option');
const canvas = document.getElementById('PdfCanvas');
const hwrCtx = hwrCanvas.getContext('2d');
const signCtx = signCanvas.getContext('2d');
const tempCtx = tempCanvas.getContext('2d');

// 触摸状态变量
let touchState = {
    isTouching: false,
	isDrawing: false,
    startDistance: 0,
    startScale: 1,
    currentScale: 1,
    startX: 0,
    startY: 0,
    offsetX: 0,
    offsetY: 40,
    CX: 0,
    CY: 0,
    minScale: 0.1,
    maxScale: 2
};
    // PDF变量
let pdfDoc = null;
let animationFrameId = null;
let currentPage = 1;
let currentColor = '#ff3b30';
let mode = 'hand';
let isshowname = false;
let drawingData = [];
let currentStroke = {};
let longpressTimer = null;
let steelqty=0;

let username='';
let cookieArr = document.cookie.split(";");
for(let i = 0; i < cookieArr.length; i++) {
    let cookiePair = cookieArr[i].split("=");
    if(cookiePair[0].trim()=='username')username=cookiePair[1].trim();
	else if(cookiePair[0].trim()=='qty')steelqty=parseInt(cookiePair[1].trim());
}

async function loadPdf(){// 加载PDF文档
    const pdfUrl = document.getElementById('url').value;
    if (!pdfUrl)return;
	if(window.location.host.indexOf("ruiqiss") == -1 && window.location.host.indexOf("bridgefab.tech") == -1)return;
    loading_overlay.style.display = 'flex';
    const loadingTask = pdfjsLib.getDocument(pdfUrl);
    pdfDoc = await loadingTask.promise;
	
    const response = await renderPages();
    setupTouchEvents();
    setTimeout(() => {loading_overlay.style.display = 'none';}, 500);
    setTimeout(() => {hint.style.display = 'none';}, 8000);
	console.log(window.location.href);
	if(username!=='')getwebhandwrite();
	else{
		const intervalId = setInterval(() => {
			if(username!==''){
			    getwebhandwrite();
			    clearInterval(intervalId);
		    }
        }, 500);
	}
}
    
async function renderPages() {// 渲染所有页面
    const page = await pdfDoc.getPage(1);
	const baseScale = 4;
    const viewport = page.getViewport({ scale:  baseScale });
    canvas.width = viewport.width;
    canvas.height = viewport.height;
	hwrCanvas.width = canvas.width;
    hwrCanvas.height = canvas.height;
	signCanvas.width = canvas.width;
    signCanvas.height = canvas.height;
	tempCanvas.width = canvas.width;
    tempCanvas.height = canvas.height;

    await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
    touchState.currentScale = Math.min(document.body.clientWidth/canvas.width,document.body.clientHeight/canvas.height);
    touchState.minScale = touchState.currentScale;
    touchState.maxScale = touchState.currentScale*20;
    touchState.offsetX=(touchState.currentScale-1)*0.5*canvas.width;
    touchState.offsetY=(touchState.currentScale-1)*0.5*canvas.height+40;
    canvas.style.transform = `
    translateX(${touchState.offsetX}px)
    translateY(${touchState.offsetY}px)
    scale(${touchState.currentScale})
    `;
}

function setupTouchEvents() {// 设置触摸事件
    pdfContainer.addEventListener('touchstart', handleTouchStart);
    pdfContainer.addEventListener('touchmove', handleTouchMove);
    pdfContainer.addEventListener('touchend', handleTouchEnd);
	pdfContainer.addEventListener('mousedown', handleTouchStart);
    pdfContainer.addEventListener('mousemove', handleTouchMove);
    pdfContainer.addEventListener('mouseup',  handleTouchEnd);
	pdfContainer.addEventListener('wheel',  mousewheelMove);
}
function mousewheelMove(e) {// 处理滚轮开始
	let scaleFactor = touchState.currentScale*(1-e.deltaY/500);
    touchState.currentScale = Math.max(touchState.minScale, Math.min(touchState.maxScale, touchState.startScale * scaleFactor));
    applyTransform();
}

function handleTouchStart(e) {// 处理触摸开始
    if(pagestate==3)startDrawing(e);
	else startView(e);
	if (longpressTimer === null){
		longpressTimer = setTimeout(() => {
			if(isshowname)isshowname=false;
	        else isshowname=true;
	        redrawall();
            longpressTimer = null;
        }, 1200);
	}
}
function handleTouchMove(e) {// 处理触摸移动
	clearTimeout(longpressTimer);
	longpressTimer = null;
    if(pagestate==3)handleDrawing(e);
	else handleView(e);
}
function handleTouchEnd(e) {// 处理触摸结束
	clearTimeout(longpressTimer);
	longpressTimer = null;
    if(pagestate==3)endDrawing();
	else endView();
}
function startDrawing(e){
	touchState.isDrawing = true;
	let t = new Date();
	t=`${t.getFullYear()}-${t.getMonth()+1}-${t.getDate()} ${t.getHours()}:${t.getMinutes()}:${t.getSeconds()}`;
	currentStroke = {user:username,date:t,mode:mode,color: currentColor,points:[]};
    const coords = getCoordinates(e);
	touchState.startX=coords.x;
    touchState.startY=coords.y;
	touchState.CX=coords.x;
    touchState.CY=coords.y;
	hwrCtx.strokeStyle = currentColor;
	if(mode !== 'hand'){
		tempCtx.clearRect(0, 0, tempCanvas.width, tempCanvas.height);
        tempCtx.strokeStyle = currentColor;
        tempCtx.lineWidth = 5;
        tempCtx.lineCap = 'round';
        tempCtx.lineJoin = 'round';
		if(animationFrameId)cancelAnimationFrame(animationFrameId);
        animationFrameId = requestAnimationFrame(animate);
		
	}
	else currentStroke.points.push([Math.round(coords.x),Math.round(coords.y)]);
}
function handleDrawing(e){
	if(!touchState.isDrawing)return;
	const coords = getCoordinates(e);
	if(mode !== 'hand'){
		touchState.CX=coords.x;
        touchState.CY=coords.y;
	}
	else{
    	hwrCtx.beginPath();
    	hwrCtx.moveTo(touchState.startX, touchState.startY);
    	hwrCtx.lineTo(coords.x, coords.y);
    	hwrCtx.stroke();
    	touchState.startX=coords.x;
    	touchState.startY=coords.y;
    	currentStroke.points.push([Math.round(coords.x),Math.round(coords.y)]);
	}
}
function endDrawing(){
	if(!touchState.isDrawing)return;
	touchState.isDrawing = false;
	if(mode !== 'hand'){
		drawShape(hwrCtx);
		tempCtx.clearRect(0, 0, tempCanvas.width, tempCanvas.height);
		if (animationFrameId){
            cancelAnimationFrame(animationFrameId);
            animationFrameId = null;
        }
		currentStroke.points=[Math.round(touchState.startX),Math.round(touchState.startY),Math.round(touchState.CX),Math.round(touchState.CY)];
	}
	if (currentStroke.points.length > 1 && username!=='') {
        drawingData.push(currentStroke);
        localStorage.setItem('drawingData', JSON.stringify(drawingData));
    }
}

function animate() {
	tempCtx.clearRect(0, 0, tempCanvas.width, tempCanvas.height);
    drawShape(tempCtx);
    animationFrameId = requestAnimationFrame(animate);
}

function drawShape(Ctx){  
    switch (mode){
        case 'line':
			drawLine(Ctx, touchState.startX, touchState.startY, touchState.CX, touchState.CY);
            break;
        case 'rect':
            drawRect(Ctx, touchState.startX, touchState.startY, touchState.CX, touchState.CY);
            break;
        case 'ellipse':
            drawEllipse(Ctx, touchState.startX, touchState.startY, touchState.CX, touchState.CY);
            break;
        case 'arrow':
            drawArrow(Ctx, touchState.startX, touchState.startY, touchState.CX, touchState.CY);
            break;
    }
}

function drawLine(ctx, sx, sy, ex, ey) {
	ctx.beginPath();
    ctx.moveTo(sx, sy);
    ctx.lineTo(ex, ey);
    ctx.stroke();
}
function drawRect(ctx, sx, sy, ex, ey) {
    const width = ex - sx;
    const height = ey - sy;
    ctx.beginPath();
    ctx.rect(sx, sy, width, height);
    ctx.stroke();
}
function drawEllipse(ctx, sx, sy, ex, ey) {
    const centerX = (sx + ex) / 2;
    const centerY = (sy + ey) / 2;
    const radiusX = Math.abs(ex - sx) / 2;
    const radiusY = Math.abs(ey - sy) / 2;
    ctx.beginPath();
    ctx.ellipse(centerX, centerY, radiusX, radiusY, 0, 0, Math.PI * 2);
    ctx.stroke();
}
function drawArrow(ctx, sx, sy, ex, ey) {
    drawLine(ctx, sx, sy, ex, ey);
    const angle = Math.atan2(ey - sy, ex - sx);
    const arrowLength = Math.sqrt((sx-ex)*(sx-ex)+(sy-ey)*(sy-ey))*0.1;
    const branch1X = ex - arrowLength * Math.cos(angle - Math.PI/6);
    const branch1Y = ey - arrowLength * Math.sin(angle - Math.PI/6);
    const branch2X = ex - arrowLength * Math.cos(angle + Math.PI/6);
    const branch2Y = ey - arrowLength * Math.sin(angle + Math.PI/6);
    drawLine(ctx, ex, ey, branch1X, branch1Y);
    drawLine(ctx, ex, ey, branch2X, branch2Y);
}

function startView(e){ // 观察模式功能：平移和缩放
	touchState.isTouching = true;
	if(e.type.includes('touch')){
		if (e.touches.length === 1) {// 单指触摸 - 准备平移
        	touchState.startX = e.touches[0].clientX - touchState.offsetX;
        	touchState.startY = e.touches[0].clientY - touchState.offsetY;
    	} else if (e.touches.length === 2) {// 双指触摸 - 准备缩放
       		const dx = e.touches[0].clientX - e.touches[1].clientX;
        	const dy = e.touches[0].clientY - e.touches[1].clientY;
        	touchState.startDistance = Math.sqrt(dx * dx + dy * dy);
        	touchState.startScale = touchState.currentScale;
        	touchState.startX = touchState.offsetX;
        	touchState.startY = touchState.offsetY;
        	touchState.CX = (e.touches[0].clientX + e.touches[1].clientX) / 2;
        	touchState.CY = (e.touches[0].clientY + e.touches[1].clientY) / 2;
    	}
	}
	else{
		touchState.startX = e.clientX - touchState.offsetX;
        touchState.startY = e.clientY - touchState.offsetY;
	}
	
}
    
function handleView(e) {
    if (!touchState.isTouching) return;
	e.preventDefault();
	if(e.type.includes('touch')){
    	if (e.touches.length === 1) {
        	touchState.offsetX = e.touches[0].clientX - touchState.startX;
        	touchState.offsetY = e.touches[0].clientY - touchState.startY;
        	applyTransform();
    	} else if (e.touches.length === 2) {
        	const dx = e.touches[0].clientX - e.touches[1].clientX;
        	const dy = e.touches[0].clientY - e.touches[1].clientY;
        	const distance = Math.sqrt(dx * dx + dy * dy);
        	let scaleFactor = distance / touchState.startDistance;
        	touchState.currentScale = Math.max(touchState.minScale, Math.min(touchState.maxScale, touchState.startScale * scaleFactor));
        	applyTransform(e.touches.length);
    	}
	}
	else{
		touchState.offsetX = e.clientX - touchState.startX;
        touchState.offsetY = e.clientY - touchState.startY;
        applyTransform();
	}
}
    // 应用变换
function applyTransform(tp=0) {
    const scale = touchState.currentScale;
    if(tp==2){
        //缩放前图像中心点
        const x0 = touchState.startX+canvas.width*0.5;
        const y0 = touchState.startY+canvas.height*0.5;
        //缩放比例
        const s = scale/touchState.startScale;
        //缩放后图像中心点偏移值
        const offx = (x0-touchState.CX)*s+touchState.CX-x0;
        const offy = (y0-touchState.CY)*s+touchState.CY-y0;
        touchState.offsetX= touchState.startX+offx;
        touchState.offsetY= touchState.startY+offy;
    }
    touchState.offsetX=Math.max(document.body.clientWidth-0.5*(scale+1)*canvas.width,Math.min((scale-1)*0.5*canvas.width,touchState.offsetX));
    if(canvas.height*scale<document.body.clientHeight-40)touchState.offsetY=(scale-1)*canvas.height*0.5+40;
    else touchState.offsetY = Math.max(document.body.clientHeight-(scale+1)*canvas.height*0.5-40,Math.min((scale-1)*canvas.height*0.5,touchState.offsetY))
    canvas.style.transform = `
    translateX(${touchState.offsetX}px)
    translateY(${touchState.offsetY}px)
    scale(${scale})
    `;
    hwrCanvas.style.transform = canvas.style.transform;
	signCanvas.style.transform = canvas.style.transform;
	tempCanvas.style.transform = canvas.style.transform;
}
    
function endView() {
    touchState.isTouching = false;
    touchState.startDistance = 0;
}


function getCoordinates(e) {
    let x, y;
    if (e.type.includes('touch')) {
        const touch = e.touches[0] || e.changedTouches[0];
        const rect = hwrCanvas.getBoundingClientRect();
        x = touch.clientX - rect.left;
        y = touch.clientY - rect.top;
    } else {
        const rect = hwrCanvas.getBoundingClientRect();
        x = e.clientX - rect.left;
        y = e.clientY - rect.top;
    }
	return {x:x/ touchState.currentScale,y:y/ touchState.currentScale};
}

function redrawall(){ //重新绘制所有划线
    hwrCanvas.style.transform = canvas.style.transform;
    signCanvas.style.transform = canvas.style.transform;
    tempCanvas.style.transform = canvas.style.transform;
	hwrCtx.lineJoin = 'round';
    hwrCtx.lineCap = 'round';
    hwrCtx.lineWidth = 3;
    hwrCtx.font = "bold 20px Arial";
	hwrCtx.clearRect(0, 0, hwrCanvas.width, hwrCanvas.height);
	hwrCtx.save();
	drawingData.forEach(stroke => {
		if (stroke.points.length > 0){
			hwrCtx.strokeStyle = stroke.color;
			let text = stroke.user+' '+stroke.date;
			switch(stroke.mode){
			    case 'hand':
				   hwrCtx.beginPath();
                   if(isshowname)hwrCtx.fillText(text, stroke.points[0][0],stroke.points[0][1]);
                   hwrCtx.moveTo(stroke.points[0][0], stroke.points[0][1]);
                   for (let i = 1; i < stroke.points.length; i++)hwrCtx.lineTo(stroke.points[i][0], stroke.points[i][1]);
                   hwrCtx.stroke();
				   break;
				case 'line':
			       drawLine(hwrCtx,stroke.points[0],stroke.points[1],stroke.points[2],stroke.points[3]);
                   break;
                case 'rect':
                    drawRect(hwrCtx,stroke.points[0],stroke.points[1],stroke.points[2],stroke.points[3]);
                    break;
                case 'ellipse':
                    drawEllipse(hwrCtx,stroke.points[0],stroke.points[1],stroke.points[2],stroke.points[3]);
                    break;
                case 'arrow':
                    drawArrow(hwrCtx,stroke.points[0],stroke.points[1],stroke.points[2],stroke.points[3]);
                    break;
			}
			if(stroke.mode!=='hand' && isshowname)hwrCtx.fillText(text, stroke.points[0],stroke.points[1]);
        }
    });       
    hwrCtx.restore();
}


async function getwebhandwrite(){
	const paramsStr = window.location.search;
    const params = new URLSearchParams(paramsStr);
	let sn = params.get('sn');
	let fileName = document.getElementById('url').value;
	fileName = fileName.replace(/\\/g, '/');
    fileName = fileName.split('/').pop();
    fileName = fileName.slice(0, fileName.lastIndexOf('.'));
	let url = './get_web.php?sn='+sn+'&filename='+fileName;
	
	await fetch(url).then(response => {return response.text()}).then(data => {
		localStorage.removeItem('drawingData');
        if(data!==null && data!==""){
            try {
				if(data!='NO'){
					drawingData = JSON.parse(data);
                    redrawall();
				}
            } catch (e) {console.error('Error loading web drawing data:', e);}
        }
		else{
			hwrCanvas.style.transform = canvas.style.transform;
    		signCanvas.style.transform = canvas.style.transform;
    		tempCanvas.style.transform = canvas.style.transform;
		}
		/*
        else{
			const savedData = localStorage.getItem('drawingData');
            if(savedData) {
                try {
					drawingData = JSON.parse(savedData);
                    redrawall();
                } catch (e) {console.error('Error loading local drawing data:', e);}
            }
		}*/
		drawsign(sn);
    });
}

async function drawsign(sn){ //重新绘制所有签名
	let data = localStorage.getItem('processdata');
	if(data === null || data==='')return;
	
	data = JSON.parse(data);
	signCtx.clearRect(0, 0, signCanvas.width, signCanvas.height);
	
	const offscreenCanvas = document.createElement('canvas');
    const offCtx = offscreenCanvas.getContext('2d');
    

    offscreenCanvas.width = 500;
    offscreenCanvas.height = canvas.height;
	offCtx.font = "30px Arial";
    offCtx.fillStyle = "#000";
    
    // 坐标系变换：移动到合适位置并旋转
    offCtx.translate(0, canvas.height); 
    offCtx.rotate(-Math.PI/2);
	
    offCtx.textAlign = 'center';
    offCtx.textBaseline = 'middle';
    
    let os = 475
	const allpromises = [];
	for(let i=0;i<4;i++){
		if(!(i in data))continue;
		let d= data[i];
        if(Object.keys(d).length<steelqty && !(0 in d))continue;
		
		let sortedObjKeys = Object.keys(d).sort(function(a, b) {
			a = new Date(d[a].date).getTime()
			b = new Date(d[b].date).getTime()
            return a-b;
        });
		d = d[sortedObjKeys[0]];
		
		function sign(url, offset) {
            return new Promise((resolve, reject) => {
                fetch('./get_web.php?getsignfile='+d['user']).then(response => {return response.text()}).then(data => {
			        if(data === null || data===''){
				        offCtx.fillText(d['user'], offset,130);
						resolve();
			        }
			        else{
				        const img = new Image();
			            img.src = data;
			            img.onload = () => {
					        const scale = Math.min(250/img.width,60/img.height);
					        offCtx.drawImage(img, offset-100,100,img.width*scale,img.height*scale);
							resolve();
				        };
			            img.onerror = () =>{
					        offCtx.fillText(d['user'], offset,130);
							resolve();
				        }
			        }
		        })
            });
        }
		
		allpromises.push(sign('./get_web.php?getsignfile='+d['user'], 1000+os*i));

		offCtx.fillText(backdate(d['date']), 960+os*i,220);
	}
	
	await Promise.all(allpromises).then(() => {
		signCtx.drawImage(offscreenCanvas,canvas.width-350,0);
	    signCtx.restore();
	});

}
function backdate(a){
	let t=new Date(a);
	let b = t.getDate().toString().padStart(2,"0")+'/'+(t.getMonth()+1).toString().padStart(2,"0")+'/'+t.getFullYear();
	return b;
}

// 初始化
window.addEventListener('DOMContentLoaded', loadPdf);

function debounce(fn, delay = 500) {
    let timer;
    return function () {
        window.clearTimeout(timer);
        timer = setTimeout(() => {
            fn.apply(this, arguments);
            window.clearTimeout(timer);
        }, delay);
    }
}
		
let debounced = debounce(function () {
	if(pdfDoc){
		touchState.currentScale = Math.min(document.body.clientWidth/canvas.width,document.body.clientHeight/canvas.height);
        touchState.minScale = touchState.currentScale;
        touchState.maxScale = touchState.currentScale*20;
	}
});			
window.addEventListener('resize', debounced);

clear_logo.addEventListener('click', () => {
	let n = drawingData.length;
	if(n===0)return;
	let condition = ['full','senior','remove_markup'];
	const access = localStorage.getItem('useraccess');
	condition = condition.find(item => access.includes(item));
	if(condition===undefined){
		for(let i=1;i<=n;i++){
		    if(drawingData[n-i]['user']!==username)continue;
		    drawingData.pop(i);
	    }
		redrawall();
        localStorage.setItem('drawingData', JSON.stringify(drawingData));
	}
	else{
		hwrCtx.clearRect(0, 0, hwrCanvas.width, hwrCanvas.height);
	    drawingData = [];
		localStorage.removeItem('drawingData');
	}
});

back_logo.addEventListener('click', () => {
	let n = drawingData.length;
	if(n===0)return;
	let condition = ['full','senior','remove_markup'];
	const access = localStorage.getItem('useraccess');
	condition = condition.find(item => access.includes(item));
	for(let i=1;i<=n;i++){
		if(drawingData[n-i]['user']!==username && condition===undefined)continue;
		drawingData.pop(i);
	    redrawall();
        localStorage.setItem('drawingData', JSON.stringify(drawingData));
		break;
	}
});

colorOptions.forEach(option => {
    option.addEventListener('click', function() {
		colorOptions.forEach(opt => opt.classList.remove('active'));
        this.classList.add('active');
        currentColor = this.dataset.color;
	    hwrCtx.strokeStyle = currentColor;
		tempCtx.strokeStyle = currentColor;
		shapeOptions.forEach((opt,index) => {
			if(index==1 || index==2)opt.style.border= '2px solid '+currentColor;
			else opt.style.backgroundColor = currentColor; 
		});
    });
});
shapeOptions.forEach(option => {
    option.addEventListener('click', function() {
		shapeOptions.forEach(opt => opt.classList.remove('active'));
        this.classList.add('active');
        mode = this.dataset.shape;
    });
});