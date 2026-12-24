<?php
require_once __DIR__ . "/skins_store.php";

editor_session("POST");
header("Content-Type: application/json");
header("Cache-Control: no-store");

$messages = array();
$ok = true;

function say($text, $level = "result") {
  $GLOBALS["messages"][] = array("level" => $level, "text" => $text);
  if($level == "error")
    $GLOBALS["ok"] = false;
}

function reply($changed = 0) {
  echo(json_encode(array("ok" => $GLOBALS["ok"], "messages" => $GLOBALS["messages"], "changed" => $changed)));
  die();
}

$op = isset($_POST["op"]) ? $_POST["op"] : "";
if(!in_array($op, array("add", "remove", "edit", "rename", "delete"), true)) {
  say("unknown tag operation", "error");
  reply();
}

$fp = lock_skins();
if(!$fp) {
  say("cannot lock skins lock, maybe someone else is modifying right now.", "error");
  reply();
}

$skin_json = load_skins();
$touched = 0;
$capped = array();

if($op == "add" || $op == "remove" || $op == "edit") {
  // One JSON field avoids PHP's max_input_vars limit.
  $names = json_decode(isset($_POST["skins"]) ? $_POST["skins"] : "[]", true);
  if(!is_array($names) || count($names) == 0) {
    unlock_skins($fp);
    say("no skins selected", "error");
    reply();
  }

  $tags = parse_skin_tags(isset($_POST["tags"]) ? $_POST["tags"] : "", $rejected);
  if(count($rejected) > 0)
    say("ignored tag(s): \"".implode("\", \"", $rejected)."\", ".tag_rules_hint(), "warning");
  $remove = $op == "remove" ? $tags : array();
  if($op == "edit") {
    $remove = parse_skin_tags(isset($_POST["remove"]) ? $_POST["remove"] : "", $invalid);
    if($rejected || $invalid || array_intersect($tags, $remove)) {
      unlock_skins($fp);
      say("invalid or conflicting tag changes", "error");
      reply();
    }
  }
  if(!$tags && !$remove) {
    unlock_skins($fp);
    say("no usable tag given", "error");
    reply();
  }

  $wanted = array();
  foreach($names as $name)
    $wanted[(string) $name] = true;

  $missing = count($wanted);
  foreach($skin_json->skins as $skin) {
    if(!isset($wanted[$skin->name]))
      continue;
    --$missing;

    $before = tags_of($skin);
    $after = array_values(array_diff($before, $remove));
    if($op != "remove") {
      foreach($tags as $tag) {
        if(in_array($tag, $after, true))
          continue;
        if(count($after) >= 15) {
          if($op == "edit") {
            unlock_skins($fp);
            say("No changes saved. A selected skin would exceed 15 tags.", "error");
            reply();
          }
          $capped[] = $skin->name;
          break;
        }
        $after[] = $tag;
      }
    }

    if($after !== $before) {
      set_tags($skin, $after);
      ++$touched;
    }
  }

  if($missing > 0 && $op == "edit") {
    unlock_skins($fp);
    say("No changes saved. Some selected skins are missing. Reload the catalog.", "error");
    reply();
  }
  if($missing > 0)
    say($missing." selected skin(s) are no longer in the database", "warning");

  $label = implode(", ", $tags);
  if($op == "edit")
    $label = implode(" ", array_merge(array_map(function($tag) { return "+".$tag; }, $tags),
      array_map(function($tag) { return "-".$tag; }, $remove)));
  if($touched == 0) {
    unlock_skins($fp);
    say("No tags changed for the selected skins.");
    reply();
  }

  if(!save_skins($skin_json)) {
    unlock_skins($fp);
    say("failed to save ".skins_file(), "error");
    reply();
  }
  audit_log("tag ".$op, $label, array("skins" => $touched));

  if(count($capped) > 0)
    say(count($capped)." skin(s) already had 15 tags and were left alone", "warning");
  say("Updated ".$touched." skin(s) with ".$label);
}
else {
  $tag = clean_tag(isset($_POST["tag"]) ? $_POST["tag"] : "");
  if($tag === "") {
    unlock_skins($fp);
    say("that tag name cannot be used, ".tag_rules_hint(), "error");
    reply();
  }

  $to = "";
  if($op == "rename") {
    $to = clean_tag(isset($_POST["to"]) ? $_POST["to"] : "");
    if($to === "") {
      unlock_skins($fp);
      say("that new tag name cannot be used, ".tag_rules_hint(), "error");
      reply();
    }
    if($to === $tag) {
      unlock_skins($fp);
      say("the new name is the same as the old one");
      reply();
    }
  }

  foreach($skin_json->skins as $skin) {
    $before = tags_of($skin);
    $at = array_search($tag, $before, true);
    if($at === false)
      continue;

    $after = $before;
    array_splice($after, $at, 1);
    if($op == "rename" && !in_array($to, $after, true))
      array_splice($after, $at, 0, array($to));

    set_tags($skin, $after);
    ++$touched;
  }

  if($touched == 0) {
    unlock_skins($fp);
    say("no skin carries the tag ".$tag);
    reply();
  }

  if(!save_skins($skin_json)) {
    unlock_skins($fp);
    say("failed to save ".skins_file(), "error");
    reply();
  }

  if($op == "rename") {
    audit_log("tag rename", $tag, array("to" => $to, "skins" => $touched));
    say("renamed ".$tag." to ".$to." on ".$touched." skin(s)");
  }
  else {
    audit_log("tag delete", $tag, array("skins" => $touched));
    say("removed ".$tag." from ".$touched." skin(s)");
  }
}

unlock_skins($fp);
reply($touched);
?>
