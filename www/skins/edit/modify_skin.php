<?php
require_once __DIR__ . "/skins_store.php";

editor_session("POST");

header("Content-Type: application/json");
$g_messages = [];
$g_ok = true;
$fp = lock_skins();
if(!$fp)
  editor_error(500, "Cannot lock the skin catalog");
$skin_json = load_skins();

function add_message($echostr, $level) {
  $GLOBALS["g_messages"][] = ["level" => $level, "text" => $echostr];
  if($level == "error")
    $GLOBALS["g_ok"] = false;
}

function textarea_echo($echostr, $type = 0) {
  add_message($echostr, $type == 0 ? "info" : ($type == 1 ? "error" : "warning"));
}

function result_echo($echostr) {
  add_message($echostr, "result");
}

function textarea_die() {
  unlock_skins($GLOBALS["fp"]);
  exit(json_encode(["ok" => $GLOBALS["g_ok"], "messages" => $GLOBALS["g_messages"]]));
}

function remove_image($path) {
  if(file_exists($path) && !@unlink($path))
    textarea_echo("An old image could not be removed. Check the health panel.", 2);
}

function check_image_props($imgprops) {
  return $imgprops[0] % 8 == 0 && $imgprops[1] % 4 == 0 && $imgprops[0] / 2 == $imgprops[1];
}

