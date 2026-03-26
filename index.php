<?php

abstract class Category {
    abstract public function getMyCategory();
}

class Attualità extends Category{
     public function getMyCategory(){
        echo " Referendum : Vince il NO! \n.";
    }
}

class Sport extends Category{
     public function getMyCategory(){
        echo " La Nazionale Italiana di Calcio va agli spareggi per il Mondiale 2026 \n.";
    }
}

class Gossip extends Category{
     public function getMyCategory(){
        echo " Belen apre OnlyFans \n.";
    }
}

class Storia extends Category{
    public function getMyCategory(){
        echo " Usa e Israele minacciano l'equilibrio Mondiale \n.";
    }
}

$attualità = new Attualità();
$sport = new Sport();
$gossip = new Gossip();
$storia = new Storia();
echo $attualità->getMyCategory();
echo $sport->getMyCategory();
echo $gossip->getMyCategory();
echo $storia->getMyCategory();