<?php
require_once __DIR__ . "/skins_store.php";

$logout = $_SERVER["REQUEST_METHOD"] === "POST";
editor_session($logout ? "POST" : "GET");
header("Content-Type: application/json");
if($logout) {
  if(!session_destroy())
    editor_error(500, "Could not log out");
  $cookie = session_get_cookie_params();
  setcookie(session_name(), "", time() - 3600, $cookie["path"], "", $cookie["secure"], true);
  echo json_encode(["ok" => true]);
} else {
  echo json_encode(["user" => $_SESSION["editor"]]);
}
