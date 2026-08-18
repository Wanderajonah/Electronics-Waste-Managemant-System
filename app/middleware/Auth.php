<?php
declare(strict_types=1);
namespace App\Middleware;
final class Auth {
    public static function require(array $roles=[]): void {
        if (empty($_SESSION['user'])) { header('Location: '.$GLOBALS['config']['url'].'/login'); exit; }
        if (time() - ($_SESSION['last_activity'] ?? 0) > $GLOBALS['config']['timeout']) { session_unset(); session_destroy(); header('Location: '.$GLOBALS['config']['url'].'/login?expired=1'); exit; }
        $_SESSION['last_activity']=time();
        if ($roles && !in_array($_SESSION['user']['role'], $roles, true)) { http_response_code(403); require ROOT_PATH.'/app/views/errors/403.php'; exit; }
    }
}
