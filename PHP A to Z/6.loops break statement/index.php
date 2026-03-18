<?php
for($i = 1; $i<=100; $i++){
    if($i==50){
        // break; // it will run loop 49 then when it meet 50 it will stop and not continue 
        continue; // it will run loop 49 then when it meet 50 it will skip and  continue till 100
    }
    echo "{$i}  <br>";
}

?>