<?php

 class Paginas extends controller{
   public function index(){
    $dados = ['titulo'=>"paginas inicial",
             'descricao'=>"Aula de pw com 3° matutino"
    ];
     $this->view('paginas/home', $dados);
   }//fim da função index
   public function sobre($id){
     $dados = ['titulo'=>"paginas sobre nos",
             'descricao'=>"Aqui voç~e encontra as noticias mais confiaveis..."
    ];
     $this->view('paginas/home', $dados);
   }//fim da função sobre

 }// fim de classe Paginas
 ?>