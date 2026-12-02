<?php

class Level {
    public $id;
    public $name;

    public function __construct($id, $name){
        $this->id = $id;
        $this->name = $name;
    }
    public function getName(){
        return "you've the Level :"." ".$this->name ;
    }
}

$lv1 = new Level(1, "primaire");
$lv2 = new Level(2, "collége");
$lv3 = new Level(3, "lycée");

$levelsAll = [$lv1, $lv2, $lv3];

foreach ($levelsAll as $level){
    echo $level->getName(). "\n";
}

?>