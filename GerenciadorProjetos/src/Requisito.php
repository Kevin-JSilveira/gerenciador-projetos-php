<?php
class Requisito
{
    private $id;
    private $projeto_id;
    private $tipo;
    private $titulo;
    private $descricao;
    private $prioridade;
    private $complexidade;
    
    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getProjetoId()
    {
        return $this->projeto_id;
    }
    public function setProjetoId($id)
    {
        $this->projeto_id = $id;
    }
    public function getTipo()
    {
        return $this->tipo;
    }
    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }
    public function getTitulo()
    {
        return $this->titulo;
    }
    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }
    public function getDescricao()
    {
        return $this->descricao;
    }
    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }
    public function getPrioridade()
    {
        return $this->prioridade;
    }
    public function setPrioridade($prioridade)
    {
        $this->prioridade = $prioridade;
    }
    public function getComplexidade()
    {
        return $this->complexidade;
    }
    public function setComplexidade($complexidade)
    {
        $this->complexidade = $complexidade;
    }
}
