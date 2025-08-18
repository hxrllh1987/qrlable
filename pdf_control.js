const colorOptions = document.querySelectorAll('.color-option');
const shapeOptions = document.querySelectorAll('.shape-option');

let username='';
let pw='';
let access='';
let steelqty=1;
let process='';
var cookieArr = document.cookie.split(";");

const getparams = new URLSearchParams(window.location.search);
let sn = getparams.get('sn');

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    pdfContainer.addEventListener(eventName, preventDefaults, false);
    document.body.addEventListener(eventName, preventDefaults, false);
});

for(let i = 0; i < cookieArr.length; i++) {
    let cookiePair = cookieArr[i].split("=");
    if(cookiePair[0].trim()=='username')username=cookiePair[1].trim();
    else if(cookiePair[0].trim()=='access')access=cookiePair[1].trim();
    else if(cookiePair[0].trim()=='qty')steelqty=parseInt(cookiePair[1].trim());
}
pdfContainer.addEventListener('drop', handleDrop, false);

function get_access(){
	if(window.location.host.indexOf("ruiqiss") == -1 && window.location.host.indexOf("bridgefab.tech") == -1)return;
    if(username==''){
        let name = document.getElementById("username").value;
        pw = document.getElementById("pw").value;
        fetch('./get_web.php?user='+name+'&pw='+pw+'&access=1&date='+backtime()).then(response => {
            if (!response.ok) login_note.textContent="Login Failed";
            return response.text()
        }).then(data => {
		    if(data=="Frozen")login_note.textContent="Admin frozen this account";
            else if(data!=""){
                login_note.textContent="Welcome, "+name;
                document.cookie = "username="+name+"; max-age=" + 24*3600;
                document.cookie = "access="+data+"; max-age=" + 24*3600;
                username=name;
                access=data;
				localStorage.setItem('useraccess',access);
			    pdfContainer.addEventListener('drop', handleDrop, false);
                setTimeout(() => {
			    	mask.style.display="none";
    		    	login_panel.style.display="none";
    		    	login_btn.value="Logout";
    		    	control_state();
    		    	}, 1200);
            }
            else login_note.textContent="User name or pin incorrect";
        }).catch(error => {login_note.textContent="Login Failed";});
    }
    else{
		if(pw!=document.getElementById("pw").value){
			pw=document.getElementById("pw").value;
			fetch('./get_web.php?user='+username+'&pw='+pw+'&changepassword=1');
		}
        document.cookie = "username=''; max-age=0";
        document.cookie = "access=''; max-age=0";
        login_note.textContent="Forgot Password?";
        username='';
		document.getElementById("username").value='';
        document.getElementById("pw").value='';
        mask.style.display="none";
        login_panel.style.display="none";
        control_state();
    }
}
function control_state(){ //根据pagestate设置control panel的显示状态
    if(pagestate==0)control_panel.style.display='none';
    else{
        control_panel.style.display='flex';
        if(username=='')pagestate=1;
        if(username!='' && pagestate==1)pagestate=2;
        if(pagestate==1){
            sign_logo.style.display="none";
			his_logo.style.display="none";
            draw_logo.style.display="none";
            clear_logo.style.display="none";
			back_logo.style.display="none";
            colorOptions.forEach(opt => opt.classList.add('hide'));
			shapeOptions.forEach(opt => opt.classList.add('hide'));
        }
        else{
			let condition = ['full','senior','basic','markup'];
			condition = condition.find(item => access.includes(item))
			if(condition!==undefined)draw_logo.style.display="block";
            sign_logo.style.display="block";
            if(pagestate==3){
                draw_logo.innerHTML=`<img src="./img/tap.png" width="60" height="60">`;
				clear_logo.style.display="block";
				back_logo.style.display="block";
				his_logo.style.display="none";
				sign_logo.style.display="none";
				user_logo.style.display="none";
                colorOptions.forEach(opt => opt.classList.remove('hide'));
				shapeOptions.forEach(opt => opt.classList.remove('hide'));
            }
            else{
                draw_logo.innerHTML=`<img src="./img/handwrite.png" width="60" height="60">`;
                clear_logo.style.display="none";
				back_logo.style.display="none";
				if(document.getElementById('hisnum').value>-1)his_logo.style.display="block";
				sign_logo.style.display="block";
				user_logo.style.display="block";
                colorOptions.forEach(opt => opt.classList.add('hide'));
				shapeOptions.forEach(opt => opt.classList.add('hide'));
            }
        
        }
    }
	//if(pagestate<2)hwrCanvas.classList.add('hidden');
	if(pagestate>1)hwrCanvas.classList.remove('hidden');
}

