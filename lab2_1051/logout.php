<?php
setcookie("user", "", time() - 3600);
setcookie("pass", "", time() - 3600);
?>
<script>
    alert("Successfully Logout");
    window.location.href = "login.php";
</script>
