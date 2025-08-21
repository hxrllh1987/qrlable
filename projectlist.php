<?php
if(!isset($_COOKIE['adminname'])){echo '<script language="javascript" type="text/javascript">window.location.href="login.php"</script>';exit();}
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
            max-width: 1500px;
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
            padding: 20px 20px;
            border-bottom: 1px solid #eaeef5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-title {
            font-size: 22px;
            font-weight: 600;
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
		.Detail-btn{
			background: linear-gradient(to right, #1cbf55, #08a43f);
		}
		.delete-btn{
			background: linear-gradient(to right, #e74c3c, #c0392b);
		}
		.extend-btn {
            background: rgba(231,69,19,1);
        }
        
        .download-btn {
            background: white;
            color: #333;
            border: 1px solid #ddd;
        }
        
        .download-btn:hover {
            background: #f8f9fa;
            border-color: #adb5bd;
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
            padding: 16px 20px;
            text-align: left;
        }
        th {
            background-color: #f8fafc;
            color: #5a6b8c;
            font-weight: 600;
            font-size: 18px;
        }
        tr {
            border-bottom: 1px solid #eaeef5;
        }
        tr:hover {
            background-color: #f8fafd;
        }
		.group-header{
			background-color:#ccc;
		}
		.group-header:hover{
			background-color:#aaa;
		}
		.group-item {
            display: none;
        }
        
        .group-item.visible {
            display: table-row;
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

        
        /* 响应式设计 */
        @media (max-width: 800px) {
            .action-cell {
                flex-direction: column;
            }
            
            .btn-sm {
                width: 100%;
            }
            
            th, td {
                padding: 12px 15px;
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
                <h1 class="card-title">Project List</h1>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Project#</th>
                            <th>Project Name</th>
							<th>Total Stages</th>
                            <th>Download</th>
                            <th>List Functions</th>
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
        let Jobs = [];
        let curid=0; //当前正在打开的工程的id
        let expandedGroups = {};
		
        // 渲染用户列表
        function renderUserList() {
            jobList.innerHTML = '';
			const groups = {};
            Jobs.forEach(job => {
                if (!groups[job.Number]) groups[job.Number] = [];
                groups[job.Number].push(job);
				if (!expandedGroups[job.Number]) expandedGroups[job.Number] = false;
            });
                
            Object.keys(groups).sort().forEach(i => {
                const groupjobs = groups[i];
                const groupRow = document.createElement('tr');
                groupRow.className = `group-header ${expandedGroups[i] ? 'expanded' : ''}`;
                groupRow.dataset.group = i;
                groupRow.innerHTML = `
                    <td>${i}</td>
                    <td>${groupjobs[0].Name}</td>
                    <td>${groupjobs.length} Stages</td>
                    <td>
                        <button class="btn btn-sm download-btn" data-id="${i}" data-type="layout">
                            Layout
                        </button>
                    </td>
                    <td class="action-cell">
                        <button class="btn btn-sm Detail-btn" data-num="${i}">
                            <img src="./img/setting.png" width="15" height="15"> &nbsp; Detail
                        </button>
                        <button class="btn btn-sm delete-btn" data-num="${i}">
                            <img src="./img/delete.png" width="15" height="15"> &nbsp; Delete
                        </button>
                        <button class="btn btn-sm extend-btn" data-num="${i}">
                            ${expandedGroups[i] ? 'Collapse' : 'Extend'}
                        </button>
                    </td>
                `;
                jobList.appendChild(groupRow);
                    
                // 组内用户行
                groupjobs.forEach(job => {
                    const row = document.createElement('tr');
					row.className = `group-item ${expandedGroups[i] ? 'visible' : ''}`;
					row.dataset.group = i;
                    row.innerHTML = `
                        <td> &nbsp; &nbsp; ${job.Number}</td>
                        <td>${job.Name}</td>
                        <td>${job.Stage}</td>
                        <td class="action-cell">
                            <button class="btn btn-sm download-btn" data-id="${job.id}" data-type="stickers">
                                Stickers
                            </button>
                            <button class="btn btn-sm download-btn" data-id="${job.id}" data-type="missing">
                                Missing list
                            </button>
                            <button class="btn btn-sm download-btn" data-id="${job.id}" data-type="status">
                                Status list
                            </button>
                        </td>
                        <td class="action-cell">
                            <button class="btn btn-sm Detail-btn" data-id="${job.id}">
                                <img src="./img/setting.png" width="15" height="15"> &nbsp; Detail
                            </button>
                            <button class="btn btn-sm delete-btn" data-id="${job.id}">
                                <img src="./img/delete.png" width="15" height="15"> &nbsp; Delete
                            </button>
                        </td>
                    `;
                    jobList.appendChild(row);
                });
            });
                
                // 添加分组展开/折叠事件
            document.querySelectorAll('.group-header').forEach(header => {
				header.addEventListener('click', toggleGroup);
			});

            document.querySelectorAll('.Detail-btn').forEach(btn => {
                btn.addEventListener('click', Detail_job);
            });
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', deletejob);
            });
            document.querySelectorAll('.download-btn').forEach(btn => {
                btn.addEventListener('click', downloadFunction);
            });
        }
		
		function toggleGroup(event) {
            const header = event.currentTarget;
            const jobnum = header.dataset.group;
            
            expandedGroups[jobnum] = !expandedGroups[jobnum];
            
            // 更新组内所有行的显示状态
            document.querySelectorAll(`tr.group-item[data-group="${jobnum}"]`).forEach(row => {
                row.classList.toggle('visible', expandedGroups[jobnum]);
            });
            
            // 更新按钮文本
            const button = header.querySelector('.extend-btn');
            if (button) {
                button.innerHTML = `${expandedGroups[jobnum] ? 'Collapse' : 'Extend'}`;
            }
        }
		
		function getwebjob(){
	        let url = './get_web.php?getjobs=1'
	        fetch(url).then(response => {return response.text()}).then(data => {
				Jobs = JSON.parse(data);
				renderUserList();
            });
        }

        function Detail_job(event){
			event.stopPropagation();
			if (typeof event.target.dataset.id === "undefined") {
				window.location.href = './projectdetail.php?jobnum='+event.target.dataset.num;
			}
			else window.location.href = './projectdetail.php?jobid='+event.target.dataset.id;
		}
        function deletejob(event) {
			event.stopPropagation();
            const jobId = event.target.dataset.id;
            const job = Jobs.find(u => u.id == jobId);
            
            if (job && confirm(`Double confirm you want to permanently delete Project ${job.Name}? This action is irreversible!`)) {
	            fetch('./get_web.php?deljob='+jobId).then(response => {return response.text()}).then(data => {
				    const index = Jobs.findIndex(u => u.id == jobId);
                    Jobs.splice(index, 1);
                    renderUserList();
                    alert(`Project deleted`);
                });
            }
        }

        function downloadFunction(event) {
            event.stopPropagation();
            const jobId = event.target.dataset.id;
            const downloadType = event.target.dataset.type;
            const job = Jobs.find(u => downloadType === 'layout'?u.Number == jobId:u.id == jobId);
            let downloadUrl = '';

            if (job) {
                switch(downloadType) {
                    case 'layout':
                        downloadUrl = `./get_web.php?getlayout=${job.Number}-${job.Name}`;
                        download(downloadUrl);
                        break;
                    case 'stickers':
                        downloadUrl = `./get_web.php?jobname=${job.Number}-${job.Name}&getsticker=${job.Stage}`;
                        download(downloadUrl);
                        break;
                    case 'missing':
                        downloadMissingList(job);
                        break;
                    case 'status':
                        downloadStatusList(job);
                        break;
                }
            }
        }

        function download(downloadUrl) {
            fetch(downloadUrl)
                .then(response => response.text())
                .then(fileUrl => {
                    if (!fileUrl) {
                        alert('File not found or download failed.');
                        return;
                    }
                    // 创建隐藏的下载链接
                    const link = document.createElement('a');
                    link.href = fileUrl;
                    link.download = ''; // 使用服务器提供的文件名
                    link.style.display = 'none';
                    
                    // 添加到页面并触发下载
                    document.body.appendChild(link);
                    link.click();
                    
                    // 清理
                    document.body.removeChild(link);
                })
                .catch(error => {
                    console.error('Download failed:', error);
                });
        }
        function downloadMissingList(job) {
            console.log(`Downloading missing list for Job Name: ${job.Name}, Job Number: ${job.Number},Job Stage: ${job.Stage}`);
        }

        function downloadStatusList(job) {
            console.log(`Downloading status list for Job Name: ${job.Name}, Job Number: ${job.Number},Job Stage: ${job.Stage}`);
        }

        // 初始化页面
        document.addEventListener('DOMContentLoaded', getwebjob);
    </script>
</body>
</html>