<?php
class AFTOMABILLAR{
public $name;
public $color;
public $year;
public $model;
function __construct($name, $color, $year, $model){
    $this->name = $name;
    $this->color = $color;
    $this->year = $year;
    $this->model = $model;
}
function get_deteils(){
    echo " Yangi avtomabil nomi " . " ". $this->name . " " . " rangi" . " " . $this->color.
     " " . "ishlab chiqilgan yilii" . " " . " va" . " " . " modeli". $this->model;
}

}
   $chevlalet = new AFTOMABILLAR( 'chevlalet','qora',2022,'jentra');
   $chevlalet-> get_deteils();