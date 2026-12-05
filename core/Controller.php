<?php
class Controller
{
    protected $session;
    protected $load;

    public function __construct()
    {
        $this->session = new session();
        $this->load = new class {
            public function view($viewName, $data = [])
            {
                if (!empty($data)) {
                    extract($data);
                }

                $viewFile = __DIR__ . '/../view/' . $viewName . '.php';
                if (file_exists($viewFile)) {
                    include $viewFile;
                } else {
                    die("View '$viewName' tidak ditemukan di: $viewFile");
                }
            }

            public function model($modelName)
            {
                $baseModelFile = __DIR__ . '/Model.php';
                if (!class_exists('Model', false) && file_exists($baseModelFile)) {
                    require_once $baseModelFile;
                }

                $pathUtama  = __DIR__ . '/../model/' . $modelName . '.php';
                $pathMaster = __DIR__ . '/../model/m_master/' . $modelName . '.php';

                if (file_exists($pathUtama)) {
                    $targetFile = $pathUtama;
                } elseif (file_exists($pathMaster)) {
                    $targetFile = $pathMaster;
                } else {
                    die("File model '$modelName' tidak ditemukan.");
                }

                require_once $targetFile;

                $className = basename($modelName);
                if (!class_exists($className, false)) {
                    die("File '$targetFile' berhasil dimuat, tetapi class '$className' tidak ditemukan di dalamnya. Periksa tag pembuka &lt;?php dan nama class di file tersebut.");
                }

                return new $className();
            }

            public function post($key = null)
            {
                if ($key === null) {
                    return $_POST;
                }
                return $_POST[$key] ?? null;
            }
        };
    }
}