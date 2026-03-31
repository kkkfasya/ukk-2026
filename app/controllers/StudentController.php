<?php
class StudentController extends Controller {

    public function __construct() {
        if (isset($_SESSION['admin_logged_in'])) {
            $this->redirect('/admin/index');
        }
    }

    public function index() {
        $categoryModel = $this->model('CategoryModel');
        $data = [
            'categories' => $categoryModel->getAllCategories(),
            'csrf_token' => $this->generateCsrfToken()
        ];
        $this->view('student/index', $data);
    }

    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->validateCsrfToken($_POST['csrf_token'] ?? '');

            $nisn = (int)trim($_POST['nisn']);
            $class = trim($_POST['class']);
            $id_category = $_POST['id_category'];
            $location = trim($_POST['location']);
            $description = trim($_POST['description']);

            if (empty($nisn) || empty($id_category) || empty($location) || empty($description)) {
                $this->redirect('/student/index?error=All fields are required');
            }

            $studentModel = $this->model('StudentModel');
            $studentModel->registerStudent($nisn, $class);

            $aspirationModel = $this->model('AspirationModel');
            $result = $aspirationModel->submitAspiration($nisn, $id_category, $location, $description);

            if ($result) {
                $this->redirect('/student/success?id=' . $result);
            } else {
                $this->redirect('/student/index?error=Submission failed');
            }
        }
    }

    public function success() {
        $data = ['id' => $_GET['id'] ?? ''];
        $this->view('student/success', $data);
    }

    public function track() {
        $data = ['aspirasi' => []];

        if (isset($_GET['nisn'])) {
            $nisn = (int)trim($_GET['nisn']);
            $aspirationModel = $this->model('AspirationModel');
            $data['aspirasi'] = $aspirationModel->getAspirationsByNisn($nisn);
            $data['nisn'] = htmlspecialchars($nisn);
        }

        $this->view('student/track', $data);
    }
}
