<?php
function sayHello(string $name, callable $filter)
{
    $filterName = $filter($name);
    echo "Hallo $filterName" . PHP_EOL;
}

sayHello("Dony", "strtolower");
sayHello("dony", function ($name) {
    return strtoupper($name);
});
