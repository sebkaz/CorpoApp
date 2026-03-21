<?php 
class Students{
public $studentName;
public function getStudentName(){
	return $this -> studentName;
}

}


#program
$obiekt = new Students;
$obiekt -> studentName = "GoWork";
echo $obiekt -> getStudentName();

$obiekt2 = new Students;
$obiekt2 -> studentName = "uczeń";
echo $obiekt2 -> getStudentName();

 ?> 