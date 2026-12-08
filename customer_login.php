<?php header('Location: login.php'.(isset($_GET['next'])?'?next='.urlencode($_GET['next']):''));
