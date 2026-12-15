<?php
function getdata(){
    $filepate= __DIR__ ."/data/article.json";
    
    $content=file_get_contents( $filepate);


    return json_decode(  $content,true);


}


$projects=getdata();

$status="";



require("projet.php");

?>