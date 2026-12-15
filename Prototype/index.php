
<?php
function getdata(){
    $filepate= __DIR__ ."/data/dataJSON.json";
    $content=file_get_contents( $filepate);


    return json_decode(  $content,true);


}


$projects=getdata();

$status="";
require("Projet.php");

?>