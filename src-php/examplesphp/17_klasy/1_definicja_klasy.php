<?php
// definicja klasy
class NazwaKlasy
{
	//ciało klasy
}
// pola klasy
class KlasaPierwsza{
	public $atrybut1;
	public $atrybut2;
}
// metody klasy
class KlasaDruga{
	public function metoda1(){
		// tresc metody 1
	}
	public function metoda2(){
		// tresc metody 2
	}
}
// W klasie możemy definiować pola i metody 
class KlasaTrzecia{

	public $atrybut1;
	public $atrybut2;

	public function metoda1(){
		echo 'zastosowałeś metodę pierwszą';
	}
	public function metoda2(){
		echo 'zastosowałeś metodę drugą';
	}

}

// program 

$obiekt1 = new KlasaTrzecia;//tworzymy nową instancję klasy

$obiekt1->atrybut1 = 34;
echo $obiekt1->atrybut1;

echo '<br/>';

$obiekt1->atrybut2 = "treść atrybutu 2";
echo $obiekt1->atrybut2;
echo '<br/>';
$obiekt1->metoda1();
echo '<br/>';
$obiekt1->metoda2();
?>

