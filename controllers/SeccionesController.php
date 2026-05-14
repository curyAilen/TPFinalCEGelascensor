<?php

class SeccionesController extends Controller {
    public function clases() {
        $database = new Database();
        $db = $database->getConnection();
        $claseModel = new Clase($db);
        $stmt = $claseModel->readAll();
        $clases = $stmt->fetchAll(PDO::FETCH_OBJ);

        $this->view('clases', ['clases' => $clases]);
    }

    public function miniascensor() {
        $this->view('miniascensor');
    }

    public function cumpleanos() {
        $this->view('cumpleanos');
    }
}
?>
