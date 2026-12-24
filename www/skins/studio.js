import { aim, drawChoice, drawScene, recolor, sceneOrigin } from "./studio-render.js";

export function initialPose() {
  return {
    weapon: "none", eye: "normal", direction: [1, 0], map: "dm1", zoom: 1,
    nameplate: true, custom: false, body: [142, 190, 80], feet: [19, 215, 72]
  };
}

export function pointerAim(rect, x, y, pose) {
  const {centerY} = sceneOrigin(rect.width, rect.height, pose.zoom);
  return aim(x - rect.left - rect.width / 2, y - rect.top - centerY, pose.direction);
}

export function colorCode([hue, saturation, light]) {
  return (hue << 16) | (saturation << 8) | light;
}

export function sceneFilename(name) {
  return name.replace(/[\\/:*?"<>|]/g, "-") + "-preview.png";
}

async function loadImage(url) {
  const image = new Image();
  image.src = url;
  await image.decode();
  return image;
}

export async function loadSkin(options, signal, load = loadImage) {
  for(const url of [options.uhd, options.standard]) {
    if(signal.aborted) return null;
    if(!url) continue;
    try {
      const image = await load(url);
      if(signal.aborted) return null;
      return {image, uhd: url === options.uhd};
    } catch(error) {
      if(signal.aborted) return null;
      if(url === options.standard) throw error;
    }
  }
}

export function frameQueue(signal, draw, clock = window) {
  let frame = null;
  signal.addEventListener("abort", () => {
    if(frame !== null) clock.cancelAnimationFrame(frame);
  }, {once: true});
  return () => {
    if(signal.aborted || frame !== null) return;
    frame = clock.requestAnimationFrame(() => {
      frame = null;
      if(!signal.aborted) draw();
    });
  };
}

function controls() {
  return `
    <div class="studio-stage">
      <canvas class="studio-scene" tabindex="0" aria-label="Skin preview. Aim with the pointer or arrow keys."></canvas>
      <div class="studio-tools">
        <select aria-label="Background" data-map>
          <option value="dm1">DM1</option><option value="ctf1">CTF1</option><option value="">Neutral</option>
        </select>
        <div class="studio-pair">
          <button type="button" data-zoom="1">Game scale</button>
          <button type="button" data-zoom="2.3">Close-up</button>
        </div>
        <label><input class="skin-switch" type="checkbox" role="switch" data-plate> Nameplate</label>
        <span data-resolution role="status">Loading skin...</span>
      </div>
    </div>
    <div class="studio-panel">
      <div><div class="studio-row"><strong>Expression</strong><span data-current="eye"></span></div>
        <div class="studio-choices" role="group" aria-label="Expression" data-group="eye"></div></div>
      <div><div class="studio-row"><strong>Weapon</strong><span data-current="weapon"></span></div>
        <div class="studio-choices" role="group" aria-label="Weapon" data-group="weapon"></div></div>
      <div class="studio-colors">
        <div class="studio-row"><label><input class="skin-switch" type="checkbox" role="switch" data-custom> Custom colors</label>
          <button class="studio-link" type="button" data-reset>Reset preview</button></div>
        <div data-palette hidden>
          <div class="studio-pair" role="group" aria-label="Color target">
            <button type="button" data-part="body"><i></i>Body</button>
            <button type="button" data-part="feet"><i></i>Feet</button>
          </div>
          <div data-sliders></div>
          <div class="studio-row"><label>DDNet code <input type="number" min="0" max="16777215" data-code></label>
            <button type="button" data-copy-colors>Copy colors</button></div>
        </div>
      </div>
    </div>
    <details class="studio-credit"><summary>Art credits</summary>Scene art by Teeworlds and DDNet contributors under <a href="https://creativecommons.org/licenses/by-sa/3.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 3.0</a></details>`;
}

function choiceGroup(root, key, values, choose) {
  const group = root.querySelector('[data-group="' + key + '"]');
  for(const value of values) {
    const button = document.createElement("button");
    button.type = "button";
    button.dataset.value = value;
    button.title = value[0].toUpperCase() + value.slice(1);
    button.setAttribute("aria-label", button.title);
    if(value === "none") button.textContent = "None";
    else button.innerHTML = '<canvas width="96" height="72" aria-hidden="true"></canvas>';
    button.onclick = () => choose(key, value);
    group.append(button);
  }
  return group;
}

function tintedSkin(image, pose, buffer) {
  if(!pose.custom) return image;
  if(!buffer.original) {
    buffer.canvas = document.createElement("canvas");
    buffer.canvas.width = image.naturalWidth;
    buffer.canvas.height = image.naturalHeight;
    buffer.ctx = buffer.canvas.getContext("2d");
    buffer.ctx.drawImage(image, 0, 0);
    buffer.original = buffer.ctx.getImageData(0, 0, buffer.canvas.width, buffer.canvas.height);
  }
  const body = colorCode(pose.body);
  const feet = colorCode(pose.feet);
  if(body !== buffer.body || feet !== buffer.feet) {
    buffer.ctx.putImageData(recolor(buffer.original, body, feet), 0, 0);
    buffer.body = body;
    buffer.feet = feet;
  }
  return buffer.canvas;
}

function colorControls(host, pose, update) {
  const sliders = host.querySelector("[data-sliders]");
  const code = host.querySelector("[data-code]");
  const names = ["Hue", "Saturation", "Lightness"];
  let part = "body";
  for(const [index, label] of names.entries()) {
    const row = document.createElement("label");
    row.innerHTML = label + '<input type="range" min="0" max="255"><output></output>';
    row.querySelector("input").oninput = event => {
      pose[part][index] = Number(event.target.value);
      sync();
      update();
    };
    sliders.append(row);
  }
  const buttons = host.querySelectorAll("[data-part]");
  for(const button of buttons) button.onclick = () => {
    part = button.dataset.part;
    sync();
  };
  code.onchange = () => {
    if(code.value && code.validity.valid) {
      const value = Number(code.value);
      pose[part] = [value >> 16, (value >> 8) & 255, value & 255];
      update();
    }
    sync();
  };
  function sync() {
    host.querySelector("[data-palette]").hidden = !pose.custom;
    for(const button of buttons) {
      const [hue, saturation, light] = pose[button.dataset.part];
      button.querySelector("i").style.background = "hsl(" + hue * 360 / 255 + " " + saturation * 100 / 255 + "% " + (50 + light * 50 / 255) + "%)";
      button.setAttribute("aria-pressed", part === button.dataset.part);
    }
    for(const [index, row] of Array.from(sliders.children).entries()) {
      row.querySelector("input").value = pose[part][index];
      row.querySelector("output").value = pose[part][index];
    }
    code.value = colorCode(pose[part]);
  }
  return sync;
}

export function mountStudio(host, options) {
  const controller = new AbortController();
  const {signal} = controller;
  const pose = initialPose();
  const buffer = {};
  const images = {};
  const find = selector => host.querySelector(selector);
  host.innerHTML = controls();
  const scene = find(".studio-scene");
  options.actions.innerHTML = '<button type="button" data-copy-name>Copy skin name</button>' +
    '<button type="button" data-export disabled>Save preview PNG</button>';
  const save = options.actions.querySelector("[data-export]");
  const resolution = find("[data-resolution]");
  const mapPicker = find("[data-map]");
  const assets = new URL("studio-assets/", import.meta.url);
  const queue = frameQueue(signal, paint);
  const eyes = choiceGroup(host, "eye", ["normal", "angry", "pain", "happy", "dead", "surprise", "blink"], choose);
  const weapons = choiceGroup(host, "weapon", ["none", "hammer", "gun", "shotgun", "grenade", "laser", "ninja"], choose);
  const syncColors = colorControls(host, pose, refreshChoices);
  let currentSkin;
  let mapLoading = false;
  let refreshIcons = true;

  function choose(key, value) {
    pose[key] = value;
    sync();
  }

  function sync() {
    for(const group of [eyes, weapons]) {
      const key = group.dataset.group;
      for(const button of group.children) {
        const selected = button.dataset.value === pose[key];
        button.setAttribute("aria-pressed", selected);
        if(selected) find('[data-current="' + key + '"]').textContent = button.title;
      }
    }
    for(const button of host.querySelectorAll("[data-zoom]"))
      button.setAttribute("aria-pressed", pose.zoom === Number(button.dataset.zoom));
    find("[data-plate]").checked = pose.nameplate;
    find("[data-custom]").checked = pose.custom;
    mapPicker.value = pose.map;
    syncColors();
    queue();
  }

  function refreshChoices() {
    refreshIcons = true;
    queue();
  }

  function render(canvas, width, ratio) {
    const height = width / 2;
    const pixels = Math.round(width * ratio);
    if(canvas.width !== pixels || canvas.height !== Math.round(pixels / 2)) {
      canvas.width = pixels;
      canvas.height = Math.round(pixels / 2);
    }
    drawScene(canvas.getContext("2d"), images, {...pose, nameplate: pose.nameplate ? options.name : ""},
      {width, height, ratio});
  }

  function paint() {
    if(!currentSkin || !scene.clientWidth) return;
    images.skin = tintedSkin(currentSkin, pose, buffer);
    if(refreshIcons) {
      for(const button of eyes.children)
        drawChoice(button.firstChild, images.skin, null, button.dataset.value);
      refreshIcons = false;
    }
    render(scene, scene.clientWidth, window.devicePixelRatio || 1);
    save.disabled = mapLoading;
  }

  async function changeMap(name) {
    pose.map = name;
    mapLoading = !!name;
    save.disabled = true;
    images.map = null;
    queue();
    if(!name) return;
    try {
      const image = await loadImage(new URL(name + ".png", assets));
      if(signal.aborted || pose.map !== name) return;
      images.map = image;
    } catch {
      if(signal.aborted || pose.map !== name) return;
      pose.map = mapPicker.value = "";
      options.notify("Map unavailable. Showing a neutral background.", "warning");
    }
    mapLoading = false;
    queue();
  }

  async function copy(value, message) {
    try {
      await navigator.clipboard.writeText(value);
      if(!signal.aborted) options.notify(message);
    } catch {
      if(!signal.aborted) options.notify("Could not copy. Check clipboard permissions.", "error");
    }
  }

  scene.onpointerdown = scene.onpointermove = event => {
    pose.direction = pointerAim(scene.getBoundingClientRect(), event.clientX, event.clientY, pose);
    queue();
  };
  host.closest(".studio-open").addEventListener("keydown", event => {
    if(event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey ||
        event.target.isContentEditable || event.target.closest("input, select, textarea"))
      return;
    const directions = {ArrowLeft: [-1, 0], ArrowRight: [1, 0], ArrowUp: [0, -1], ArrowDown: [0, 1]};
    if(!directions[event.key]) return;
    event.preventDefault();
    pose.direction = directions[event.key];
    queue();
  }, {signal});
  mapPicker.onchange = () => changeMap(mapPicker.value);
  for(const button of host.querySelectorAll("[data-zoom]"))
    button.onclick = () => choose("zoom", Number(button.dataset.zoom));
  find("[data-plate]").onchange = event => choose("nameplate", event.target.checked);
  find("[data-custom]").onchange = event => {
    refreshIcons = true;
    choose("custom", event.target.checked);
  };
  find("[data-reset]").onclick = () => {
    const previous = pose.map;
    Object.assign(pose, initialPose());
    if(pose.map !== previous) changeMap(pose.map);
    refreshIcons = true;
    sync();
  };
  options.actions.querySelector("[data-copy-name]").onclick = () => copy(options.name, "Copied " + options.name);
  find("[data-copy-colors]").onclick = () => copy(
    "player_use_custom_color 1\nplayer_color_body " + colorCode(pose.body) + "\nplayer_color_feet " + colorCode(pose.feet),
    "Copied DDNet color settings");
  save.onclick = () => {
    const failed = () => options.notify("Could not save this preview.", "error");
    try {
      const output = document.createElement("canvas");
      paint();
      render(output, 1200, 2);
      const context = output.getContext("2d");
      context.fillStyle = "rgba(10, 16, 25, 0.78)";
      context.fillRect(0, output.height - 44, output.width, 44);
      context.font = "22px sans-serif";
      context.fillStyle = "#fff";
      context.fillText(options.credit, 20, output.height - 14, 1080);
      context.textAlign = "right";
      context.fillText("Scene adapted from Teeworlds and DDNet (creativecommons.org/licenses/by-sa/3.0/)", output.width - 20, output.height - 14, 1240);
      output.toBlob(blob => {
        if(signal.aborted) return;
        if(blob) options.save(blob, sceneFilename(options.name));
        else failed();
      }, "image/png");
    } catch { failed(); }
  };

  document.fonts.load('28px "DDNet Sans"').then(queue).catch(() => {
    if(!signal.aborted) options.notify("Nameplate font unavailable. Using the browser font.", "warning");
  });
  const observer = new ResizeObserver(queue);
  observer.observe(scene);
  window.addEventListener("resize", queue, {signal});
  sync();
  changeMap(pose.map);
  for(const button of weapons.children)
    button.disabled = button.dataset.value !== "none";
  loadImage(new URL("game.png", assets)).then(game => {
    if(signal.aborted) return;
    images.game = game;
    for(const button of weapons.children) {
      button.disabled = false;
      if(button.dataset.value !== "none")
        drawChoice(button.firstChild, null, game, null, button.dataset.value);
    }
  }).catch(() => {
    if(!signal.aborted) options.notify("Weapon previews unavailable.", "warning");
  });
  loadSkin(options, signal).then(result => {
    if(!result) return;
    currentSkin = result.image;
    resolution.textContent = (result.uhd ? "UHD" : "Standard") + " (" + currentSkin.naturalWidth + " x " + currentSkin.naturalHeight + ")";
    queue();
  }).catch(() => {
    if(!signal.aborted) resolution.textContent = "Skin unavailable. Original downloads are below.";
  });

  return () => {
    controller.abort();
    observer.disconnect();
    host.replaceChildren();
  };
}
