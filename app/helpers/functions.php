<?php
declare(strict_types=1);
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function url(string $path=''): string { return $GLOBALS['config']['url'] . $path; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf_token'] ?? '')) { http_response_code(419); exit('Invalid or expired request token. Please try again.'); } }
function flash(string $key, ?string $message=null): ?string { if ($message !== null) { $_SESSION['flash'][$key]=$message; return null; } $out=$_SESSION['flash'][$key]??null; unset($_SESSION['flash'][$key]); return $out; }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function status_badge(string $status): string { $map=['pending'=>'warning','approved'=>'info','assigned'=>'primary','collected'=>'secondary','delivered'=>'success','completed'=>'success','cancelled'=>'danger','active'=>'success','inactive'=>'secondary','available'=>'success','unavailable'=>'danger','confirmed'=>'success']; return '<span class="badge text-bg-'.($map[strtolower($status)]??'secondary').'">'.e(ucfirst(str_replace('_',' ',$status))).'</span>'; }
