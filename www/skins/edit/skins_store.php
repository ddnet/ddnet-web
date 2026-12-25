<?php

function skins_file() {
  return __DIR__ . "/../skin/skins.json";
}

function editor_error($status, $message) {
  http_response_code($status);
  header("Content-Type: application/json");
  exit(json_encode(["error" => $message]));
}

function editor_session($method, $login = false) {
  header("Cache-Control: no-store");
  header("X-Content-Type-Options: nosniff");
  $secure = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on";
  $host = $_SERVER["HTTP_HOST"] ?? "";
  if(!$secure && (!in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1"], true)
      || !in_array(explode(":", $host)[0], ["127.0.0.1", "localhost"], true)))
    editor_error(403, "HTTPS required");
  if($_SERVER["REQUEST_METHOD"] !== $method)
    editor_error(405, "Invalid request method");
  $origin = ($secure ? "https://" : "http://") . $host;
  if(($_SERVER["HTTP_X_REQUESTED_WITH"] ?? "") !== "XMLHttpRequest"
      || ($_SERVER["HTTP_ORIGIN"] ?? ($method === "GET" ? $origin : "")) !== $origin
      || ($_SERVER["HTTP_SEC_FETCH_SITE"] ?? "same-origin") !== "same-origin")
    editor_error(403, "Invalid editor request");

  session_name("SkinEditor");
  if(!$login && empty($_COOKIE[session_name()]))
    editor_error(401, "Sign in required");
  session_set_cookie_params(["path" => "/skins/edit/", "secure" => $secure,
    "httponly" => true, "samesite" => "Strict"]);
  if(!session_start(["use_strict_mode" => 1, "use_only_cookies" => 1]))
    editor_error(500, "Session unavailable");
  if(!$login && (empty($_SESSION["editor"]) || time() >= ($_SESSION["expires"] ?? 0))) {
    session_destroy();
    editor_error(401, "Sign in required");
  }
}

function lock_skins() {
  $fp = fopen(__DIR__ . "/skins.lock", "w");
  if(!$fp || !flock($fp, LOCK_EX))
    return false;
  return $fp;
}

function unlock_skins($fp) {
  if($fp) {
    flock($fp, LOCK_UN);
    fclose($fp);
  }
}

function load_skins() {
  $catalog = json_decode(@file_get_contents(skins_file()));
  if(!isset($catalog->version, $catalog->skins) || !is_array($catalog->skins))
    editor_error(500, "Cannot read the skin catalog");
  return $catalog;
}

// Called under the catalog lock. Keep the originals until the catalog succeeds.
function save_skin_images(&$catalog, $paths, $image) {
  $originals = [];
  $saved = false;
  try {
    foreach($paths as $path) {
      $dir = dirname($path);
      if(!is_dir($dir) && !@mkdir($dir, 0755, true))
        return false;
      $temp = $path . ".new";
      $backup = $path . ".previous";
      if(file_exists($backup) || is_link($path) || is_link($temp))
        return false;
      if(@file_put_contents($temp, $image) !== strlen($image)) {
        @unlink($temp);
        return false;
      }
      $exists = file_exists($path);
      if($exists && (!is_file($path) || !@rename($path, $backup))) {
        @unlink($temp);
        return false;
      }
      $originals[$path] = $exists;
      if(!@rename($temp, $path)) {
        @unlink($temp);
        return false;
      }
    }
    $saved = save_skins($catalog);
    return $saved;
  } finally {
    foreach($originals as $path => $exists) {
      if(!$saved && file_exists($path))
        unlink($path);
      if($exists) {
        if($saved)
          unlink($path . ".previous");
        else
          rename($path . ".previous", $path);
      }
    }
  }
}

function save_skins(&$skin_json) {
  $file = skins_file();
  $payload = json_encode($skin_json);
  $tmpname = $file . "." . getmypid() . ".tmp";
  if($payload === false || @file_put_contents($tmpname, $payload) !== strlen($payload) || !@rename($tmpname, $file)) {
    @unlink($tmpname);
    return false;
  }

  $backups_dir = __DIR__ . "/backups";
  if(!is_dir($backups_dir))
    mkdir($backups_dir);
  file_put_contents($backups_dir . "/skins-" . date("Ymd-His") . ".json", $payload);
  $backups = glob($backups_dir . "/skins-*.json");
  sort($backups);
  for($i = 0; $i < count($backups) - 40; ++$i)
    @unlink($backups[$i]);

  file_put_contents(__DIR__ . "/skins.json.bk", $payload);
  return true;
}

function audit_log($action, $subject, $details = array()) {
  $entry = array(
    "ts" => date("c"),
    "user" => $_SESSION["editor"],
    "action" => $action,
    "skin" => $subject
  );
  if(count($details) > 0)
    $entry["details"] = $details;
  file_put_contents(__DIR__ . "/audit.log", json_encode($entry) . "\n", FILE_APPEND | LOCK_EX);
}

function find_skin($skins, $name) {
  for($i = 0; $i < count($skins); ++$i) {
    if($skins[$i]->name === $name)
      return $i;
  }
  return -1;
}

function find_skin_other_case($skins, $name) {
  for($i = 0; $i < count($skins); ++$i) {
    if($skins[$i]->name !== $name && strtolower($skins[$i]->name) === strtolower($name))
      return $i;
  }
  return -1;
}

function skin_dirs($type) {
  if($type == "template")
    return array(__DIR__ . "/../skin/template/");
  if($type == "community")
    return array(__DIR__ . "/../skin/community/");
  return array(__DIR__ . "/../skin/", __DIR__ . "/../skin/community/");
}

function upload_paths($type, $filename, $is_uhd_upload, $has_uhd) {
  $paths = array();
  foreach(skin_dirs($type) as $dir) {
    if(!$is_uhd_upload)
      $paths[] = $dir . $filename;
    if($is_uhd_upload || !$has_uhd)
      $paths[] = $dir . "uhd/" . $filename;
  }
  return $paths;
}

function tags_of($skin) {
  return isset($skin->tags) ? array_values((array) $skin->tags) : array();
}

function set_tags($skin, $tags) {
  if(count($tags) > 0)
    $skin->tags = array_values($tags);
  else
    unset($skin->tags);
}

function clean_tag($raw) {
  $tag = preg_replace('/\s+/', ' ', strtolower(trim((string) $raw)));
  if(strlen($tag) > 30)
    $tag = rtrim(substr($tag, 0, 30));
  if(!preg_match('/^[a-z0-9][a-z0-9 _\-]*$/', $tag))
    return "";
  return $tag;
}

function parse_skin_tags($raw, &$rejected = null) {
  $out = array();
  $rejected = array();
  foreach(preg_split('/[,\n]+/', (string) $raw) as $piece) {
    $original = trim($piece);
    if($original === "")
      continue;
    $tag = clean_tag($original);
    if($tag === "") {
      $rejected[] = $original;
      continue;
    }
    if(in_array($tag, $out, true))
      continue;
    if(count($out) >= 15) {
      $rejected[] = $original;
      continue;
    }
    $out[] = $tag;
  }
  return $out;
}

function tag_rules_hint() {
  return "tags use lowercase letters, digits, spaces, _ or -, up to 30 characters and 15 tags per skin";
}
?>
