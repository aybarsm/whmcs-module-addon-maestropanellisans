<?php
require_once "../../../init.php";
require_once "../../../includes/modulefunctions.php";
require_once "maestropanellisans.php";

$result=mysql_fetch_assoc(mysql_query("select * from tbladdonmodules where module='maestropanellisans' and setting='externalapikey'"));