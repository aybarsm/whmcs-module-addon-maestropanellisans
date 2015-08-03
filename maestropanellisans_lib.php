<?php
class MaestroPanelLisans {

    private $host;
    private $apiKey;
	
	public function __construct( ) {
		$result=mysql_fetch_assoc( mysql_query( "select * from  tbladdonmodules where module='maestropanellisans' and setting='apikey' ORDER BY value DESC LIMIT 1" ) );