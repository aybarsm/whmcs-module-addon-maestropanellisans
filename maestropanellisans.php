<?php
require_once("maestropanellisans_lib.php");

if ( !defined( "WHMCS" ) )
    die( "Bu dosyaya doğrudan erişim izni bulunmamaktadır." );

function maestropanellisans_config() {
    $configarray = array(
        "name" => "MaestroPanel Lisans",
        "description" => "MaestroPanel - WHMCS Lisans Otomasyonu",
        "version" => "1.0",
        "author" => "bilrom.com",
        "language" => "turkish",
        "fields" => array(
            "apikey" => array ( "FriendlyName" => "API Key", "Type" => "password", "Size" => "50" ),
			"externalapikey" => array ( "FriendlyName" => "External API Key", "Type" => "password", "Size" => "50" ),
			"licensenameprefix" => array ( "FriendlyName" => "License Name Prefix", "Type" => "text", "Size" => "50", "Description" => "The prefix for license names. ie. 'BLRM-'"),
            "testmode" => array ( "FriendlyName" => "Test Modu", "Type" => "yesno", "Size" => "25" )
        ) );
    return $configarray;
}

function maestropanellisans_activate() {
}

function maestropanellisans_deactivate() {
}

function maestropanellisans_upgrade( $vars ) {
}