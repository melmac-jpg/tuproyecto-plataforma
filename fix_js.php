<?php
$d=opendir('public/build/js');
while(($f=readdir($d))!==false){
    if(strpos($f, 'app')===0){
        $p='public/build/js/'.$f;
        $c=file_get_contents($p);
        $c=str_replace("if( document.domain.search(/(192.168.0.10|localhost)/gi) != '-1' )", "if( window.location.pathname.indexOf('/plataforma/public/') === 0 )", $c);
        file_put_contents($p, $c);
        echo 'Updated '.$p.PHP_EOL;
    }
}