function savehandwrite() {
	const savedData = localStorage.getItem('drawingData');
	let fileName = document.getElementById('url').value;
	fileName = fileName.replace(/\\/g, '/');
    fileName = fileName.split('/').pop();
    fileName = fileName.slice(0, fileName.lastIndexOf('.'));
	const data = new URLSearchParams();
    data.append('points', JSON.stringify(savedData));

	fetch('./get_web.php?sn='+sn+'&filename='+fileName, {
		method: "POST",
        body: data,
    }).then(response => {return response.text()}).then(data => {
		console.log(data);
	});
}



user_logo.addEventListener('click', () => {
    mask.style.display="flex";
    login_panel.style.display="flex";
    if(username!=''){
        login_btn.value="Logout";
		document.getElementById("username").value = username;
        document.getElementById("pw").value = pw;
        login_note.textContent="Welcome, "+username;
    }
    else login_btn.value="Login";
});

login_btn.addEventListener('click', get_access);

his_logo.addEventListener('click', () => {
	let url = window.location.href;
	if(url.indexOf("hisnum=")===-1)url+='&hisnum=0';
	else{
		let params = new URLSearchParams(window.location.search);
	    let hisnum = parseInt(params.get('hisnum'));
		url = url.replace('&hisnum='+hisnum,'&hisnum='+(hisnum+1));
	}
	window.location.replace(url);
});

sign_logo.addEventListener('click', () => {
    mask.style.display="flex";
	show_sign_panel();
	if(document.cookie.indexOf(sn) == -1)miss_info.style.backgroundColor="#A900FF";
	else miss_info.style.backgroundColor="#737373";
    sign_panel.style.display="block";
	
});

draw_logo.addEventListener('click', () => {
    if(pagestate==2)pagestate=3;
    else{
		pagestate=2;
		savehandwrite();
	}
    control_state();
});

submit_checklist.addEventListener('click', () => {
    const a = document.getElementsByName('checklistbox');
	let b='';
	a.forEach((box, index) => {
		if(box.checked)b+='1';
		else b+='0';
	});
	let num = parseInt(b, 2);
	let url = './get_web.php?sn='+sn+'&type=5&num='+num+'&user='+username+'&date='+backtime();
	fetch(url).then(response => {return response.text()}).then(data => {
		process[5] = {"num":num.toString(),"user":username,"date":backtime()}
		console.log(data);
    });
});

submit_weldmap.addEventListener('click', () => {
    const a = document.getElementsByName('weldmap_box');
	let b='';
	a.forEach((box, i) => {
		if(i<2){
			if(box.checked)b+='1,';
		    else b+='0,';
		}
		else b+=box.value+',';
	});
	let url = './get_web.php?sn='+sn+'&type=4&num='+b+'&user='+username+'&date='+backtime();
	fetch(url).then(response => {return response.text()}).then(data => {
		process[4] = {"num":b,"user":username,"date":backtime()};
    });
});

miss_info.addEventListener('click', () => {
	if(document.cookie.indexOf(sn) !== -1)return;
    document.cookie = sn + "=1;max-age=" + 3600;
	miss_info.style.backgroundColor='#999';
	let url = './email.php?host='+window.location.host+'&search='+window.location.search+'&user='+username;
	fetch(url, {
		credentials: 'include',
        method: 'GET',
        headers: {'Content-Type': 'application/json'}
    }).then(response => {return response.text()}).then(data => {
		hint.textContent = `Sent the missing dimension request!`;
	    hint.style.display = 'block';
		setTimeout(() => {hint.style.display = 'none';}, 8000);
	});
});

mask.addEventListener('click', () => {
    mask.style.display="none";
    login_panel.style.display="none";
    sign_panel.style.display="none";
    sublist_contain.style.display="none";
    triangle.style.display="none";
	check_list.style.display="none";
	weld_map.style.display="none";
});

document.addEventListener('dblclick', function(event) {
    if(pagestate==0)pagestate=1;
	else if(pagestate>0)pagestate=0;
    control_state();
});

conceal.addEventListener('click',function(){
	const a = document.getElementById("pw");
    if(a.type==='password'){
        a.setAttribute('type','text');
        conceal.classList.add('yincang');
    }else{
        a.setAttribute('type','password');
        conceal.classList.remove('yincang');
    }
});
login_note.addEventListener('click',function(){
	login_note.textContent = 'Please request from QA Manager';
});

async function handleDrop(e) {
	if(access.indexOf("full") === -1 && access.indexOf("basic") === -1)return;
    const files = e.dataTransfer.files;
    if (files.length === 0) return;
    
    const formData = new FormData();
    for(const file of files) {formData.append('files[]', file);}
        
    const response = await fetch('./get_web.php?updatepdf=1&sn='+sn, {
        method: 'POST',
        body: formData
    }).then(response => {return response.text()}).then(data => {
		hint.textContent = `Upload success! ${files.length}files already upload`;
	    hint.style.display = 'block';
		setTimeout(() => {hint.style.display = 'none';}, 8000);
	});
    
}


