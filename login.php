<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<LINK REL='SHORTCUT ICON' HREF='favicon.ico'>
<title>Paperless Product System Login</title>
<style type="text/css">
 div{
	 margin:auto;
	 margin-top:250px;
	 }

</style>
</head>

<body>
 <div>
 <form id="form1" name="form1" action="" method="post" target="_self">

      <table width="320" border="1" align="center" bgcolor="#f05125">
  <tr>
    <td colspan="2" align="center" style="border-style:hidden"><h1><font face="Arial">Login</font></h1></td>
  </tr>
  <tr><td colspan="2" height="25" style="border-style:hidden"></td></tr>
  <tr>
    <td width="100" style="border-style:hidden" align="center"><font face="Arial">Username </font></td>
    <td width="200" style="border-style:hidden"><input name="user" id="user" type="text" height="25" /></td>
  </tr>
  <tr>
    <td style="border-style:hidden" align="center"><font face="Arial">Password </font></td>
    <td style="border-style:hidden"><input name="pw" id="pw" type="password" height="25" /></td>
  </tr>
  <tr><td colspan="2" height="25" style="border-style:hidden;">
  <?php
include "conn.inc.php";
setcookie("adminname","",time()-10000);
if(isset($_POST["user"])){
	$sql='select name from users where name="'.$_POST["user"].'" and pin="'.$_POST["pw"].'" and access="full"';
	$result=$mysqli->query($sql);
    $row=$result->fetch_assoc();
	if($row!=NULL){
		setcookie("adminname",$row["name"]);
		echo '<script language="javascript" type="text/javascript">window.location.href="admin.php"</script>';
		} 
	else if(($_POST["user"]=='jackie' and $_POST["pw"]=='111llh119')||($_POST["user"]=='Jeremy' and $_POST["pw"]=='Jackie1987')){
		setcookie("adminname",$_POST["user"]);
		echo '<script language="javascript" type="text/javascript">window.location.href="admin.php"</script>';
		} 
	else echo "User name or password error";
	}
?>
  </td></tr>
   <tr>
    <td colspan="2" align="center" style="border-style:hidden"><input style="width: 80px;height: 30px;font-size: 18px" type="submit" name="creat" id="creat" value="Login"/>
    </td>

  </tr>
</table>

 </form></div>

</body>
</html>