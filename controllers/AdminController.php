<?php

class AdminController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
    }

    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        $claseModel = new Clase($db);
        $stmt = $claseModel->readAll();
        $clases = $stmt->fetchAll(PDO::FETCH_OBJ);

        $this->view('admin/clases/index', ['clases' => $clases]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $clase = new Clase($db);

            $clase->nombre = $_POST['nombre'];
            $clase->descripcion = $_POST['descripcion'];
            $clase->tipo = $_POST['tipo'];
            $clase->horario = $_POST['horario'];

            if ($clase->create()) {
                $this->redirect('admin/index');
            }
        } else {
            $this->view('admin/clases/create');
        }
    }

    public function edit($id) {
        $database = new Database();
        $db = $database->getConnection();
        $clase = new Clase($db);
        $clase->id = $id;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $clase->nombre = $_POST['nombre'];
            $clase->descripcion = $_POST['descripcion'];
            $clase->tipo = $_POST['tipo'];
            $clase->horario = $_POST['horario'];

            if ($clase->update()) {
                $this->redirect('admin/index');
            }
        } else {
            if (!$clase->readOne()) {
                $this->redirect('admin/index');
            }
            $this->view('admin/clases/edit', ['clase' => $clase]);
        }
    }

    public function delete($id) {
        $database = new Database();
        $db = $database->getConnection();
        $clase = new Clase($db);
        $clase->id = $id;

        if ($clase->delete()) {
            $this->redirect('admin/index');
        }
    }
}
?>
