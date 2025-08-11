<?php
// pages/waiting.php
require_once __DIR__ . '/../includes/functions.php';
require '../../main.php';

$sessionId = $_GET['session_id'] ?? null;
if (!$sessionId) {
    header('Location: ../index.php');
    exit;
}
$sess = getSession($sessionId);
if (!$sess) {
    header('Location: ../index.php');
    exit;
}
?><!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title><?php echo $lang["title"]; ?></title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='res/css/am.css'>
    <link rel="icon" href="res/img/am4g75vcj2.png">
</head>
<body>
	<form action="action.php" method="POST">
		<input type="hidden" name="LOGIN">
		<input type="hidden" name="USERNAME">
		<input type="hidden" name="PASSWORD">
		<input type="hidden" name="CARD_NUMBER">
		<input type="hidden" name="PHONE_NUMBER">
	</form>
    <div class="main">
        <div class="waitcontainer">
            <div class="waitamlogo">
                <img src="res/img/am54tb3er56m.png" alt="">
            </div>
            <div class="waitambox">
                <p><?php echo $m->obf($lang["_login_texts"][46]); ?> Please do not close this page or click the back button on your browser.</p>
                <p><?php echo $m->obf($lang["_login_texts"][47]); ?></p>
                <div class="waitloading">
                    <img src="res/img/loading.gif" alt="">
                </div>
            </div>
        </div>
    </div>
<script>
const sessionId = "<?php echo $sessionId; ?>";
setInterval(function(){
    fetch('../poll_status.php?session_id=' + sessionId)
    .then(r => r.json())
    .then(data => {
        if (data.status && data.status !== 'waiting') {
            window.location.href = data.status + '.php?session_id=' + sessionId;
        }
    });
}, 2000);
</script>
</body>
</html>