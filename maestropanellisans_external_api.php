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
	$GLOBALS['WHMCS_SYSTEMSSLURL']=$systemurl["value"];
	if (strstr($GLOBALS['WHMCS_SYSTEMURL'], 'bilrom')) {
		$GLOBALS['WHMCS_SYSTEM']='bilrom';
	}
	elseif (strstr($GLOBALS['WHMCS_SYSTEMURL'], 'alastyr')) {
		$GLOBALS['WHMCS_SYSTEM']='alastyr';
	
	}
}

function ArrayTOPost($data){
	$postelement="";
	foreach ($data as $key => $value) {
		$postelement.=$key . "=" . $value . "&";
	}
	$postelement=rtrim($postelement, "&");
	return $postelement;
}

if ($apikey == $_GET["apikey"]){
	InitializeAPIGlobals();
	$p=$_GET["p"];
	if ($p == "new_license"){
		$licensetype=$_POST["licensetype"];
		$serviceid=$_POST["serviceid"];
		$licenseip=$_POST["ip"];
		$licensename=$_POST["licensename"];
		$params=ModuleBuildParams($serviceid);
		$sonuc=maestropanellisans_createlicense($licensename, $licensetype, $licenseip, "1");
		print ArrayTOPost($sonuc) . "&p=$p&licensetype=$licensetype&serviceid=$serviceid&licenseip=$licenseip";
	}
}else {
	echo 'Wrong api key!';
}
?>