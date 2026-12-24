const weapons = {
  hammer:  { tile: [2, 1, 4, 3], size: 96, offset: [4, -20], attach: -0.10 },
  gun:     { tile: [2, 4, 4, 2], size: 64, offset: [32, 4], grip: [-15, 4, -0.75] },
  shotgun: { tile: [2, 6, 8, 2], size: 96, offset: [24, -2], grip: [-5, 4, -0.5] },
  grenade: { tile: [2, 8, 7, 2], size: 96, offset: [24, -2], grip: [-4, 7, -0.5] },
  laser:   { tile: [2, 12, 7, 3], size: 92, offset: [24, -2] },
  ninja:   { tile: [2, 10, 8, 2], size: 96, offset: [0, 0], attach: -0.25 }
};

export function aim(dx, dy, previous = [1, 0]) {
  const length = Math.hypot(dx, dy);
  return length > 0 && Number.isFinite(length) ? [dx / length, dy / length] : previous;
}

export function weaponPose(weapon, direction) {
  if(weapon === "none")
    return null;
  const { tile, size, offset, attach, grip } = weapons[weapon];
  const [dx, dy] = direction;
  const side = dx < 0 ? -1 : 1;
  const angle = Math.atan2(dy, dx);
  const scale = size / Math.hypot(tile[2], tile[3]);
  const pose = {
    tile, width: tile[2] * scale, height: tile[3] * scale,
    x: offset[0] * dx, y: offset[0] * dy + offset[1],
    rotation: angle, flip: dx < 0, hand: null
  };
  if(attach !== undefined) {
    pose.x = dx < 0 ? -offset[0] : 0;
    pose.y = offset[1];
    pose.rotation = -Math.PI / 2 + side * attach * 2 * Math.PI;
  }
  if(grip) {
    const [along, across, turn] = grip;
    pose.hand = {
      x: pose.x + dx * (1 + along) - side * dy * across,
      y: pose.y + dy * (1 + along) + side * dx * across,
      rotation: angle + side * turn * Math.PI
    };
  }
  return pose;
}

// Legacy packed HSL uses ColorHSLA::DARKEST_LGT of 0.5.
function tint(packed) {
  const hue = ((packed >> 16) & 255) * 6 / 255;
  const saturation = ((packed >> 8) & 255) / 255;
  const light = 0.5 + (packed & 255) / 510;
  return [0, 8, 4].map(phase => {
    const channel = (phase + 2 * hue) % 12;
    return light - saturation * (1 - light) * Math.max(-1, Math.min(channel - 3, 9 - channel, 1));
  });
}

export function recolor(source, body, feet) {
  const {width, height} = source;
  const data = source.data.slice();
  const bodyTint = tint(body);
  const feetTint = tint(feet);
  const counts = new Uint32Array(256);
  const unit = width / 8;
  for(let offset = 0; offset < data.length; offset += 4) {
    const grey = Math.trunc((2126 * data[offset] + 7152 * data[offset + 1] + 722 * data[offset + 2]) / 10000);
    data[offset] = grey;
    if(offset < width * 12 * unit && offset / 4 % width < 3 * unit && data[offset + 3] > 128)
      counts[grey]++;
  }
  let weight = 1;
  for(let value = 2; value < 256; value++)
    if(counts[value] > counts[weight])
      weight = value;

  for(let row = 0; row < height; row++) {
    for(let column = 0; column < width; column++) {
      const offset = (row * width + column) * 4;
      let grey = data[offset];
      if(column < 3 * unit && row < 3 * unit)
        grey = Math.trunc(grey <= weight ? grey / weight * 192 : (grey - weight) / (255 - weight) * 63 + 192);
      const color = column >= 6 * unit && row >= unit && row < 3 * unit ? feetTint : bodyTint;
      for(let channel = 0; channel < 3; channel++)
        data[offset + channel] = grey * color[channel];
    }
  }
  return new ImageData(data, width, height);
}

const eyeColumns = { normal: 2, angry: 3, pain: 4, happy: 5, dead: 6, surprise: 7, blink: 2 };

function sprite(ctx, image, tile, x, y, width, height, rotation = 0, flipX = false, flipY = false) {
  const unit = (image.naturalWidth || image.width) / 8;
  ctx.save();
  ctx.translate(x, y);
  if(rotation) ctx.rotate(rotation);
  if(flipX || flipY) ctx.scale(flipX ? -1 : 1, flipY ? -1 : 1);
  ctx.drawImage(image, tile[0] * unit, tile[1] * unit, tile[2] * unit, tile[3] * unit,
    -width / 2, -height / 2, width, height);
  ctx.restore();
}

