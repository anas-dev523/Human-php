<?php
require_once 'human.php';

$person = new Human(190, "hight", "good");

echo $person->study();
echo $person->curiosity();
