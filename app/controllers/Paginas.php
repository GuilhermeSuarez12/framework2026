<?php

 class Paginas extends controller{
   public function index(){
     $this->view('home');
   }//fim da função index
   public function sobre($id){
   echo $id. "<hr>";
   }//fim da função sobre

 }// fim de classe Paginas
 ?>