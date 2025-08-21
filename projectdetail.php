<?php
if(!isset($_COOKIE['adminname'])){echo '<script language="javascript" type="text/javascript">window.location.href="login.php"</script>';exit();}

if(isset($_GET['jobid']))$url = './get_web.php?byid=1&getdgs='.$_GET['jobid'];
else if(isset($_GET['jobnum']))$url = './get_web.php?bynum=1&getdgs='.$_GET['jobnum'];
else exit();


?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="./js/qrcode.min.js"></script>
    <title>User Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        /* 主要内容区 */
        .container {
            max-width: 2000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .card-header {
            background: #f8f9fc;
            padding: 20px 30px;
            border-bottom: 1px solid #eaeef5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
		.project_info{
			display: flex;
			flex-direction: column;
		}
        
        .card-title {
            font-size: 20px;
            font-weight: 400;
            color: #2c3e50;
        }
        
        /* 表格样式 */
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        td {
            padding: 6px 5px;
            text-align: left;
        }
        
        th {
            padding: 16px 5px;
            text-align: left;
            background-color: #f8fafc;
            color: #5a6b8c;
            font-weight: 600;
            font-size: 15px;
        }
        tr {
            border-bottom: 1px solid #eaeef5;
        }
        tr:hover {
            background-color: #f8fafd;
			cursor: pointer;
        }
        .group-item {
            display: none;
        }
        
        .group-item.visible {
            display: table-row;
        }
        .status{
            width: 160px;
            height: 50px;
			display: flex;
			align-items: center;
            justify-content: center;
        }
		.complete{
			background-color:#70ED86;
		}
		.partcomplete{
			background-color:#FBFF70;
		}
		.incomplete{
			background-color:#FF9E9F;
		}
        .qrcode{
            position: fixed;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 3px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 100;
        }

        
        /* 响应式设计 */
        @media (max-width: 800px) {
            .action-cell {
                flex-direction: column;
            }
            
            th, td {
                padding: 12px 10px;
            }
        }
		@media (max-height: 840px) {
			.modal-content {
				height: 500px;
                overflow-y: scroll;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
				<div class="project_info">
                    <span class="card-title">Project Name</span>
					<span class="card-title">Project Number</span>
					<span class="card-title">Project Stage</span>
                    <span class="card-title">Total Assemblies</span>
					<span class="card-title">Total Weight</span>
                </div>
				<div class="project_info">
                    <span class="card-title">Not Started</span>
					<span class="card-title">Fabrication Complete</span>
					<span class="card-title">QA Complete</span>
					<span class="card-title">Painting Complete</span>
					<span class="card-title">Loading Complete</span>
                </div>
                
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Mark</th>
                            <th>Revision</th>
							<th>Quantity</th>
                            <th>Profile</th>
                            <th>Length</th>
                            <th>Width</th>
							<th>Height</th>
							<th>Weight</th>
							<th>&nbsp;   </th>
							<th>Fabricated</th>
                            <th>Welded</th>
							<th>QA Inspected</th>
                            <th>Workshop Manager</th>
                            <th>Painted</th>
							<th>Loaded</th>
                        </tr>
                    </thead>
                    <tbody id="jobList">
                        <!-- 用户数据将通过JavaScript动态加载 -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        let DGs = [];
		let info = [];
        let expandedGroups = {};
		
        function renderUserList() {
            jobList.innerHTML = '';
			const summary = {'Mark':'Summary','Revision':'','QTY':0,'Profile':'','Length':0,'Width':0,'Height':0,'Weight':0,'cap':' &nbsp; ','fabricate':0,'weld':0,'qa':0,'manager':0,'paint':0,'load':0}
            DGs.forEach(job => {
                if (!expandedGroups[job.Mark]) expandedGroups[job.Mark] = false;
				const process = {fabricate:0,weld:0,qa:0,manager:0,paint:0,load:0};
                const qty = parseInt(job.QTY);
                
                let signname = {};
                let data='';
				try {
					data = job.Process.replace(/#(?=\d)/g, "");
					if(data !==''){
						data = JSON.parse(data);
					    Object.keys(process).forEach((item,i) =>{
                            process[item]=0;
						    if(i in data){
                                if(qty===1){
                                    if(Object.keys(data[i]).length>0){
                                        process[item]=qty;
                                        Object.keys(data[i]).forEach(j =>{signname[item] = `${data[i][j].user}<br>${backtime(data[i][j].date)}`;});
                                    }
                                }
                                else{
                                    if(0 in data[i]){
                                        process[item]=qty;
                                        signname[item] = `${data[i][0].user}<br>${backtime(data[i][0].date)}`;
                                    }
							        else if(Object.keys(data[i]).length>0) {
                                        process[item]=Object.keys(data[i]).length;
                                        signname[item]=`${process[item]}x Completed`;
                                    }
                                }
						    }
					    });
					}
				}catch (error) {
                    console.error('捕获到错误:', error.message);
                }
                const row = document.createElement('tr');

				let rowstr='';
				['Mark','Revision','QTY','Profile','Length','Width','Height','Weight'].forEach(i =>{rowstr+=`<td>${job[i]}</td>`;});
				rowstr+='<td> &nbsp; </td>';
				Object.keys(process).forEach(i =>{
					if(process[i]===0){
						rowstr += `<td><div class="status incomplete">Incomplete</div></td>`;
					}
                    else if(qty===1){
						rowstr += `<td><div class="status complete">${signname[i]}</div></td>`;
					}
                    else if(qty===process[i]){
						rowstr += `<td><div class="status complete">Completed</div></td>`;
					}
					else{
						rowstr += `<td><div class="status partcomplete">${signname[i]}</div></td>`;
					}
					summary[i]+=process[i];
				});
				row.innerHTML = rowstr;
                
				summary.QTY += parseInt(job.QTY);
				summary.Weight += parseFloat(job.Weight)*parseInt(job.QTY);
				['Length','Width','Height'].forEach(i =>{summary[i]=Math.max(job[i],summary[i])});
				
                const url = window.location.protocol +'//'+window.location.host+'?sn='+job.sn;

                let hoverTimeout;
                let qrcodeDiv;
                row.addEventListener('mouseenter', (e) => {
                    hoverTimeout = setTimeout(() => {
                        qrcodeDiv = document.createElement('div');
                        qrcodeDiv.classList.add('qrcode');
                        QRCode.toDataURL(url, { 
                            width: 130, 
                            height: 130,
                            margin: 2,
                            errorCorrectionLevel: 'L'
                        }, (err, url) => {
                            if (err) {
                                console.error('生成二维码失败', err);
                                return;
                            }
                            const img = document.createElement('img');
                            img.src = url;
                            qrcodeDiv.appendChild(img);
                        });
                        document.body.appendChild(qrcodeDiv);
                        const rect = e.target.getBoundingClientRect();
                        qrcodeDiv.style.left = (rect.left - 140) + 'px';
                        qrcodeDiv.style.top = (rect.top - 30) + 'px';
                    }, 1000);
                });
                
                row.addEventListener('mouseleave', () => {
                    clearTimeout(hoverTimeout);
                    if (qrcodeDiv) {
                        qrcodeDiv.remove();
                        qrcodeDiv = null;
                    }
                });
                
                if (qty > 1) {
                    row.dataset.group = job.Mark;
				    row.addEventListener('click', toggleGroup);
                }
                else{
                    row.addEventListener('click', () => {window.open(url, '_blank');});
                }
                jobList.appendChild(row);

                for (let i = 1; i <= qty && qty > 1; i++) {
                    const row = document.createElement('tr');
					row.className = `group-item ${expandedGroups[job.Mark] ? 'visible' : ''}`;
					row.dataset.group = job.Mark;

                    let rowstr=`<td colspan="3"> &nbsp; &nbsp; ${job.Mark}</td>`;
				    ['Profile','Length','Width','Height','Weight'].forEach(j =>{rowstr+=`<td>${job[j]}</td>`;});
                    rowstr+='<td> &nbsp; </td>';

                    Object.keys(process).forEach((item,k) =>{
                        let tdstr=`<td><div class="status incomplete">Incomplete</div></td>`;
                        if(data!='' && k in data){
                            if(i in data[k])tdstr=`<td><div class="status complete">${data[k][i].user}<br>${backtime(data[k][i].date)}</div></td>`;
                            else if(0 in data[k])tdstr=`<td><div class="status complete">${data[k][0].user}<br>${backtime(data[k][0].date)}</div></td>`;
                        }
                        rowstr += tdstr;
					});
					row.innerHTML = rowstr;
                    row.addEventListener('click', () => {window.open(url, '_blank');});
                    jobList.appendChild(row);
                }
            });
			
			const row = document.createElement('tr');
			let str='';
			Object.keys(summary).forEach((item,i) =>{
				if(i>3 && i<7)str+=`<td>${summary[item]}mm<br>(max)</td>`;
				else if(i==2)str+=`<td>${summary[item]}</td>`;
				else if(i==7)str+=`<td>${summary[item].toFixed(1)}Kg</td>`;
				else str+=`<td>${summary[item]}</td>`;
			});
			row.innerHTML = str;
			jobList.appendChild(row);

			const a = ['Name','Number','Stage','qty','weight']
			const b={6:'fabricate',7:'qa',8:'paint',9:'load'};
			document.querySelectorAll('.card-title').forEach((title,i) => {
				if(i<5)title.innerHTML += ' : ' + info[a[i]];
				else if(i==5)title.innerHTML += ' : ' + (info['qty']-Math.max(summary.fabricate,summary.weld));
				else title.innerHTML += ' : ' + summary[b[i]];
            });
        }

        function toggleGroup(event) {
            const mark = event.currentTarget.dataset.group;
            expandedGroups[mark] = !expandedGroups[mark];
            document.querySelectorAll(`tr.group-item[data-group="${mark}"]`).forEach(row => {
                row.classList.toggle('visible', expandedGroups[mark]);
            });
        }

        document.addEventListener('DOMContentLoaded', () =>{
	        fetch("<?php echo $url?>").then(response => {return response.text()}).then(data => {
				DGs = JSON.parse(data);
				info = DGs.pop();
			    renderUserList();
            });
		});
        function backtime(a){
	        let t=new Date(a);
	        b = t.getHours().toString().padStart(2,"0")+':'+t.getMinutes().toString().padStart(2,"0")+' ';
	        b = b+t.getDate()+'/'+(t.getMonth()+1)+'/'+t.getFullYear();
            return b;
	    }
    </script>
</body>
</html>