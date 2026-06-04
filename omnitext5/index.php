<?php
declare(strict_types=1);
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


						$stmt = $pdo->prepare("INSERT INTO users(`username`,`name`,`password`) VALUES(?,?,?)");
						$stmt->execute([$_REQUEST["username"], $_REQUEST["firstname"], $_REQUEST["password"]]);
						$newUserID = $pdo->lastInsertId();
						checkError(true, '');
						echo "User {$_REQUEST["username"]} added.";



					}





				?>

				<br/><br/>
				<?
				if ($_SESSION["isadmin"]==1)
				{
					echo '<a href="adduser.php">User Management</a><br/><br/>';
				}
				?>



				<a href="parse.php">Level 1 Search</a><br/><br/>
                                <a href="../banks/">Level 2 Search</a><br/><br/>
				<a href="post.php">Experimental Search</a><br/><br/>
				<a href="logout.php">Log Out</a><br/><br/>

			<?//=var_dump($_SESSION)?>


		</div>
<?php
	require_once("footer.php");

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
