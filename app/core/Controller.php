<?php
declare(strict_types=1);
namespace App\Core;
abstract class Controller {
    protected function view(string $name, array $data=[]): void { extract($data, EXTR_SKIP); require ROOT_PATH . '/app/views/' . $name . '.php'; }
    protected function redirect(string $path): never { header('Location: ' . $GLOBALS['config']['url'] . $path); exit; }
    protected function json(array $data, int $status=200): never { http_response_code($status); header('Content-Type: application/json'); echo json_encode($data); exit; }
}
