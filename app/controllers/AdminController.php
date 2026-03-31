<?php
class AdminController extends Controller {

    public function __construct() {
        $this->ensureAdmin();
    }

    public function index() {
        $aspirationModel = $this->model('AspirationModel');
        $allAspirations = $aspirationModel->getAllAspirations();

        $status_filter = $_GET['status'] ?? '';
        $keyword = strtolower($_GET['keyword'] ?? '');

        $filtered = array_filter($allAspirations, function($asp) use ($status_filter, $keyword) {
            $matchStatus = empty($status_filter) || $asp['status'] === $status_filter;
            $matchKeyword = empty($keyword) || strpos(strtolower($asp['description']), $keyword) !== false || strpos(strtolower($asp['location']), $keyword) !== false;
            return $matchStatus && $matchKeyword;
        });

        $data = [
            'aspirasi' => $filtered,
            'csrf_token' => $this->generateCsrfToken()
        ];

        $this->view('admin/index', $data);
    }

    public function detail($id = null) {
        if (!$id) {
            $this->redirect('/admin/index');
        }

        $aspirationModel = $this->model('AspirationModel');
        $aspiration = $aspirationModel->getAspirationByReportId($id);

        if (!$aspiration) {
            $this->redirect('/admin/index');
        }

        $data = [
            'aspiration' => $aspiration,
            'csrf_token' => $this->generateCsrfToken()
        ];

        $this->view('admin/detail', $data);
    }

    public function updateStatus($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->validateCsrfToken($_POST['csrf_token'] ?? '');
            
            $status = $_POST['status'];
            $feedback = trim($_POST['feedback']);

            $aspirationModel = $this->model('AspirationModel');
            
            $asp = $aspirationModel->getAspirationByReportId($id);
            if ($asp) {
                $aspirationModel->updateAspirationStatus($asp['id_aspiration'], $status, $feedback);
            }

            $this->redirect('/admin/detail/' . $id . '?success=Updated');
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->validateCsrfToken($_POST['csrf_token'] ?? '');

            $aspirationModel = $this->model('AspirationModel');
            $aspirationModel->deleteAspiration($id);

            $this->redirect('/admin/index?success=Deleted');
        }
    }
}
