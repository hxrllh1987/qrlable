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
            max-width: 1800px;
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
        
        /* 按钮样式 */
        .btn {
			font-size: 18px;
            padding: 10px 20px;
            border-radius: 8px;
			color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
		
		.btn-sm {
            padding: 6px 12px;
			margin: 5px;
            font-size: 16px;
        }
		.delete-btn{
			background: linear-gradient(to right, #e74c3c, #c0392b);
		}
        
        /* 表格样式 */
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 16px 15px;
            text-align: left;
        }
        
        th {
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
        
        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status.Active {
            background-color: #e3f2ed;
            color: #27ae60;
        }
        
        .status.Frozen {
            background-color: #fdecea;
            color: #e74c3c;
        }
		.complete{
			display: flex;
			align-items: center;
            justify-content: center;
			width: 110px;
			height: 25px;
			background-color:#70ED86;
		}
		.partcomplete{
			display: flex;
			align-items: center;
            justify-content: center;
			width: 110px;
			height: 25px;
			background-color:#FBFF70;
		}
		.incomplete{
			display: flex;
			align-items: center;
            justify-content: center;
			width: 110px;
			height: 25px;
			background-color:#FF9E9F;
		}

        
        /* 响应式设计 */
        @media (max-width: 800px) {
            .action-cell {
                flex-direction: column;
            }
            
            .btn-sm {
                width: 100%;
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
		
        function renderUserList() {
            jobList.innerHTML = '';
			const summary = {'Mark':'Summary','Revision':'','QTY':0,'Length':0,'Width':0,'Height':0,'Weight':0,'cap':' &nbsp; ','fabricate':0,'weld':0,'qa':0,'manager':0,'paint':0,'load':0}
            DGs.forEach(job => {
				const process = {fabricate:0,weld:0,qa:0,manager:0,paint:0,load:0};
				try {
					let data = job.Process.replace(/#(?=\d)/g, "");
					if(data !==''){
						data = JSON.parse(data);
					    Object.keys(process).forEach((item,i) =>{
						    if(i in data){
							    if(0 in data[i])process[item]=parseInt(job.QTY);
							    else process[item]=Object.keys(data[i]).length;
						    }
					    });
					}
				}catch (error) {
                     console.error('捕获到错误:', error.message);
                }
                const row = document.createElement('tr');
				let rowstr='';
				['Mark','Revision','QTY','Length','Width','Height','Weight'].forEach(i =>{rowstr+=`<td>${job[i]}</td>`;});
				rowstr+='<td> &nbsp; </td>';
				Object.keys(process).forEach(i =>{
					if(parseInt(job.QTY)===process[i]){
						rowstr += `<td><div class="complete">Completed</div></td>`;
					}
					else if(process[i]===0){
						rowstr += `<td><div class="incomplete">Incomplete</div></td>`;
					}
					else{
						rowstr += `<td><div class="partcomplete">${process[i]}x Completed</div></td>`;
					}
					summary[i]+=process[i];
				});
				row.innerHTML = rowstr;
                
				summary.QTY += parseInt(job.QTY);
				summary.Weight += parseFloat(job.Weight)*parseInt(job.QTY);
				['Length','Width','Height'].forEach(i =>{summary[i]=Math.max(job[i],summary[i])});
				
				row.addEventListener('click', () => {
					window.open(window.location.protocol +'//'+window.location.host+'?sn='+job.sn, '_blank');
				});
                jobList.appendChild(row);
            });
			
			const row = document.createElement('tr');
			let str='';
			Object.keys(summary).forEach((item,i) =>{
				if(i>2 && i<6)str+=`<td>${summary[item]}mm<br>(max)</td>`;
				else if(i==2)str+=`<td>${summary[item]}</td>`;
				else if(i==6)str+=`<td>${summary[item].toFixed(1)}Kg</td>`;
				else str+=`<td>${summary[item]}</td>`;
			});
			row.innerHTML = str;
			jobList.appendChild(row);
			
            
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', deletejob);
            });
			const a = ['Name','Number','Stage','qty','weight']
			const b={6:'fabricate',7:'qa',8:'paint',9:'load'};
			document.querySelectorAll('.card-title').forEach((title,i) => {
				if(i<5)title.innerHTML += ' : ' + info[a[i]];
				else if(i==5)title.innerHTML += ' : ' + (info['qty']-Math.max(summary.fabricate,summary.weld));
				else title.innerHTML += ' : ' + summary[b[i]];
            });
        }

        document.addEventListener('DOMContentLoaded', () =>{
	        fetch("<?php echo $url?>").then(response => {return response.text()}).then(data => {
				DGs = JSON.parse(data);
				info = DGs.pop();
			    renderUserList();
            });
		});
    </script>
</body>
</html>