function DoSkinAction(&$skin_json) {
  foreach($_POST as $value) {
    if(!is_string($value))
      editor_error(400, "Invalid form field");
  }
  $skinaction = $_POST["modifyaction"] ?? "";
  $upload = $_FILES["image"] ?? null;
  $skinname = $upload["name"] ?? $_POST["skin_name"] ?? "";
  if(!in_array($skinaction, ["add", "delete"], true) || !is_string($skinname)
      || strlen($skinname) <= 4 || !str_ends_with($skinname, ".png")
      || strpbrk($skinname, "/\\\\:") !== false || strpos($skinname, chr(0)) !== false)
    editor_error(400, "Invalid action or skin filename");
  $skinisuhd = in_array($_POST["skinisuhd"] ?? "", ["true", "1", "on"], true);

  if($skinaction == "add") {
    if(!array_key_exists("creator", $_POST) || !array_key_exists("skin_pack", $_POST) || !array_key_exists("skin_type", $_POST) || !array_key_exists("skin_license", $_POST) ||
      !array_key_exists("skin_part", $_POST) || !array_key_exists("game_version", $_POST)) {
      textarea_echo("creator, skin pack, skin type, skin part or game version missing", 1);
      textarea_die();
    }

    if($upload) {
      if($upload["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($upload["tmp_name"]))
        editor_error(400, "Invalid upload");
      $skinname_tmp = $upload["tmp_name"];
    } else {
      $index = find_skin($skin_json->skins, substr($skinname, 0, -4));
      if($index < 0 || $skinisuhd)
        editor_error(400, "Metadata edits require an existing standard skin");
      $skinname_tmp = skin_dirs($skin_json->skins[$index]->type)[0] . $skinname;
    }

    $skintype = $_POST["skin_type"];
    $skinlicense = $_POST["skin_license"];

    $skinbodypart = $_POST["skin_part"];
    $skingameversion = $_POST["game_version"];

    $skincreator = $_POST["creator"];
    $skinpack = $_POST["skin_pack"];
    $skincreatedate = date("Y-m-d");

    $skintags_provided = array_key_exists("skin_tags", $_POST);
    $skintags = $skintags_provided ? parse_skin_tags($_POST["skin_tags"], $rejected_tags) : array();
    if($skintags_provided && count($rejected_tags) > 0)
      textarea_echo("ignored tag(s): \"".implode("\", \"", $rejected_tags)."\", ".tag_rules_hint(), 2);

    if($skintype != "normal" && $skintype != "community") {
      textarea_echo("skin type must be \"normal\" or \"community\"", 1);
      textarea_die();
    }

    if($skinlicense == "") {
      textarea_echo("skin must contain a license (or unknown)", 1);
      textarea_die();
    }

    if($skinbodypart != "full") {
      textarea_echo("skin body part must be \"full\"", 1);
      textarea_die();
    }

    if($skingameversion != "tw-0.6") {
      textarea_echo("skin game version must be \"tw-0.6\"", 1);
      textarea_die();
    }

    $props = @getimagesize($skinname_tmp);
    $imgispng = $props && $props[2] === IMAGETYPE_PNG;
    $imgiscorrectratio = $imgispng && check_image_props($props);
    $fullskinname = $skinname;
    $skinname = substr($skinname, 0, -4);
    $imgcontainsslash = str_contains($skinname, "/") || str_contains($skinname, "\"") || str_contains($skinname, ",");
    $creatorcontainsslash = str_contains($skincreator, "/");
    $skinpackcontainsslash = str_contains($skinpack, "/");

    $inserterror = !$imgiscorrectratio || $imgcontainsslash || $creatorcontainsslash || $skinpackcontainsslash;

    if($inserterror) {
      if(!$imgispng) {
        textarea_echo("file must be a png image", 1);
      }
      if(!$imgiscorrectratio) {
        textarea_echo("image width must be divisible by 8, the height by 4, the aspect ratio between width and height must be 2:1 (stricter rules than the client might accept)", 1);
      }
      if($imgcontainsslash) {
        textarea_echo("skinname must not contain / or , or \"", 1);
      }
      if($creatorcontainsslash) {
        textarea_echo("creator must not contain /", 1);
      }
      if($skinpackcontainsslash) {
        textarea_echo("skinpack must not contain /", 1);
      }
    }
    else {
      $skinindexcasenotmatching = find_skin_other_case($skin_json->skins, $skinname);
      if($skinindexcasenotmatching != -1) {
        textarea_echo("A skin with the name \"".$skin_json->skins[$skinindexcasenotmatching]->name."\" already exists", 1);
        textarea_die();
      }

      $skinindex = find_skin($skin_json->skins, $skinname);
      $existing = $skinindex != -1 ? $skin_json->skins[$skinindex] : null;

      if($existing == null && $skinisuhd) {
        textarea_echo("an UHD skin was requested to be added, but no previous non UHD skin was added, please upload a non UHD skin first.", 1);
        textarea_die();
      }

      $existing_tags = $existing != null ? tags_of($existing) : array();
      $finaltags = $skintags_provided ? $skintags : $existing_tags;
      $had_uhd = ($existing != null && isset($existing->hd->uhd) && $existing->hd->uhd == true);
      $type_changed = ($existing != null && $existing->type != $skintype);

      if($type_changed && $skinisuhd) {
        textarea_echo("you changed the skin's type from \"".$existing->type."\" to \"$skintype\", but also selected UHD as option, change the primary skin first before changing the HD skin", 1);
        textarea_die();
      }

      $image_data = null;
      if($upload || $type_changed) {
        $image_data = file_get_contents($skinname_tmp);
        if($image_data === false || $image_data === "")
          editor_error(500, "Cannot read the skin image");
      }

      $changed = array();
      $was = array();
      $rewrite_files = $image_data !== null;
      if($existing != null) {
        if($existing->creator != $skincreator) {
          $changed[] = "creator";
          $was["creator"] = $existing->creator;
        }
        if($existing->skinpack != $skinpack) {
          $changed[] = "skinpack";
          $was["skinpack"] = $existing->skinpack;
        }
        if($existing->license != $skinlicense) {
          $changed[] = "license";
          $was["license"] = $existing->license;
        }
        if($type_changed) {
          $changed[] = "type";
          $was["type"] = $existing->type;
        }
        if($existing_tags !== $finaltags) {
          $changed[] = "tags";
          $was["tags"] = implode(",", $existing_tags);
        }
        if($skinisuhd && !$had_uhd) {
          $changed[] = "uhd";
          $was["uhd"] = false;
        }

        if($upload && !$type_changed) {
          $rewrite_files = false;
          foreach(upload_paths($skintype, $fullskinname, $skinisuhd, $had_uhd) as $path) {
            if(!file_exists($path) || file_get_contents($path) !== $image_data) {
              $rewrite_files = true;
              break;
            }
          }
          if($rewrite_files)
            $changed[] = $skinisuhd ? "hd image" : "image";
        }

        if(count($changed) == 0) {
          result_echo("no changes for \"$skinname\"");
          return;
        }
      }

      if($existing != null) {
        $skincreatedate = $existing->date;
        if($type_changed && $had_uhd)
          textarea_echo("Changing the skin type also removes the UHD variant.", 2);

        array_splice($skin_json->skins, $skinindex, 1);
      }

      $skinindex =
      array_push(
            $skin_json->skins,
            (object) [
              "name" => $skinname,
              "type" => $skintype,
              "hd" => (object) [
                  "uhd" => $skinisuhd || ($had_uhd && !$type_changed)
              ],
              "creator" => $skincreator,
              "license" => $skinlicense,
              "bodypart" => $skinbodypart,
              "gameversion" => $skingameversion,
              "date" => $skincreatedate,
              "skinpack" => $skinpack,
              "imgtype" => "png"
            ]
      ) - 1;
      set_tags($skin_json->skins[$skinindex], $finaltags);

      $paths = $rewrite_files
        ? upload_paths($skintype, $fullskinname, $skinisuhd, $skin_json->skins[$skinindex]->hd->uhd)
        : [];
      if(!save_skin_images($skin_json, $paths, $image_data))
        editor_error(500, "Could not save the skin");
      if($type_changed) {
        $old_paths = upload_paths($existing->type, $fullskinname, false, false);
        foreach(array_diff($old_paths, $paths) as $path)
          remove_image($path);
      }

      $details = array(
        "creator" => $skincreator,
        "skinpack" => $skinpack,
        "license" => $skinlicense,
        "type" => $skintype,
        "uhd" => $skin_json->skins[$skinindex]->hd->uhd,
        "tags" => implode(",", $finaltags)
      );
      if($existing != null) {
        $details["changed"] = implode(", ", $changed);
        if(count($was) > 0)
          $details["was"] = $was;
      }
      audit_log($existing != null ? "update" : "add", $skinname, $details);

      if($existing != null)
        result_echo("updated \"$skinname\" (".implode(", ", $changed).")");
      else
        result_echo("added \"$skinname\"");
    }
  }
  else if($skinaction == "delete") {
    $fullskinname = $skinname;
    $skinname = substr($skinname, 0, -4);
    $skinindex = find_skin($skin_json->skins, $skinname);
    if($skinindex == -1) {
      textarea_echo("\"$skinname\" is not in the database", 2);
      return;
    }

    $existing = $skin_json->skins[$skinindex];
    array_splice($skin_json->skins, $skinindex, 1);
    if(!save_skins($skin_json))
      editor_error(500, "Could not save the catalog");
    foreach(upload_paths($existing->type, $fullskinname, false, false) as $path)
      remove_image($path);
    audit_log("delete", $skinname);

    result_echo("deleted \"$skinname\"");
  }
}

DoSkinAction($skin_json);
textarea_die();

?>
