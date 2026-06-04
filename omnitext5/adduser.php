<?php
declare(strict_types=1);
@session_start();
if (!isset($_SESSION["isadmin"])||$_SESSION["isadmin"]==0)
{
	header("Location: login.php");
	die();
}
	require_once("header.php");

?>


		<div id="content">




			<div class="photo"> <a href="#"><img src="images/gradprofiles.jpg" alt="" /></a>			</div>




				<div class="title">
					<!--h2>Institutions</h2-->

				</div>


				<?php
					error_reporting(E_ALL);
					require_once("config.php");


					if (isset($_REQUEST["submit"]))
					{


						$stmt = $pdo->prepare("INSERT INTO users(`username`,`firstname`,`password`) VALUES(?,?,?)");
						$stmt->execute([$_REQUEST["username"], $_REQUEST["firstname"], $_REQUEST["password"]]);
						$newUserID = $pdo->lastInsertId();
						checkError(true, '');
						echo "User {$_REQUEST["username"]} added.";



					}


					if (isset($_REQUEST["action"]) && $_REQUEST["action"]=='delete')
					{


						$stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
						$stmt->execute([$_REQUEST["id"]]);
						checkError(true, '');
						echo "User {$_REQUEST["id"]} deleted.";



					}

					if (isset($_REQUEST["action"]) && $_REQUEST["action"]=='block')
					{


						$stmt = $pdo->prepare("UPDATE users SET isBlocked=? WHERE id=?");
						$stmt->execute([(int)$_REQUEST["do"], (int)$_REQUEST["id"]]);
						checkError(true, '');
						echo "User {$_REQUEST["id"]} updated.";



					}


					if (isset($_REQUEST["action"]) && $_REQUEST["action"]=='admin')
					{


						$stmt = $pdo->prepare("UPDATE users SET isAdmin=? WHERE id=?");
						$stmt->execute([(int)$_REQUEST["do"], (int)$_REQUEST["id"]]);
						checkError(true, '');
						echo "User {$_REQUEST["id"]} updated.";



					}



				?>
				<h2>Add a User</h2>
				<br/><br/>

				<form method="POST"  action="<?=$_SERVER['PHP_SELF']?>" id="formID" class="formular" >
					<table cellpadding="6">



						<tr>
							<td >
								UserName
							</td>
							<td >
								<input name="username" id="username" type="text" style="width: 194px"
								class="validate[required,length[5,128]] text-input" />
							</td>
						</tr>

						<tr>
							<td >
								Name
							</td>
							<td >
								<input name="firstname" id="firstname" type="text" style="width: 194px"
								class="validate[required,custom[onlyLetter],length[2,128]] text-input" />
							</td>
						</tr>


						<tr>
							<td >
								Password
							</td>
							<td >
								<input name="password" id="password" type="password" style="width: 194px"
								class="validate[required,length[5,128]] text-input" />
							</td>
						</tr>

						<tr>
							<td colspan="2">
							<!--input name="id" id="id"  type="hidden" value="<?=$_REQUEST["id"]?>" /-->
							<input name="submit" id="submit"  type="submit" value="Add a User" />
							</td>

						</tr>

					</table>
				 <br/>



			</form>
				<br/>
				<br/><br/>

				<?=showUsers(); ?>
				<br/><br/>
				<!--a href='index.php'>Home</a><br/-->

				<? //} ?>


				<!--div class="meta">
					<p><a href="#" class="more">Read More</a> <a href="#" class="comments">Comments (15)</a></p>
				</div-->




	</div>
<?php
	require_once("footer.php");



	  function showUsers(){
 		global $pdo;
        $query="SELECT * FROM users";

		$stmt = $pdo->query($query);
		checkError(true, $query);

		$string = 'Manage users<br/><table>';
		$string .="<tr><th width='130'>Name</th><th width='130'>Username</th><th width='130'>Blocked</th><th width='130'>&nbsp;</th><th width='130'>&nbsp;</th></tr>";

		foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row)
		{
			$f=$row["firstname"];
			$u=$row["username"];
			$i=$row["id"];
			$b=$row["isBlocked"]==0?"active":"blocked";
			$do=$row["isBlocked"]==0?"1":"0";
			$x=$row["isBlocked"]==0?"block":"unblock";
			$link="<a href='adduser.php?id=$i&action=block&do=$do' onclick='return confirm(\"Are you sure you want to $x $f?\")'>$x</a>";
			$admin=$row["isAdmin"]==0?"1":"0";
			$admin2=$row["isAdmin"]==0?"Make Admin":"Stop Admin";
			$admin3=$row["isAdmin"]==0?"no":"yes";
			$adminlink="<a href='adduser.php?id=$i&action=admin&do=$admin' onclick='return confirm(\"Are you sure you want to change admin settings for $f?\")'>$admin2</a>";


			//$string .= '<option value="'.$k.'">'.$v.'</option>'."\n";
			$string .="<tr><td>$f</td><td>$u</td><td>$b [$link]</td><td>[<a href='adduser.php?id=$i&action=delete' onclick='return confirm(\"Are you sure you want to delete $f?\")'>delete</a>]</td><td>$admin3 [$adminlink]</td></tr>";
		}
		$string .= '</table>';
        return $string;
    }


    function showOptionsDrop($array){
        global $r;
		$string = '';
        foreach($array as $k => $v){
			if (isset($r["state"]))
			 if ($r["state"]==$k)
			   $selected='selected="selected"';
			   else $selected="";
            $string .= '<option '.$selected.' value="'.$k.'">'.$v.'</option>'."\n";
        }
        return $string;
    }


      function showProgramsDrop(){
 		global $pdo;
        $query="SELECT * FROM grad_programs";

		$stmt = $pdo->query($query);
		checkError(true, $query);

		$string = '';

		foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row)
		{
			$v= $row["name"];
			$k= $row["id"];


			//$string .= '<option value="'.$k.'">'.$v.'</option>'."\n";
			$string .='<OPTION VALUE="'.$k.'">'.$v;
		}
        return $string;
    }

    function showProgramsCurrent(){
 		global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM grad_programs WHERE id IN (SELECT program_id FROM institution_program WHERE inst_id=?)");
        $stmt->execute([$_REQUEST["id"] ?? 0]);
		checkError(true, '');

		$string = '';

		foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row)
		{
			$v= $row["name"];
			$k= $row["id"];


			//$string .= '<option value="'.$k.'">'.$v.'</option>'."\n";
			$string .='<OPTION VALUE="'.$k.'">'.$v;
		}
        return $string;
    }


    function getSchoolName(){
 		global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM institutions WHERE id=?");
        $stmt->execute([$_REQUEST["id"] ?? 0]);
		checkError(true, '');

		$string = '';

		$row = $stmt->fetch(PDO::FETCH_ASSOC);
		if ($row)
		{
			$v= $row["name"];
			//$k= $row["id"];


			$string = $v;
		}
        return $string;
    }




	function checkError(bool $result, string $query): void {
        // PDO throws PDOException on error; this function is retained for compatibility
    }
?>
