<?php
require_once __DIR__ . "/skins_store.php";

// Only the password-protected nginx location may supply SKIN_EDITOR_USER.
$user = $_SERVER["SKIN_EDITOR_USER"] ?? "";
if($user === "")
  editor_error(403, "Editor authentication required");
editor_session("POST", true);
if(!session_regenerate_id(true))
  editor_error(500, "Could not start editor session");
$_SESSION = ["editor" => $user, "expires" => time() + 8 * 3600];
if(!session_write_close())
  editor_error(500, "Could not save editor session");
header("Content-Type: application/json");
echo json_encode(["user" => $user]);