function drawWeapon(ctx, images, weapon, direction) {
  const pose = weaponPose(weapon, direction);
  if(!pose || !images.game) return;

  sprite(ctx, images.game, pose.tile.map(value => value / 4), pose.x, pose.y,
    pose.width, pose.height, pose.rotation, false, pose.flip);
  if(pose.hand) {
    const {x, y, rotation} = pose.hand;
    for(const column of [7, 6])
      sprite(ctx, images.skin, [column, 0, 1, 1], x, y, 20, 20, rotation);
  }
}

function drawTee(ctx, skin, direction, eye) {
  const [dx, dy] = direction;
  for(const outline of [true, false]) {
    const foot = [6, outline ? 2 : 1, 2, 1];
    sprite(ctx, skin, foot, -7, 10, 64, 32);
    sprite(ctx, skin, [outline ? 3 : 0, 0, 3, 3], 0, -4, 64, 64);
    if(!outline) {
      const separation = (0.075 - 0.01 * Math.abs(dx)) * 64;
      const height = eye === "blink" ? 9.6 : 25.6;
      for(const side of [-1, 1])
        sprite(ctx, skin, [eyeColumns[eye], 3, 1, 1], dx * 8 + side * separation,
          -4 + (-0.05 + dy * 0.1) * 64, 25.6, height, 0, side > 0);
    }
    sprite(ctx, skin, foot, 7, 10, 64, 32);
  }
}

export function drawChoice(canvas, skin, game, eye, weapon) {
  const ctx = canvas.getContext("2d");
  ctx.save();
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  ctx.translate(canvas.width / 2, canvas.height / 2);
  if(eye) {
    ctx.scale(1.35, 1.35);
    ctx.translate(0, 5);
    drawTee(ctx, skin, [0.55, 0], eye);
  } else if(game) {
    const {tile, width, height} = weaponPose(weapon, [1, 0]);
    const scale = Math.min(87 / width, 59 / height);
    sprite(ctx, game, tile.map(value => value / 4), 0, 0, width * scale, height * scale);
  }
  ctx.restore();
}

export function sceneOrigin(width, height, zoom) {
  const scale = width * 43 / (1200 * 32) * zoom;
  const floor = height * 0.68;
  return {scale, floor, centerY: floor - 14 * scale};
}

export function drawScene(ctx, images, pose, viewport) {
  const {width, height, ratio} = viewport;
  const zoom = pose.zoom;
  const {scale, floor, centerY} = sceneOrigin(width, height, zoom);
  ctx.save();
  ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
  ctx.fillStyle = "#35445a";
  ctx.fillRect(0, 0, width, height);
  if(images.map)
    ctx.drawImage(images.map, width / 2 * (1 - zoom), floor * (1 - zoom), width * zoom, height * zoom);

  ctx.translate(width / 2, centerY);
  ctx.scale(scale, scale);
  drawWeapon(ctx, images, pose.weapon, pose.direction);
  drawTee(ctx, images.skin, pose.direction, pose.eye);
  ctx.restore();

  if(pose.nameplate) {
    ctx.save();
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    const size = 28 * scale;
    ctx.font = size + 'px "DDNet Sans", "DejaVu Sans", sans-serif';
    ctx.textAlign = "left";
    ctx.textBaseline = "alphabetic";
    const bounds = ctx.measureText(pose.nameplate);
    const inkWidth = bounds.actualBoundingBoxLeft + bounds.actualBoundingBoxRight;
    const fit = Math.min(1, width * 0.94 / Math.max(1, inkWidth));
    const left = width / 2 + (bounds.actualBoundingBoxLeft - bounds.actualBoundingBoxRight) * fit / 2;
    const baseline = centerY - (36 + 12) * scale;
    ctx.lineJoin = "round";
    ctx.lineWidth = 4 * scale;
    ctx.strokeStyle = "rgba(0, 0, 0, 0.5)";
    ctx.fillStyle = "#fff";
    ctx.strokeText(pose.nameplate, left, baseline, bounds.width * fit);
    ctx.fillText(pose.nameplate, left, baseline, bounds.width * fit);
    ctx.restore();
  }
}
