<?php
/*
__toString() se llama cuando se pasa un objeto 
a una función (especialmente echo() o print()) 
y se espera que su contexto sea una cadena .
 Dado que un objeto no es una cadena, __toString() 
 gestiona su transformación en una 
 representación de cadena.
 */
class PostText {

    public $title;

    public function setTitle($title){
        $this->title = $title;

    }
    public function __toString(){
        return $this->title;
    }
}

$post = new PostText;
$post->setTitle('Este es mi primer Artículo');
echo $post; //Devuelve Este es mi primer Artículo
?>