<?php


class Dodawanie

    {
       public $x;
       public $y;
// gdy chcemy używać pól wewnątrz klasy musimy dodać $this (jako oznaczenie obiektu)
      public function pobierz($a, $b)
       {
          $this->x = $a;
          $this->y = $b;
       } 

       public function suma()
       {
          return ($this->x + $this->y);               

       }  

    }
?>

<?php

$dodac = new Dodawanie;
$dodac->pobierz(2, 765);
echo 'Suma wynosi '.$dodac->suma().'<br/>';
echo 'a teraz tworzymy nowy obiekt:';
$dodac2=new Dodawanie;
$dodac2->pobierz(3,4);
echo '<br>';
echo 'Suma nowego obiektu wynosi: '.$dodac2->suma();

?>
