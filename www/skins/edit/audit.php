<?php
require_once __DIR__ . "/skins_store.php";
editor_session("GET");
session_write_close();
header("Content-Type: application/json");

$log = @fopen(__DIR__ . "/audit.log", "rb");
$tail = "";
if($log) {
  $offset = fstat($log)["size"];
  $newlines = 0;
  while($offset > 0 && $newlines <= 100) {
    $length = min(8192, $offset);
    $offset -= $length;
    if(fseek($log, $offset) !== 0)
      break;
    $chunk = fread($log, $length);
    if($chunk === false || $chunk === "")
      break;
    $newlines += substr_count($chunk, "\n");
    $tail = $chunk . $tail;
  }
  fclose($log);
}
$lines = array_slice(explode("\n", rtrim($tail)), -100);

$entries = array();
foreach($lines as $line) {
  $entry = json_decode($line);
  if($entry !== null)
    $entries[] = $entry;
}
echo(json_encode(array("entries" => array_reverse($entries))));
?>
