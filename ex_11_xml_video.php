<?php

$xml = simplexml_load_file("ex_11_xml_video.xml");

$dado = $xml->aluno[0]->curso;

echo "<h1>$dado</h1>";

?>