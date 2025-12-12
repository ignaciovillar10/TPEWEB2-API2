<?php

require_once 'app/models/Resenia.model.php';
require_once 'app/models/producto.model.php';

class ReseniaControllerApi{


    private $model;


    public function __construct(){
         $this->model = new Resenia();
         
         $this->modelProducto = new Producto();
    }



   public function getResenias($req, $res) {
        $sortBy = null;
        $order = 'ASC';
        $resenias = null;
        if(isset($req->query->sortBy) && $req->query->sortBy === 'puntuacion'){
                $sortBy = 'puntuacion';
            }


        if(isset($req->query->order)){
            $direction = strtoupper($req->query->order);
            if($direction === 'ASC'|| $direction === 'DESC'){
                $order = $direction;
            }
        }

        if(isset($req->query->puntuacion)){
            $resenias = $this->model->getAllFilterByPuntuacion();
        }else{

            if($sortBy){
                $resenias = $this->model->getAllSorted($sortBy,$order);
            }else{
                $resenias = $this->model->getAll();
            }

        }
        return $res->json($resenias,200);
           
    }


    public function getReseniaById($req,$res) {
        if (empty($req->params->id)) {
            return $res->json('Faltan datos', 400);
        }
        $resenia = $this->model->get($req->params->id);
        if($resenia){
            return $res->json($resenia,200);
        }else{
            return $res->json("La reseña no existe",404);
        }
    }

  public function insertResenia($req, $res) {

        if (empty($req->body->comentario) || empty($req->body->puntuacion) || empty($req->body->id_producto)) {
            return $res->json('Faltan datos', 400);
        }
        $comentario = $req->body->comentario;
        $puntuacion = $req->body->puntuacion;
        $id_producto = $req->body->id_producto;

        $producto = $this->modelProducto->get($id_producto);


        if($producto){
            $this->model->create($id_producto, $comentario, $puntuacion);
        }
        else{
            return $res->json("El producto no existe", 400); 
        }

        return $res->json("Se agrego la reseña", 201); 
    }
public function updateReseniaById($req, $res) {
        if (empty($req->params->id) || empty($req->body->comentario) || empty($req->body->puntuacion)||empty($req->body->id_producto)) {
            return $res->json('Faltan datos', 400);
        }
        $id = $req->params->id;
        $comentario = $req->body->comentario;
        $puntuacion = $req->body->puntuacion;
        $id_producto = $req->body->id_producto;
        $producto = $this->modelProducto->get($id_producto);
        $resenia = $this->model->get($id);

        if($producto == null){
            return $res->json("La producto no existe",400);
        }

        if($resenia){
            $this->model->update($id, $comentario, $puntuacion, $id_producto);
            return $res->json("Se actualizo la reseña", 200);
        }else{
            return $res->json("La reseña no existe",404);
        }
    }
}
?>