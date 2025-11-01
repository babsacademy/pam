<?php
require 'vendor/autoload.php';
$method = new ReflectionMethod('Filament\\Pages\\Dashboard', 'getColumns');
foreach ($method->getParameters() as $param) {
    echo $param->getName(), ':', ($param->hasType() ? $param->getType() : 'none'), PHP_EOL;
}
$returnType = $method->hasReturnType() ? $method->getReturnType() : 'none';
echo 'return:', $returnType, PHP_EOL;
