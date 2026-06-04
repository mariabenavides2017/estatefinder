<?php
declare(strict_types=1);
            error_reporting(E_ALL);
            session_start();
            require_once("config.php");

            $message="";

            if (isset($_POST["xxcv"]))
            {
                if (strlen($_POST["xxcv"])==0) die("enter username");
                if (strlen($_POST["xxcy"])==0) die("enter password");
                try {
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
                    $stmt->execute([$_POST["xxcv"], $_POST["xxcy"]]);
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($row) {
                        if ($row['isBlocked']==0) {
                            $_SESSION['userID']=$row['id'];
                            $_SESSION["firstname"]=$row['firstname'];
                            $_SESSION["isadmin"]=$row['isAdmin'];
                            header("Location: index.php");die();
                        } else {
                            $message="User {$row['firstname']} has been blocked";
                        }
                    } else {
                        unset($_SESSION['userID']);
                        $message="Wrong username or password";
                    }
                } catch (PDOException $e) {
                    $message="Database error: " . $e->getMessage();
                }
            }

?>
<?php //include("header.php") ?>
        <center>
        <font color="red"><?=$message?></font>
        <br/><br/>
        <form action='<?=$_SERVER['PHP_SELF']?>' method="post">
        User Name:<br/>
        <input type="text" name="xxcv" id="xxcv" tabindex="1"><br/>
        <script>document.getElementById("xxcv").focus();</script>
        Password:<br/>
        <input type="password" name="xxcy"><br/>
        <input type="submit" value="Log In"><br/>
        </form>
        </center>




<?php //include("footer.php") ?>
