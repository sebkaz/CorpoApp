<?php 
#łączenie klas
class Deanery extends Students{

public function gestStudentAlbumNameFn(){

	return "Nazwa albumu studenta to ".parent::getStudentAlbum();
}

public function getStudentAlbumNameVar() {
	return "Nazwa albumu studenta to ".$this->albumNumber;
}

}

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


$obiekt = new Deanery;
$obiekt->albumNumber = 654345265;# w ten sposób tylko metody publiczne
echo $obiekt->gestStudentAlbumNameFn().'<br />';
echo $obiekt->getStudentAlbumNameVar().'<br />';

 ?>