<?php
if(!isset($_GET['sn']))exit;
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
color: white;
background-color: black;
}
#Modify{
		width: 120px;
		height: 40px;
		font-size: 22px;
		font-weight: 500;
}
	#header{
		width: 100%;
		height: 60px;
		display: flex;
		align-items: center;
        justify-content: center;
	}
#member_sel{
	height: 30px;
	width: 250px;
	font-size: 22px;
}
table{font-size: 25px;}
.packed{
	height: 25px;
	width: 50px;
	font-size: 22px;
}
.incomplete{
	background-color:#FB5A5D;
}
.complete{
	background-color:#70FF7C;
}
.shownum{
		display: flex;
		align-items: center;
        justify-content: center;
}
.addnum{
	background-color: aqua;
	height: 30px;
	width: 30px;
	margin-left: 10px;
	clip-path: polygon(0 35%, 35% 35%, 35% 0, 65% 0, 65% 35%, 100% 35%, 100% 65%, 65% 65%, 65% 100%, 35% 100%, 35% 65%, 0 65%);
}
@media (max-width: 620px) {
	#contentFrame {width: 100%;}
	table{font-size: 16px;}
}
</style>
</head>  
	<div id="header"><select id="member_sel"></select></div>
	<table width="600" border="0" align="center" id="contentFrame">
		<tbody id="partlist"></tbody>
    </table>
	<script>
		let username='';
		let allparts=[];
		let packnum={};
		let partnum=[];
		let savenote='';
		let process={};
		let curmember = 0;
		let partqty = 0;
		let access = 0;
		let sn='';
		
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
				if(deltaX < 0)parent.postMessage('pdf', '*');
				else if(deltaX > 0)parent.postMessage('detail', '*');
			}
		});
		function backtime(){
	        let t = new Date();
		    b = t.getHours().toString().padStart(2,"0")+':'+t.getMinutes().toString().padStart(2,"0")+' ';
			b = b+t.getDate().toString().padStart(2,"0")+'/'+(t.getMonth()+1).toString().padStart(2,"0")+'/'+t.getFullYear();
			return b;
	    }
		function getpartlist(){
			let cookieArr = document.cookie.split(";");
			for(let i = 0; i < cookieArr.length; i++) {
				let cookiePair = cookieArr[i].split("=");
                if(cookiePair[0].trim()=='username')username=cookiePair[1].trim();
                else if(cookiePair[0].trim()=='access')access=cookiePair[1].trim();
                else if(cookiePair[0].trim()=='qty')partqty=parseInt(cookiePair[1].trim());
            }
			if(access!==0){
				if(access.indexOf("full")+access.indexOf("senior")+access.indexOf("basic")+access.indexOf("partlist") === -4)access=1;
				else access=2
			}
			let params = new URLSearchParams(window.location.search);
	        sn = params.get('sn');
			let url = './get_web.php?sn='+sn+'&partlist=1';
	        fetch(url).then(response => {return response.text()}).then(data => {
				data = data.replace(/#(?=\d)/g, "");
		        data = JSON.parse(data);
				allparts = data['Parts'].split(/\r?\n/);
				if(data['Process']!==''){
					data = JSON.parse(data['Process']);
					if(6 in data)process = data[6];
				}
				updatenote();
			    renderPartList();
			});

		    if(access>0 && partqty>1)dealsel();
			else header.style.display="none";
			
        }
		
		function dealsel(){ //处理顶头的selecti
			for(let i=0;i<partqty+1;i++){
				let opt = document.createElement("option");
                opt.innerHTML = i==0?"Apply for all members":i;
			    //opt.classList.add('incomplete');
                member_sel.appendChild(opt);
			}
			member_sel.addEventListener('change', ()=>{
				curmember = member_sel.selectedIndex;
				updatenote();
				renderPartList();
			});
		}
		function updatenote(){
			if(curmember in process){
				let kk = process[curmember];
				let pack = kk["pack"];
				packnum[curmember] = pack.split(',');
				savenote= "Saved by  " + kk['user'] +"<br>" + kk['date'];
			}
			else {
				packnum[curmember]=[];
				savenote='';
			}
		}
		function renderPartList() {
            partlist.innerHTML = '';
			
			const row = document.createElement('tr');
			let header ='';
			if(access>0)header = '<th>Packed</th>';
			row.innerHTML = header + `<th>Mark</th><th>Qty</th><th>Profile</th><th>Length</th>`;
			partlist.appendChild(row);
			partnum=[];
			
            allparts.forEach((part,index) => {
                const row = document.createElement('tr');
				row.style.textAlign = 'center';
				row.style.height = '40px';
				if(!(index in packnum[curmember]))packnum[curmember][index]='';
				if(access>0){
					const ceil = document.createElement('td');
					ceil.innerHTML = `<div class="shownum">
                        <input type="text" class="packed" data-id="${index}" value="${packnum[curmember][index]}">
                        <div class="addnum" data-id="${index}"></div></div>`;
					row.appendChild(ceil);
				}

				part = part.split(',');
				part.forEach((item,i) => {
					const ceil = document.createElement('td');
					ceil.innerHTML = item;
					if(i==1)partnum[index]=parseInt(item);
					row.appendChild(ceil);
				});
                partlist.appendChild(row);
            });
			if(access>0){
				const row = document.createElement('tr');
				row.style.textAlign = 'center';
				row.style.height = '60px';
				row.innerHTML = `<td colspan="5"><div id="note"></div></td>`;
			    partlist.appendChild(row);
				note.innerHTML=savenote;
			}
			if(access>1){
				const row = document.createElement('tr');
				row.style.textAlign = 'center';
				row.style.height = '60px';
				row.innerHTML = `<td colspan="5"><input type="button" value="Save" id="Modify"></td>`;
			    partlist.appendChild(row);
				document.getElementById("Modify").addEventListener('click', save);
			}
            document.querySelectorAll('.packed').forEach((btn,id) => {
				input_color(btn,id);
                btn.addEventListener('change', change_pack);
            });
			document.querySelectorAll('.addnum').forEach(btn => {
                btn.addEventListener('click', add_pack);
            });
        }
	    function add_pack(event){
			const id = event.target.dataset.id;
			const packboxes = document.querySelectorAll('.packed');
			if(!isNaN(parseInt(packboxes[id].value)))packboxes[id].value = parseInt(packboxes[id].value)+1;
			else packboxes[id].value = 1;
			input_color(packboxes[id],id);
		}
		function change_pack(event){
			const id = event.target.dataset.id;
			const packboxes = document.querySelectorAll('.packed');
			input_color(packboxes[id],id);
		}
		function input_color(packbox,id){ //更新pack输入框的颜色
			if(isNaN(parseInt(packbox.value))){
				packbox.value='';
				packbox.classList.remove('complete');
				packbox.classList.remove('incomplete');
				return;
			}
			packbox.value = Math.max(0,Math.min(parseInt(packbox.value),partnum[id]));
			if(packbox.value==partnum[id]){
				packbox.classList.remove('incomplete');
				packbox.classList.add('complete');
			}
			else if(packbox.value<partnum[id] && packbox.value>=0){
				packbox.classList.remove('complete');
				packbox.classList.add('incomplete');
			}
			else if(packbox.value<0){
				packbox.value='';
				packbox.classList.remove('complete');
				packbox.classList.remove('incomplete');
			}
		}

	    function save(){
			const packboxes = document.querySelectorAll('.packed');
			let b=[];
	        packboxes.forEach(box => {b.push(box.value);});
	        const pack = b.join(",");
			let url = './get_web.php?sn='+sn+'&type=6&num='+curmember+'&pack='+pack+'&date='+backtime()+'&user=' +username;
	        fetch(url).then(response => {return response.text()}).then(data => {
				note.innerHTML='Current state saved.';
				setTimeout(() => {note.innerHTML='Saved by '+username+'<br>'+backtime();}, 3000);
				url = './get_web.php?sn='+sn+'&type=6&gettype=1';
				fetch(url).then(response => {return response.text()}).then(data => {
					data = data.replace(/#(?=\d)/g, "");
		            data = JSON.parse(data);
					process = data[6];
				});
            });
		}

		document.addEventListener('DOMContentLoaded', getpartlist);
	</script>
</body>
</html>