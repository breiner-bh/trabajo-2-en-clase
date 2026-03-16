<?php
$n=(int) trim(fgets(STDIN));
$elementos=[];
for($i=0;$i<$n;$i++){
echo"ingrese el elemento". ($i+1).":";
$elementos[] = trim(fgets(STDIN));
}
echo"\nArray original:[".implode(",", $elementos)."]\n";
$pares= array_filter($elementos, fn($numero) => $numero % 2 === 0);
echo !empty($pares) ?"Elementos pares:[". implode(",", $pares)."]\n"
:"No se encontraron numeros pares";
?>
