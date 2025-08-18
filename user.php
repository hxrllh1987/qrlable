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
            max-width: 1400px;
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
		.edit-btn{
			background: linear-gradient(to right, #1cbf55, #08a43f);
		}
		.freeze-btn{
			background: linear-gradient(to right, #1ba4ad, #038b93);
		}
		.delete-btn{
			background: linear-gradient(to right, #e74c3c, #c0392b);
		}
        .btn-primary {
            background: linear-gradient(to right, #4a6fc9, #3a56b0);
        }
        .btn-primary:hover {
            background: linear-gradient(to right, #3a56b0, #2c438f);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(58, 86, 176, 0.3);
        }
		.btn-cancel {
            background:#AAA;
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
            font-size: 15px;
        }
        tr {
            border-bottom: 1px solid #eaeef5;
        }
        tr:hover {
            background-color: #f8fafd;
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

        
        /* 模态框样式 */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background: white;
            width: 500px;
            max-width: 90%;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .modal-header {
            background: #E74513;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        #modal-title {
            font-size: 20px;
            font-weight: 600;
        }
        
        .close {
            font-size: 24px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .close:hover {
            transform: rotate(90deg);
        }
        
        .modal-body {
            padding: 15px;
        }
        
        .form-group {
            margin-top: 12px;
			display: flex;
			align-items: center;
            justify-content: space-between;
        }
        
        .form-group label {
            display: block;
            margin-top: 8px;
            font-weight: 500;
            color: #4a5568;
        }
        
        .form-control {
            width: 340px;
            padding: 8px 5px;
            border: 1px solid #d1d9e6;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: #4a6fc9;
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 111, 201, 0.1);
        }

        .permissions-group {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        
        .permission-item {
            margin-top: 12px;
			font-size: 14px;
            display: flex;
            align-items: center;
        }
		.sign-item{
			width: 328px;
			display: flex;
			flex-direction: column;
            align-items: left;
		}
        .permission-item input {
            margin-right: 10px;
            width: 18px;
            height: 18px;
        }
		.sub-permission-item {
			margin-top: 6px;
        }
        .sub-permission-item input {
			margin-left: 30px;
        }
        .modal-footer {
            padding: 20px;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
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
                <h2 class="card-title">User Management</h2>
                <button id="addUserBtn" class="btn btn-primary">Add New User</button>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
							<th>Initials</th>
                            <th>Access</th>
                            <th>Status</th>
                            <th>Last login</th>
                            <th>operation</th>
                        </tr>
                    </thead>
                    <tbody id="userList">
                        <!-- 用户数据将通过JavaScript动态加载 -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 添加用户模态框 -->
    <div id="add-user-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Add New User</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <form id="add-user-form">
                    <div class="form-group">
                        <label for="username">User Name</label>
                        <input type="text" id="username" class="form-control">
                    </div>
					<div class="form-group">
                        <label for="pw">Password</label>
                        <input type="text" id="pw" class="form-control" value="123456">
                    </div>
                    <div class="form-group">
                        <label for="position">Role Name</label>
                        <input type="text" id="position" class="form-control">
                    </div>
					<div class="form-group">
                        <label for="initials">Initials</label>
                        <input type="text" id="initials" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Access Setting</label>
                        <div class="permissions-group">
                            <div class="permission-item">
                                <input type="checkbox" id="full" name="permission">Full Access
                            </div>
                            <div class="permission-item">
                                <input type="checkbox" id="Senior" name="permission">Senior Access
                            </div>
							<div class="permission-item sub-permission-item">
								<input type="checkbox" id="remove_markup" name="permission">Remove markup from other ussr
							</div>
							<div class="permission-item sub-permission-item">
								<input type="checkbox" id="remove_sign" name="permission">Remove signature from other ussr
							</div>
							<div class="permission-item sub-permission-item">
								<input type="checkbox" id="qalist" name="permission">Edit QA Checklist and/or Welding Details
							</div>
							<div class="permission-item sub-permission-item">
								<input type="checkbox" id="drawing_complete" name="permission">Drawing completed final Sign-Off
							</div>
                            <div class="permission-item">
                                <input type="checkbox" id="Basic" name="permission">Basic Access
                            </div>
							<div class="permission-item sub-permission-item">
								<input type="checkbox" id="partlist" name="permission">Part list Sign-Off
							</div>
							<div class="permission-item sub-permission-item">
								<input type="checkbox" id="markup" name="permission">Create drawing mark-ups
							</div>
							<div class="permission-item sub-permission-item">
								<input type="checkbox" id="fabricator" name="permission">Sign as Fabricator
							</div>
							<div class="permission-item sub-permission-item">
								<input type="checkbox" id="welder" name="permission">Sign as Welder
							</div>
							<div class="permission-item sub-permission-item">
								<input type="checkbox" id="welding_inspector" name="permission">Sign as Welding Inspector
							</div>

                        </div>
                    </div>
					<div class="form-group">
                        <label>Signature image (Optional)</label>
                        <input type="file" id="signature" multiple accept=".png" style="margin-top: 12px">
					</div>
                </form>
            </div>
            <div class="modal-footer">
                <button id="cancelBtn" class="btn btn-cancel">Cancel</button>
                <button id="submitBtn" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </div>

    <script>
        // 模拟从服务器获取的用户数据
        let Users = [];
        let curid=0; //当前正在打开的用户的id
        // DOM元素
        const modal = document.getElementById('add-user-modal');
        const closeBtn = document.querySelector('.close');
		const checkboxes = document.getElementsByName("permission");
		var arr=new Array(0,1,6);
		arr.forEach(j =>{
			checkboxes[j].addEventListener('change',()=> {
			  for(let i =j+1;i<(j==1?6:checkboxes.length);i++){
				if (checkboxes[j].checked) {
					checkboxes[i].checked = true;
					checkboxes[i].disabled = true;
				}
				else{
					checkboxes[i].checked = false;
					checkboxes[i].disabled = false;
				}
			  }
            });
		});
		
        function backtime(a){
			a=a.replace(/#(?=\d)/g, "");
		    t=new Date(a);
	        b = t.getDate().toString().padStart(2,"0")+'-'+(t.getMonth()+1).toString().padStart(2,"0")+'-'+t.getFullYear();
	        return b;
		}

        function renderUserList() {
            userList.innerHTML = '';
            Users.forEach(user => {
                const row = document.createElement('tr');
				const status = user.status === "1" ? 'Active' : 'Frozen';
				let access = user.access.split(",").join('<br>');
                row.innerHTML = `
                    <td>${user.name}</td>
                    <td>${user.identity}</td>
                    <td>${user.initials}</td>
                    <td>${user.access==''?'NULL':access}</td>
                    <td><span class="status ${status}">${status}</span></td>
                    <td>${user.lastlogin==null?'Never Login':backtime(user.lastlogin)}</td>`;
				if(user.identity=="DIRECTOR" || user.identity=='Director')row.innerHTML += `
                    <td class="action-cell">
                        <button class="btn btn-sm edit-btn" data-id="${user.id}">
                            <img src="./img/setting.png" width="15" height="15"> &nbsp; Edit
                        </button>
		            </td>
                `;
				else row.innerHTML += `
                    <td class="action-cell">
                        <button class="btn btn-sm edit-btn" data-id="${user.id}">
                            <img src="./img/setting.png" width="15" height="15"> &nbsp; Edit
                        </button>
                        <button class="btn btn-sm freeze-btn" data-id="${user.id}">
                            <img src="./img/freeze.png" width="15" height="15"> &nbsp; Freeze
                        </button>
                        <button class="btn btn-sm delete-btn" data-id="${user.id}">
                            <img src="./img/delete.png" width="15" height="15"> &nbsp; Delete
                        </button>
                    </td>
                `;
                userList.appendChild(row);
            });
            
            // 添加事件监听器
            document.querySelectorAll('.edit-btn').forEach(btn => {
                btn.addEventListener('click', edit_user);
            });
            
            document.querySelectorAll('.freeze-btn').forEach(btn => {
                btn.addEventListener('click', toggleFreezeUser);
            });
            
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', deleteUser);
            });
        }
		
		function getwebuser(){
	        let url = './get_web.php?getusers=1'
	        fetch(url).then(response => {return response.text()}).then(data => {
				Users = JSON.parse(data);
				Users.sort(function (A, B) {
					if(A.identity.includes("Director") && !B.identity.includes("Director"))return -1;
					else if(!A.identity.includes("Director") && B.identity.includes("Director"))return 1;
					else if(A.identity.includes("Director") && B.identity.includes("Director")){
						if (A.name =='David Ridout')return -1;
						else return 1;
					}
					else if(A.identity.includes("Manager") && !B.identity.includes("Manager"))return -1;
					else if(!A.identity.includes("Manager") && B.identity.includes("Manager"))return 1;
					else if(A.identity>B.identity)return 1;
					else if(A.identity<B.identity)return -1;
					else{
						if(A.name>B.name)return 1;
						else return -1;
					}
				});
				renderUserList();
            });
        }
        
		function edit_user(event){
			const user = Users.find(u => u.id == event.target.dataset.id);
			curid = user.id;
			document.getElementById("modal-title").innerHTML = "Edit User Setting";
			document.getElementById('username').value = user.name;
            document.getElementById('position').value = user.identity;
			document.getElementById('initials').value = user.initials;
			const pw = document.getElementById('pw');
			pw.type = 'password';
			pw.value = user.pin;
			
			checkboxes.forEach(box =>{box.checked = false});
			if(user.access.indexOf("full") !== -1)checkboxes[0].checked = true;
			if(user.access.indexOf("senior") !== -1)checkboxes[1].checked = true;
			else{
				let a=['remove_markup','remove_sign','qalist','drawing_complete'];
				a.forEach((v,i) =>{if(user.access.indexOf(v) !== -1)checkboxes[i+2].checked = true;});
			}
			if(user.access.indexOf("basic") !== -1)checkboxes[6].checked = true;
			else{
				let a=['partlist','markup','fabricator','welder','welding_inspector'];
				a.forEach((v,i) =>{if(user.access.indexOf(v) !== -1)checkboxes[i+7].checked = true;});
			}
			
			modal.style.display = 'flex';
		}

        // 冻结/解冻用户
        function toggleFreezeUser(event) {
            const userId = event.target.dataset.id;
            const user = Users.find(u => u.id == userId);
            
            if (user) {
				fetch('./get_web.php?freeze='+userId).then(response => {
					user.status = user.status == '1' ? '0' : '1';
                    renderUserList();
				});
            }
        }

        // 删除用户
        function deleteUser(event) {
            const userId = event.target.dataset.id;
            const user = Users.find(u => u.id == userId);
            
            if (user && confirm(`Double confirm you want to permanently delete user ${user.name}? This action is irreversible!`)) {
	            fetch('./get_web.php?deluser='+userId).then(response => {return response.text()}).then(data => {
				    const index = Users.findIndex(u => u.id == userId);
                    Users.splice(index, 1);
                    renderUserList();
                    alert(`User ${user.name} deleted`);
                });
            }
        }

        // 打开添加用户模态框
        addUserBtn.addEventListener('click', () => {
            document.getElementById('add-user-form').reset();
			curid=0;
			document.getElementById("modal-title").innerHTML = "Add New User";
            modal.style.display = 'flex';
        });

        // 关闭模态框
        function closeModal() {
            modal.style.display = 'none';
        }

        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        // 点击模态框外部关闭
        window.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        // 提交新用户
        submitBtn.addEventListener('click', () => {
            const username = document.getElementById('username').value;
            const position = document.getElementById('position').value;
			const password = document.getElementById('pw').value;
            
            if (username=='' || password=='') {
                alert("User name and password can't blank");
                return;
            }
            
            // 获取选中的权限
            const Permissions = [];
			if(checkboxes[0].checked)Permissions.push('full');
			else{
				if(checkboxes[1].checked)Permissions.push('senior');
				else{
					for(let i=2;i<6;i++){
						if(checkboxes[i].checked)Permissions.push(checkboxes[i].id);
					}
				}
				if(checkboxes[6].checked)Permissions.push('basic');
				else{
					for(let i=7;i<checkboxes.length;i++){
						if(checkboxes[i].checked)Permissions.push(checkboxes[i].id);
					}
				}
			}
            
            // 创建新用户对象
			if(Permissions.length===0)Permissions.push('NULL');
            const newUser = {
				id: Users.length + 1,
                name: username,
                pin: password,
                identity: position,
				initials:document.getElementById('initials').value,
                access: Permissions.join(','),
                status: "1",
                lastlogin: 'Never Login'
            };
			
			files=document.getElementById('signature').files;

            const data = new FormData();
            data.append('newuser', JSON.stringify(newUser));
			for(let i=0;i<files.length;i++)data.append('files[]', files[i]);
			
	        fetch('./get_web.php?adduser=1&id='+curid, {method: "POST",body: data,})
				.then(response => {return response.text()}).then(data => {
				if(data == 'OK'){
					getwebuser();
                    closeModal();
                    alert(`Add user ${username} successful!`);
				}
				else if(data == 'OK2'){
                    getwebuser();
                    alert(`Modify user ${username} successful!`);
				}
				else alert(`Error: ${data}`);
	        });
        });

        // 初始化页面
        document.addEventListener('DOMContentLoaded', getwebuser);
    </script>
</body>
</html>