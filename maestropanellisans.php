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