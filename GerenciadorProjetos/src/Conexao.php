<?php
class Conexao
{
    private static $instance;
    public static function getConn()
    {
        if (!isset(self::$instance)) {
            try {
                self::$instance = new PDO('pgsql:host=localhost;dbname=gerenciador_projetos', 'postgres', 'postgres');
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Erro de conexão: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
