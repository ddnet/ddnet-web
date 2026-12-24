<?php
require_once __DIR__ . "/skins_store.php";
editor_session("GET");
session_write_close();
header("Content-Type: application/json");

$skin_json = load_skins();

function expected_paths($skin) {
  $file = $skin->name . "." . $skin->imgtype;
  $paths = array();
  if($skin->type == "normal") {
    $paths[] = "../skin/" . $file;
    $paths[] = "../skin/uhd/" . $file;
    $paths[] = "../skin/community/" . $file;
    $paths[] = "../skin/community/uhd/" . $file;
  }
  else if($skin->type == "community") {
    $paths[] = "../skin/community/" . $file;
    $paths[] = "../skin/community/uhd/" . $file;
  }
  else if($skin->type == "template") {
    $paths[] = "../skin/template/" . $file;
    $paths[] = "../skin/template/uhd/" . $file;
  }
  return $paths;
}

$missing = array();
$expected = array();
$lower_names = array();
$case_conflicts = array();
$licenses = array();

foreach($skin_json->skins as $skin) {
  foreach(expected_paths($skin) as $path) {
    $expected[$path] = true;
    if(!file_exists($path)) {
      $missing[] = array("skin" => $skin->name, "path" => substr($path, 3));
    }
  }

  $lower = strtolower($skin->name);
  if(isset($lower_names[$lower]))
    $case_conflicts[] = array($lower_names[$lower], $skin->name);
  else
    $lower_names[$lower] = $skin->name;

  $license = $skin->license;
  if(!isset($licenses[$license]))
    $licenses[$license] = 0;
  ++$licenses[$license];
}

$orphans = array();
foreach(array("../skin", "../skin/uhd", "../skin/community", "../skin/community/uhd", "../skin/template", "../skin/template/uhd") as $dir) {
  foreach(glob($dir . "/*.png") as $path) {
    if(!isset($expected[$path]))
      $orphans[] = substr($path, 3);
  }
}

echo(json_encode(array(
  "skin_count" => count($skin_json->skins),
  "missing_files" => array_slice($missing, 0, 200),
  "missing_files_total" => count($missing),
  "orphan_files" => array_slice($orphans, 0, 200),
  "orphan_files_total" => count($orphans),
  "case_conflicts" => $case_conflicts,
  "licenses" => $licenses
)));
?>
