<?php
require_once "../../../init.php";
require_once "../../../includes/modulefunctions.php";
require_once "maestropanellisans.php";

$result=mysql_fetch_assoc(mysql_query("select * from tbladdonmodules where module='maestropanellisans' and setting='externalapikey'"));
$apikey=$result["value"];

function InitializeAPIGlobals(){
	$systemurl = mysql_fetch_assoc(mysql_query("SELECT * FROM tblconfiguration WHERE setting = 'SystemURL'"));
	$GLOBALS['WHMCS_SYSTEMURL']=$systemurl["value"];
	$systemsslurl = mysql_fetch_assoc(mysql_query("SELECT * FROM tblconfiguration WHERE setting = 'SystemSSLURL'"));