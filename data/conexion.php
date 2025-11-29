<?php 

class DBGestionLibreria {
    private $servidor = 'sql305.infinityfree.com';
    private $dataBase = 'if0_40540175_dblibreria';
    private $user = 'if0_40540175';
    private $password = 'Mlb6aTCybm';

    private function getConexion(){
        $dns = "mysql:host=$this->servidor; dbname=$this->dataBase";
        $obPDO = new PDO($dns, $this->user, $this->password);
        return $obPDO;
    }

    public function getAutores (){
        $pdoConexion = $this->getConexion();

        $resultado = [];
        if(is_object($pdoConexion)){
            $sql = "SELECT * FROM autores";
            $resultado = $pdoConexion->query($sql);
        }
        return $resultado;
    }
    public function getLibros (){
        $pdoConexion = $this->getConexion();

        $resultado = [];
        if(is_object($pdoConexion)){
            $sql = "SELECT * FROM titulos";
            $resultado = $pdoConexion->query($sql);
        }
        return $resultado;
    }

    public function getLibrosCarrusel (){
        $pdoConexion = $this->getConexion();

        $resultado = [];
        if(is_object($pdoConexion)){
            $sql = "SELECT * FROM titulos LIMIT 8";
            $resultado = $pdoConexion->query($sql);
        }
        return $resultado;
    }

    public function getContactos (){
        $pdoConexion = $this->getConexion();

        $resultado = [];
        if(is_object($pdoConexion)){
            $sql = "SELECT * FROM contacto";
            $resultado = $pdoConexion->query($sql);
        }
        return $resultado;
    }

    public function countLibros(){
        $pdoConexion = $this->getConexion();
        if(is_object($pdoConexion)){
            $stmt = $pdoConexion->query("SELECT * FROM titulos");
            $libros = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return count($libros);
        }
        return 0;
    }

    public function countAutores(){
        $pdoConexion = $this->getConexion();
        if(is_object($pdoConexion)){
            $stmt = $pdoConexion->query("SELECT * FROM autores");
            $autores = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return count($autores);
        }
        return 0;
    }

    public function deleteContacto($id) {
        $pdo = $this->getConexion();
        $stmt = $pdo->prepare("DELETE FROM contacto WHERE id_contacto = ?");
        return $stmt->execute([$id]);
    }
}
?>