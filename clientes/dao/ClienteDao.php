<?php

    require_once("modelo/Cliente.php");
    require_once("modelo/ClientePF.php");
    require_once("modelo/ClientePJ.php");
    require_once("util/Conexao.php");

class ClienteDao {


    public function Inserir(Cliente $cliente) {
        //Inserir um cliente no banco de dados
        $sql = "INSERT INTO clientes
                (tipo, nome_social, email, nome, cpf, razao_social, cnpj) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

            
        $conn = Conexao::getConexao();
        $stmt = $conn->prepare($sql);
        if($cliente instanceof ClientePF) {
        $stmt->execute(array($cliente->getTipo(),
                             $cliente->getNomeSocial(),
                             $cliente->getEmail(),
                             $cliente->getNome(),
                             $cliente->getCpf(),
                             NULL,
                             NULL
                            ));
        } else if($cliente instanceof ClientePJ) {
             $stmt->execute(array($cliente->getTipo(),
                             $cliente->getNomeSocial(),
                             $cliente->getEmail(),
                             NULL,
                             NULL,
                             $cliente->getRazaoSocial(),
                             $cliente->getCnpj()
                            ));
        }
    }
    public function Listar() {
        //Listar todos os clientes do banco de dados
        $sql = "SELECT * FROM clientes";
        $conn = Conexao::getConexao();
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $dados = $stmt->fetchAll(); //fethc retorna apenas um registro
                                    //fetchAll retorna todos os registros
        //TODO - converter os objetos 
        
                                    return $dados;
    }

}