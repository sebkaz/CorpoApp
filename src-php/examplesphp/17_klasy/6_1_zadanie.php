

    <?php

    class Osoba

    {

       public $imie;

       public $nazwisko;

     

       public function setFullName($imie, $nazwisko)

       {

          $this->imie = $imie;

          $this->nazwisko = $nazwisko;

       } 

     

       public function getFullName()

       {

          return $this->imie.' '.$this->nazwisko;               

       }   

    }
?>


    <?php

    // Dolaczamy plik z nasza klasa

    //require('./Person.php');

     

    $janusz = new Osoba;

    $janusz->setFullName('Janusz', 'Kowalski');

     

    $adam = new Osoba;

    $adam->setFullName('Adam', 'Nowak');

     

    echo 'Witaj, jestem '.$janusz->getFullName().'<br/>';

    echo 'A ja jestem '.$adam->getFullName().'<br/>';




