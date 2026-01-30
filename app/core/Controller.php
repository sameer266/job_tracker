
<?php
class Controller
{

    public function view($view, $data = [], $useLayout = true)
    {

        extract($data);

        // Make Job model available globally for sidebar
        if (!isset($GLOBALS['jobModel']) && isset($_SESSION['user_id'])) {
            $GLOBALS['jobModel'] = $this->model('Job');
        }

        $content = __DIR__ . '/../views/' . $view . '.php';



        if (!file_exists($content)) {
            die("View not found" . $content);
        }

        if ($useLayout) {
            require __DIR__ . '/../views/layouts/base.php';
        } else {
            require $content;
        }
    }

    public function model($model)
    {
        require_once __DIR__ . "/../model/$model.php";
        return new $model();
    }
}
