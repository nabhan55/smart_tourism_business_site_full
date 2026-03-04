<?php
function e(string $s) : string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function url(string $path) : string {
  if (defined('BASE_URL') && BASE_URL) return rtrim(BASE_URL,'/') . '/' . ltrim($path,'/');
  return $path;
}

function ensure_upload_dirs() : void {
  if (!is_dir(UPLOAD_SPOTS)) @mkdir(UPLOAD_SPOTS, 0775, true);
  if (!is_dir(UPLOAD_HOTELS)) @mkdir(UPLOAD_HOTELS, 0775, true);
}
?>