function savestate(type,num,remove=false) {
	let url = './get_web.php?sn='+sn+'&type='+type+'&num='+num+'&user='+username+'&date='+backtime();
	if(remove)url+='&remove=1';
	fetch(url).then(response => {return response.text()}).then(data => {
        console.log(data);
		if(remove){
			let a = process[type];
			delete a[num];
			process[type]=a;
		}
		else{
			if(!(type in process))process[type]={};
		    process[type][num] = {"user":username,"date":backtime()};
		}
    });
}


const processdataset = await fetch('./get_web.php?sn='+sn+'&gettype=1&type=1').then(response => {return response.text()}).then(data => {
	try{
		data = data.replace(/#(?=\d)/g, "");
		localStorage.setItem('processdata',data);
		process = JSON.parse(data);
	}
	catch(e){process = {};}
});

function showchklist(){
	let chk = 0;
	if(5 in process)chk = process[5]['num'];
	sublist_contain.style.display="none";
	weld_map.style.display="none";
	check_list.style.display="block";
    triangle.style.display="block";
	triangle.style.top = (100+60*5)+"px";
	let str = parseInt(chk).toString(2);
	const a = document.getElementsByName('checklistbox');
	a.forEach((box, i) => {
		if(str[i]=='1')a[i].checked=true;
		else a[i].checked=false;
	});
}

function showweldmap(){
	let map='0,0,,';
	if(4 in process)map = process[4]['num'];
	sublist_contain.style.display="none";
	check_list.style.display="none";
    weld_map.style.display="block";
	triangle.style.display="block";
	triangle.style.top = (100+60*4)+"px";
	let str = map.split(",");
	const a = document.getElementsByName('weldmap_box');
	a.forEach((box, i) => {
		if(i<2){
			if(str[i]=='1')a[i].checked=true;
		    else a[i].checked=false;
		}
		else a[i].value=str[i];
	});
}

function showsublist(type){
	const sign = process[type];
	sign_sublist.innerHTML = "";
	check_list.style.display="none";
	weld_map.style.display="none";
	sublist_contain.style.display="block";
    triangle.style.display="block";
	triangle.style.top = (55+60*type)+"px";

	for(let i = 0; i < steelqty+1; i++) {
		let line = document.createElement("div");
		line.classList.add('panel-line');
		let a = document.createElement("div");
		a.textContent = i>0?i+'.':'';
    	a.classList.add('sublist-num');
		line.appendChild(a);

    	let b = document.createElement("div");
		let c = document.createElement("div");
		
    	b.classList.add('sublist_btn');
		c.classList.add('sign-state');
		c.classList.add('sign-text');
		
		if(typeof sign === "undefined" || !(i in sign)){
			b.textContent = i>0?'Sign':'All Sign';
			b.classList.add('incomplete');
			b.addEventListener('click', function() {
			    b.classList.remove('incomplete')
		        b.classList.add('complete');
			    savestate(type,i);
			    c.innerHTML = username+'<br>'+backtime(new Date());
            });
		}
		else{
			b.textContent = i>0?'Signed':'All Signed';
			b.classList.add('complete');
			
			if(i in sign){
				let d = process[type][i];
			    c.innerHTML = d['user']+'<br>'+backtime(d['date']);
			}
			b.addEventListener('click', function() {
			    b.classList.remove('complete')
		        b.classList.add('incomplete');
			    savestate(type,i,true);
				c.innerHTML ='';
            });
		}
		line.appendChild(b);
		line.appendChild(c);
		sign_sublist.appendChild(line);
	}
}

function backtime(a=''){
	let t = new Date();
	let b = '';
	if(a!=''){
		t=new Date(a);
	    b = t.getHours().toString().padStart(2,"0")+':'+t.getMinutes().toString().padStart(2,"0")+' ';
	    b = b+t.getDate()+'/'+(t.getMonth()+1)+'/'+t.getFullYear();
	}
	else{
		b = t.getFullYear()+'/'+(t.getMonth()+1).toString().padStart(2,"0")+'/'+t.getDate().toString().padStart(2,"0")+' ';
		b = b+t.getHours().toString().padStart(2,"0")+':'+t.getMinutes().toString().padStart(2,"0")+':'+t.getSeconds().toString().padStart(2,"0");
	}
	return b;
}

function click_sign_btn(a,b,i){
	if(a.classList.contains('incomplete') || a.classList.contains('complete')){
		let t = new Date();
		if(i<4 && a.classList.contains('incomplete')){
			t = username+'<br>'+backtime(t);
		}
		const removesign = access.indexOf("full")+access.indexOf("senior")+access.indexOf("remove_sign") !== -3;
		if(i==5)showchklist();
		else if(i==4)showweldmap();
		else{
			if(steelqty>1 && i<3)showsublist(i);
			else if(a.classList.contains('incomplete')){
				a.classList.remove('incomplete')
			    a.classList.add('complete');
				b.innerHTML=t;
				savestate(i,0);
			}
			else if(a.classList.contains('complete') && ((i<3 && removesign) || i==3)){
				a.classList.remove('complete')
			    a.classList.add('incomplete');
				b.innerHTML='';
				savestate(i,0,true);
			}
		}
	}
}
function show_sign_panel(){
	let n =sign_panel.children.length-1;
	for(let i=1;i<n;i++)sign_panel.removeChild(sign_panel.children[n-i]);
	let lines=['Fabricator','Welder','Welding Inspector','Workshop Manager','Welding Details','QA Checklist'];
	if(access.indexOf("full")+access.indexOf("senior")+access.indexOf("qalist") === -3){
		lines=['Fabricator','Welder','Welding Inspector','Workshop Manager'];
	}
	const arr = new Array("fabricator","welder","welding_inspector");
	let iscomplete = true; //有任意一个未完成则变false
    for(let i = 0; i < lines.length; i++) {
    	let line = document.createElement("div");
    	line.classList.add('panel-line');
    	let a = document.createElement("div");
		let b = document.createElement("div");
		a.textContent = lines[i];
		a.classList.add('sign-btn');
		b.classList.add('sign-state');
		
		let condition = ['full', 'basic', 'drawing_complete'];
		if(i<3)condition.push(arr[i]);
		else if(i==3)condition = ['full', 'senior', 'drawing_complete'];
		condition = condition.find(item => access.includes(item));
		if(steelqty>1){
			if(condition !==undefined && (i<3 || (i==3 && iscomplete)) || i>3){
				if(i in process){
					if(Object.keys(process[i]).length<steelqty && !(0 in process[i])){a.classList.add('incomplete');iscomplete = false;}
					else a.classList.add('complete');
				}
				else {a.classList.add('incomplete');iscomplete = false;}
				if(i>2){
					a.removeEventListener('click', click_sign_btn);
			        a.addEventListener('click', click_sign_btn.bind(this, a, b, i));
				}
				else a.addEventListener('click', showsublist.bind(this,i));
			}
			else{
				if(i in process){
					if(Object.keys(process[i]).length<steelqty && !(0 in process[i])){a.classList.add('disable_incomplete');iscomplete = false;}
					else a.classList.add('disable_complete')
				}
			    else {a.classList.add('disable_incomplete');iscomplete = false;}
			}
			if(i>2){
				if(i in process){
					let c = process[i];
					if(i==3 && 1 in process[i])c = process[i][1];
					if('date' in c)b.innerHTML = c['user']+'<br>'+backtime(c['date']);
				}
				b.classList.add('sign-text');
			}
			else{
				if(i in process){
				    if(0 in process[i])b.innerHTML = steelqty + '/'+ steelqty;
				    else b.innerHTML = Object.keys(process[i]).length + '/'+ steelqty;
			    }
			    else b.innerHTML = '0/'+ steelqty;
			}
		}
		else{
			if(condition !==undefined && (i<3 || (i==3 && iscomplete)) || i>3){
				if(i in process){
					if(0 in process[i]){
						a.classList.add('complete');
						let c = process[i][0];
				        b.innerHTML = c['user']+'<br>'+backtime(c['date']);
					}
					else if(i>3 && 'date' in process[i]){
						a.classList.add('complete');
						let c = process[i];
				        b.innerHTML = c['user']+'<br>'+backtime(c['date']);
					}
					else {a.classList.add('incomplete');iscomplete = false;}
				}
			    else {a.classList.add('incomplete');iscomplete = false;}
				a.removeEventListener('click', click_sign_btn);
			    a.addEventListener('click', click_sign_btn.bind(this, a, b, i));
			}
	    	else{
				if(i in process){
					if(0 in process[i]){
						a.classList.add('disable_complete');
						let c = process[i][0];
				        b.innerHTML = c['user']+'<br>'+backtime(c['date']);
					}
					else {a.classList.add('disable_incomplete');iscomplete = false;}
				}
			    else {a.classList.add('disable_incomplete');iscomplete = false;}
	    	}
			b.classList.add('sign-text');
		}
	    line.appendChild(a);
		line.appendChild(b);
		if(i==4)line.classList.add('btn_big_splace');
        sign_panel.insertBefore(line,miss_info);
    }
}
control_state();