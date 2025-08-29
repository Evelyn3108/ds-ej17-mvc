<?php
namespace App\Models;

class LibroModel{
 public $Id;
 public $Titulo;
 public $Autor;
 public $AnioPublicacion;
 public $Editorial;
 public $Genero;

 public function ObtenerTodos(){
    
    $l1= new LibroModel();
    $l1 -> Id = 1;
    $l1 -> Titulo = 'El Principito';
    $l1 -> Autor = 'Antoine de Saint-Exupery';
    $l1 -> AnioPublicacion = 1943;
    $l1 -> Editorial = 'Reinal & Hitchcock';
    $l1 -> Genero = 'Literatura infantil';

    $l2 = new LibroModel();
    $l2 -> Id = 2;
    $l2 -> Titulo = 'Cien años de soledad';
    $l2 -> Autor = 'Gabriel Garcia Marquez';
    $l2 -> AnioPublicacion = '1967';
    $l2 -> Editorial = 'Editorial Sudamericana';
    $l2 -> Genero = 'Novela, realismo magico'; 

    $l3 = new LibroModel();
    $l3 -> Id = 3;
    $l3 -> Titulo = 1984;
    $l3 -> Autor = 'George Orwell';
    $l3 -> AnioPublicacion = '1949';
    $l3 -> Editorial = 'Secker & warburg';
    $l3 -> Genero = 'Distopia, ciencia ficcion politica';
    
    $l4 = new LibroModel();
    $l4 -> Id = 4;
    $l4 -> Titulo = 'Farenheirt 451';
    $l4 -> Autor = 'Ray Bradbury';
    $l4 -> AnioPublicacion = '1953';
    $l4 -> Editorial = 'Ballantine Books';
    $l4 -> Genero = 'Ciencia ficcion, distopia'; 

    $l5 = new LibroModel();
    $l5 -> Id = 5;
    $l5 -> Titulo = 'Orgullo y Prejuicio';
    $l5 -> Autor = 'Jane Austen';
    $l5 -> AnioPublicacion = '1813';
    $l5 -> Editorial = 'T. Egerton';
    $l5 -> Genero = 'Novela romantica, realismo social'; 

     $libros = [$l1, $l2, $l3, $l4, $l5];
        return $libros;
 }

}

