<?php 

/**
* metody public, private, protected
*/
class Students 
{
	public $albumNumber;
	private $studentName;
	protected $peselNumber;

	public function getStudentName()
	{
		return $this ->studentName;
	}

	public function getStudentPesel(){
		return $this -> peselNumber;
	}

	public function getStudentAlbum(){
		return $this -> albumNumber;
	}
	
	public function setStudentPesel($pesel){
	$this->peselNumber = $pesel;
	}
	
}


$obiekt = new Students;
$obiekt->albumNumber = 654345265;# w ten sposób tylko metody publiczne
echo $obiekt->albumNumber;
# a jak nadać wartości innym ?? 
$obiekt->setStudentPesel(2342341234);
echo $obiekt->getStudentPesel();


 ?>