<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['lecture_name'])) {
    $lecture_name = htmlspecialchars($_POST['lecture_name']);
} else {
    die("Invalid request.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src='https://8x8.vc/vpaas-magic-cookie-2e5c929250304983a59f1c95e960a053/external_api.js' async></script>
    <style>html, body, #jaas-container { height: 100%; }</style>
    <script type="text/javascript">
        window.onload = () => {
            const api = new JitsiMeetExternalAPI("8x8.vc", {
                roomName: "vpaas-magic-cookie-2e5c929250304983a59f1c95e960a053/<?php echo $lecture_name; ?>",
                parentNode: document.querySelector('#jaas-container'),
            });
        }
    </script>
</head>
<body>
    <div id="jaas-container"></div>
</body>
</html>