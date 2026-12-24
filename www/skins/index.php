---
layout: default
title: Skin Database - DDraceNetwork
---

<style>
  #contentblock, .skin-modal, .skin-bulkbar, .skin-toasts {
    --skin-line: color-mix(in srgb, var(--border) 68%, var(--bg-block));
    --skin-subtle: color-mix(in srgb, var(--fg) 75%, var(--bg-block));
    --skin-tint: color-mix(in srgb, var(--link) 9%, var(--bg-block));
    --skin-raised: var(--bg-raised, var(--bg-block));
  }
  #contentblock {
    min-height: 70vh;
    text-align: left;
    padding: clamp(12px, 2vw, 26px);
  }
  .skin-toolbar, .skin-facets, .skin-heading, .skin-types, .skin-sort,
  #skin_download_link {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
  }
  .skin-toolbar {
    gap: 12px 24px;
    margin-bottom: 16px;
  }
  .skin-heading {
    gap: 6px 12px;
    margin-right: auto;
  }
  #contentblock .skin-heading h2 {
    margin: 0;
    padding: 0;
    font-size: 1.5em;
    letter-spacing: -0.035em;
  }
  .skin-count, .skin-login {
    font-size: 0.85em;
    color: var(--skin-subtle);
  }
  .skin-count {
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }
  .skin-search {
    position: relative;
    flex: 1 1 17rem;
    max-width: 29rem;
    min-width: 0;
  }
  .skin-search svg {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: var(--skin-subtle);
    pointer-events: none;
  }
  .skin-search input, .skin-facets select, .skin-facets button, .skin-dash button {
    font: inherit;
    color: var(--fg);
    background-color: var(--skin-raised);
    border: 1px solid var(--border);
    border-radius: 7px;
    padding: 7px 10px;
    box-sizing: border-box;
    min-height: 34px;
    max-width: 100%;
  }
  .skin-search input {
    width: 100%;
    padding: 10px 12px 10px 38px;
    font-size: 0.93em;
    border-radius: 10px;
  }
  .skin-search input::placeholder { color: var(--skin-subtle); }
  .skin-login { display: flex; align-items: center; gap: 12px; min-width: 0; }
  .skin-login strong { overflow-wrap: anywhere; }
  .skin-login button {
    background: transparent;
    border: 0;
    color: var(--link);
    font: inherit;
    font-weight: bold;
    white-space: nowrap;
    cursor: pointer;
    padding: 8px 0;
  }
  .skin-login button:hover { text-decoration: underline; }
  #editorlogin { width: min(360px, 92vw); }
  #editorlogin::backdrop { background: rgb(0 0 0 / 55%); }
  #editorlogin form { display: grid; gap: 14px; }
  #editorlogin h3 { margin: 0; }
  #editorlogin label { display: grid; gap: 5px; font-size: 0.9rem; }
  #editorlogin input { padding: 9px 10px; font: inherit; }
  #editorlogin .skin-modal-actions { justify-content: flex-end; }
  #loginerror:empty { display: none; }
  .skin-facets, .skin-dash button {
    font-size: 0.86em;
  }
  .skin-facets {
    padding: 12px 0;
    border-block: 1px solid var(--skin-line);
  }
  .skin-types, .skin-filter-group {
    gap: 3px;
    padding: 3px;
    background: var(--skin-tint);
    border-radius: 9px;
  }
  .skin-types .skin-chip {
    background: transparent;
    border-color: transparent;
    min-height: 30px;
    padding: 5px 10px;
  }
  .skin-facets select { max-width: min(14em, 100%); }
  .skin-facets button, .skin-facets select, .skin-dash button { cursor: pointer; }
  .skin-filter-group {
    display: flex;
    align-items: center;
    max-width: 100%;
    box-sizing: border-box;
    flex-wrap: nowrap;
  }
  .skin-filter-group :is(button, select, label) {
    box-sizing: border-box;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 30px;
    padding: 5px 8px;
    background: transparent;
    border: 0;
    border-radius: 6px;
    font: inherit;
    cursor: pointer;
  }
  .skin-filter-group select {
    min-width: 0;
    text-overflow: ellipsis;
    padding-right: 4px;
  }
  .skin-filter-group option { color: var(--fg); background: var(--bg-block); }
  .skin-filter-group :is(button, select, label):hover {
    background-color: var(--bg-block);
  }
  .skin-filter-group::before {
    content: "";
    height: 16px;
    border-left: 1px solid var(--border);
    order: 1;
  }
  .skin-filter-group > :last-child { order: 2; }
  .skin-metadata select:has(option:checked:not([value=""])) { color: var(--link); }
  .skin-sort { margin-left: auto; }
  .skin-sort > span {
    padding-left: 9px;
    color: var(--skin-subtle);
    white-space: nowrap;
  }
  .skin-sort #sortfacet { background: transparent; }
  .skin-sort #sortfacet:hover { color: var(--link); }
  #sortdir {
    justify-content: center;
    color: var(--link);
    min-width: 32px;
  }
  #sortdir.descending svg { transform: rotate(180deg); }
  .skin-facets .skin-reset {
    color: var(--link);
    border-color: transparent;
    background: transparent;
  }
  #contentblock :is(button, select, input):hover,
  .skin-modal :is(button, select, input):hover { border-color: var(--link); }
  :where(#contentblock, .skin-modal, .skin-bulkbar) :focus-visible,
  #bulktags:focus-within {
    outline: 2px solid var(--link);
    outline-offset: -1px;
  }
  :where(#contentblock, .skin-modal, .skin-bulkbar) :is(a, .skin-name):focus-visible {
    outline-offset: 2px;
  }
  :where(#contentblock, .skin-modal, .skin-bulkbar) :is(.skin-dash-head button:first-of-type, .skin-chip.active, .skin-badge.tag.active, button.primary):focus-visible {
    outline-color: var(--bg-block);
    outline-offset: -4px;
  }
  #skin_download_link {
    font-size: 0.86em;
    font-weight: normal;
    gap: 8px;
    margin: 14px 0;
    color: var(--skin-subtle);
  }
  #skin_download_link button { font-weight: bold; }
  #skin_download_link button[aria-pressed=true] {
    background: var(--link);
    color: var(--bg-block);
  }
  #skin_download_link span { font-weight: bold; }
  .download-group {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
  }
  .download-group + .download-group { margin-left: 6px; }
  #downloadquality { padding-top: 12px; border-top: 1px solid var(--skin-line); }
  #downloadquality:not([hidden]) {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
  }
  #downloadquality span { margin-right: auto; }
  #downloadquality label { position: relative; cursor: pointer; }
  #downloadquality input { position: absolute; opacity: 0; width: 1px; height: 1px; }
  #downloadquality b {
    display: block;
    padding: 5px 12px;
    border-radius: 6px;
    border: 1px solid var(--border);
  }
  #downloadquality input:checked + b { background: var(--link); color: var(--bg-block); }
  #downloadquality input:focus-visible + b { outline: 2px solid var(--link); outline-offset: 2px; }
  #skin_download_link button:enabled:hover { border-color: var(--link); }
  #downloadwarning { width: min(480px, 94vw); line-height: 1.45; }
  #downloadwarning::backdrop { background: rgb(0 0 0 / 55%); }
  #downloadwarning h3 { margin-bottom: 12px; }
  #downloadwarning p { margin: 0 0 12px; }
  #downloadwarning ol { margin: 6px 0 12px; padding-left: 1.5em; }
  #downloadwarning li + li { margin-top: 5px; }
  #downloadwarning .skin-modal-actions { justify-content: flex-end; }
  .skin-page-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin: 12px 0;
  }
  .skin-page-row #skin_download_link { margin: 0; }
  .skin-pages {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    font-size: 0.85em;
    font-variant-numeric: tabular-nums;
  }
  .skin-pages:empty, #skin_download_link:empty { display: none; }
  #skingrid + .skin-pages:not(:empty) { margin-top: 16px; }
  #skin_download_link button, .skin-pages button, .skin-pages select {
    background: var(--skin-raised);
    color: var(--link);
    border: 1px solid var(--border);
    border-radius: 7px;
    min-height: 34px;
    padding: 5px 9px;
    font: inherit;
    cursor: pointer;
  }
  #skin_download_link button:disabled, .skin-pages button:disabled { opacity: 0.45; cursor: default; }
  #skingrid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr));
    gap: 12px;
    align-items: stretch;
  }
  .skin-card {
    display: grid;
    grid-template-columns: 32% minmax(0, 1fr);
    position: relative;
    min-width: 0;
    border-radius: 12px;
    border: 1px solid var(--skin-line);
    background: var(--skin-raised);
    cursor: pointer;
    text-align: left;
    content-visibility: auto;
    contain-intrinsic-size: auto 120px;
    overflow-wrap: anywhere;
  }
  .skin-card:hover {
    border-color: var(--link);
    box-shadow: 0 3px 12px var(--darken);
  }
  .skin-art {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 2px;
    padding: 6px 0 3px;
    box-sizing: border-box;
    min-width: 0;
    border-radius: 11px 0 0 11px;
    border-right: 1px solid var(--skin-line);
    background-color: color-mix(in srgb, var(--bg) 72%, var(--bg-block));
    background-image: radial-gradient(circle, color-mix(in srgb, var(--fg) 9%, transparent) 1px, transparent 1px);
    background-size: 12px 12px;
  }
  .skin-license {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 3px;
  }
  .skin-license .skin-copy {
    display: grid;
    place-items: center;
    flex: none;
    width: 24px;
    height: 24px;
    margin: -3px -4px -3px 0;
    padding: 0;
    border: 0;
    border-radius: 4px;
    background: transparent;
    color: var(--skin-subtle);
    cursor: pointer;
  }
  .skin-copy:is(:hover, :focus-visible) { color: var(--link); }
  @media (hover: hover) and (pointer: fine) {
    .skin-card:not(:hover, :focus-within) .skin-copy { opacity: 0; }
  }
  .skin-art canvas {
    display: block;
    flex: none;
    width: min(96px, 104%);
    height: auto;
    aspect-ratio: 3 / 2;
  }
  .skin-details {
    container-type: inline-size;
    align-self: center;
    min-width: 0;
    padding: 7px 8px;
  }
  #skingrid h3 {
    margin: 0;
    padding: 0;
    max-width: 100%;
    text-align: center;
    font-size: 0.875rem;
    line-height: 1.16;
  }
  .skin-name {
    display: block;
    box-sizing: border-box;
    max-width: 100%;
    padding: 0 4px;
    background: transparent;
    border: 0;
    cursor: pointer;
    font: inherit;
    font-weight: bold;
    text-align: center;
    word-break: break-all;
    text-wrap: balance;
    color: white;
    -webkit-text-stroke: 3px #111722;
    paint-order: stroke fill;
    text-shadow: 0 2px 2px rgb(0 0 0 / 55%);
  }
  .skin-card:hover .skin-name { color: #c4deff; }
  .skin-meta {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    gap: 2px 9px;
    margin: 6px 0 0;
    font-size: 0.8125rem;
    line-height: 1.35;
  }
  .skin-meta dt { color: var(--skin-subtle); }
  .skin-meta dd { margin: 0; }
  .skin-badges {
    display: flex;
    justify-content: center;
    gap: 4px;
    flex-wrap: wrap;
    padding-top: 10px;
  }
  .skin-card-title {
    display: flex;
    align-items: center;
    gap: 7px;
    min-height: 24px;
    padding-bottom: 6px;
    border-bottom: 1px solid var(--skin-line);
    font-size: 0.875rem;
    line-height: 1.2;
  }
  .skin-card-title strong {
    margin-right: auto;
    overflow-wrap: normal;
  }
  .skin-card .skin-tag-count {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    flex: none;
    padding: 3px 7px;
    font: bold 0.75rem/1.35 sans-serif;
    background: var(--skin-tint);
    color: var(--link);
    border: 1px solid transparent;
    border-radius: 6px;
    cursor: pointer;
  }
  .skin-tag-count:hover { border-color: var(--link); }
  .skin-tag-list {
    box-sizing: border-box;
    width: min(260px, 92vw);
    max-height: 45vh;
    padding: 12px;
    color: var(--fg);
    background: var(--bg-block);
    border: 1px solid var(--skin-line);
    border-radius: 10px;
    box-shadow: 0 6px 24px rgb(0 0 0 / 22%);
    cursor: default;
    font-size: 0.9rem;
  }
  @supports (position-area: bottom) {
    .skin-tag-list {
      position-area: bottom;
      position-try-fallbacks: flip-block;
      margin: 5px auto;
      inset: auto;
    }
  }
  .skin-tag-list .skin-badges { justify-content: flex-start; }
  .skin-tag-list .skin-badge.tag { font-size: 0.875rem; padding: 5px 8px; }
  .skin-card-title .uhd {
    padding-left: 7px;
    border-left: 1px solid var(--skin-line);
    font: bold 10px/1.2 sans-serif;
    letter-spacing: 0.6px;
    color: var(--link);
  }
  @container (max-width: 200px) {
    .skin-card-title {
      gap: 4px;
      font-size: 0.8125rem;
    }
    .skin-card-title .uhd { padding-left: 4px; }
    .skin-card .skin-tag-count { gap: 2px; padding-inline: 3px; }
  }
  .skin-quality .skin-chip.active { background: transparent; color: var(--fg); }
  @media (forced-colors: active) {
    .skin-switch[type="checkbox"] { appearance: auto; }
    .skin-quality button.skin-chip::before { content: none; }
    .skin-quality button.skin-chip.active { outline: 2px solid Highlight; }
  }
  .skin-quality button::before, input.skin-switch {
    content: "";
    appearance: none;
    box-sizing: border-box;
    flex: none;
    width: 26px;
    height: 15px;
    margin: 0;
    padding: 0;
    border: 0;
    border-radius: 10px;
    background: var(--skin-subtle) radial-gradient(circle at 7.5px center, var(--bg-block) 5px, transparent 5.7px);
    cursor: pointer;
  }
  .skin-quality button.active::before, input.skin-switch:checked {
    background-color: var(--link);
    background-image: radial-gradient(circle at 18.5px center, var(--bg-block) 5px, transparent 5.7px);
  }
  #contentblock .skin-quality :is(button, input):focus-visible {
    outline: 2px solid var(--link);
    outline-offset: 1px;
  }
  .skin-badge {
    font: inherit;
    font-size: 0.72em;
    line-height: 1.45;
    padding: 2px 6px;
    border-radius: 5px;
    color: var(--skin-subtle);
    background: transparent;
    border: 1px solid var(--skin-line);
    max-width: 100%;
    overflow-wrap: anywhere;
  }
  .skin-badge.uhd, .skin-badge.tag {
    color: var(--link);
    background: var(--skin-tint);
    border-color: transparent;
  }
  .skin-badge.uhd { font-weight: bold; }
  .skin-badge.tag { cursor: pointer; }
  .skin-badge.tag:hover { border-color: var(--link); }
  @media (max-width: 700px) {
    .skin-search { order: 3; flex-basis: 100%; max-width: none; }
    .skin-sort { margin-left: 0; }
    .skin-quality, .skin-metadata { width: 100%; }
    .skin-quality > *, .skin-metadata select { flex: 1; justify-content: center; }
    .skin-quality > :is(button, label) { padding-inline: 3px; }
    .skin-types { gap: 1px; }
    .skin-types .skin-chip { flex: 1; padding-inline: 6px; }
    .skin-facets select { min-width: 0; max-width: 100%; }
    .skin-sort { max-width: 100%; }
  }

  .skin-empty {
    grid-column: 1 / -1;
    text-align: center;
    color: var(--skin-subtle);
    padding: 3em 0;
  }
  .skin-empty button {
    background: transparent;
    border: 0;
    color: var(--link);
    cursor: pointer;
    font: inherit;
    text-decoration: underline;
  }
  .skin-dash {
    margin: 14px 0;
    padding: 14px;
    background: var(--skin-tint);
    border-radius: 10px;
    text-align: left;
  }
  .skin-dash-head, .skin-tiles {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }
  .skin-dash-head strong { margin-right: auto; }
  .skin-dash-head button:first-of-type {
    background: var(--link);
    border-color: var(--link);
    color: var(--bg-block);
  }
  .skin-tiles {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 7.5rem), 1fr));
    align-items: stretch;
    margin-top: 12px;
  }
  .skin-tile {
    border: 1px solid var(--skin-line);
    border-radius: 7px;
    background: var(--bg-block);
    padding: 10px;
  }
  .skin-tile b {
    display: block;
    font-size: 1.24em;
    font-variant-numeric: tabular-nums;
  }
  .skin-tile span {
    font-size: 0.81em;
    color: var(--skin-subtle);
  }
  .skin-panel {
    max-height: 300px;
    overflow-y: auto;
    font-size: 0.85em;
    border-top: 1px solid var(--border);
    margin-top: 8px;
    padding-top: 8px;
  }
  .skin-panel table {
    width: 100%;
  }
  .skin-panel td {
    padding: 7px 8px 7px 0;
    border-bottom: 1px solid var(--skin-line);
    vertical-align: top;
  }
  .skin-panel th {
    padding: 0 8px 4px 0;
    text-align: left;
    font-weight: bold;
    white-space: nowrap;
    border-bottom: 1px solid var(--border);
  }
  .skin-panel tbody tr:first-child td {
    padding-top: 4px;
  }
  .skin-panel .change {
    display: flex;
    gap: 8px;
    align-items: baseline;
  }
  .skin-panel .change .field {
    flex: 0 0 70px;
    white-space: nowrap;
    opacity: 0.55;
  }
  .skin-panel .quiet {
    opacity: 0.55;
  }
  .skin-panel .dropped {
    opacity: 0.55;
    text-decoration: line-through;
  }
  @keyframes skin-row-arrived {
    from { background: rgba(127, 127, 127, 0.4); }
    to { background: transparent; }
  }
  .skin-panel tr.fresh td {
    animation: skin-row-arrived 2.5s ease-out;
  }
  @media (prefers-reduced-motion: reduce) {
    .skin-panel tr.fresh td { animation: none; }
  }

  .skin-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    z-index: 200;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  .skin-modal {
    box-sizing: border-box;
    background: var(--bg-block);
    box-shadow: 0 16px 64px rgb(0 0 0 / 28%);
    color: var(--fg);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 18px;
    width: 100%;
    max-width: 440px;
    max-height: 90vh;
    overflow-y: auto;
  }
  .skin-modal h3 {
    margin-top: 0;
    overflow-wrap: anywhere;
  }
  .skin-modal .skin-preview {
    text-align: center;
    margin-bottom: 12px;
    padding: 12px 0;
    background: var(--skin-tint);
    border-radius: 8px;
  }
  .skin-modal .skin-preview canvas {
    width: 144px;
    height: 96px;
  }
  .skin-modal label {
    display: block;
    font-size: 0.8em;
    opacity: 0.8;
    margin-top: 8px;
  }
  .skin-modal :is(input[type="text"], input[type="password"]), .skin-modal select, .tag-picker input[type="text"] {
    width: 100%;
    box-sizing: border-box;
    padding: 5px 8px;
    border: 1px solid var(--border);
    border-radius: 4px;
    background: var(--bg-block);
    color: var(--fg);
  }
  .skin-modal .skin-modal-actions {
    display: flex;
    gap: 8px;
    margin-top: 14px;
    flex-wrap: wrap;
  }
  .skin-modal button:where(:not(.skin-badge)), .skin-bulkbar button {
    padding: 6px 14px;
    border: 1px solid var(--border);
    border-radius: 4px;
    background: var(--bg-block);
    color: var(--fg);
    cursor: pointer;
  }
  .skin-chip.active, .skin-badge.tag.active, .skin-modal button.primary, .skin-bulkbar button.primary {
    background: var(--link);
    border-color: var(--link);
    color: var(--bg-block);
  }
  .skin-modal button.danger {
    border-color: currentColor;
    color: color-mix(in srgb, #f33 62%, var(--fg));
  }
  .skin-drop {
    border: 2px dashed var(--border);
    border-radius: 6px;
    padding: 18px;
    text-align: center;
    margin-top: 10px;
    cursor: pointer;
  }
  .skin-drop.dragover {
    border-color: var(--link);
  }

  .tag-picker {
    position: relative;
    margin-top: 4px;
  }
  .tag-picker-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-bottom: 4px;
  }
  .tag-picker-chips:empty {
    display: none;
  }
  .tag-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75em;
    padding: 2px 9px;
    border-radius: 999px;
    border: 1px solid var(--link);
    color: var(--link);
  }
  .tag-chip b {
    font-weight: normal;
    cursor: pointer;
    opacity: 0.65;
  }
  .tag-chip b:hover {
    opacity: 1;
  }
  .tag-picker-list {
    position: absolute;
    z-index: 10;
    left: 0;
    right: 0;
    max-height: 210px;
    overflow-y: auto;
    margin-top: 2px;
    border: 1px solid var(--border);
    border-radius: 4px;
    background: var(--bg);
  }
  .tag-picker-list div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 4px 9px;
    font-size: 0.85em;
    cursor: pointer;
  }
  .tag-picker-list div.on {
    background: var(--bg-block);
  }
  .tag-picker-list div span {
    opacity: 0.55;
  }
  .tag-picker-list .hint {
    cursor: default;
    opacity: 0.6;
    font-style: italic;
  }

  .skin-bulkbar {
    position: fixed;
    inset: auto 0 0;
    z-index: 150;
    display: grid;
    grid-template-columns: auto minmax(0, 30rem) auto;
    align-items: center;
    justify-content: center;
    gap: 12px 20px;
    padding: 14px 20px max(14px, env(safe-area-inset-bottom));
    background: var(--bg-block);
    border-top: 1px solid var(--border);
    box-shadow: 0 -4px 16px var(--darken);
    font-size: 0.9rem;
  }
  .bulk-selection, .bulk-actions {
    display: flex;
    align-items: center;
    gap: 6px;
  }
  #bulkcount {
    margin-right: 8px;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }
  .skin-bulkbar button {
    height: 38px;
    padding: 0 13px;
    background: var(--skin-raised);
    border-radius: 7px;
    font: inherit;
    white-space: nowrap;
  }
  .skin-bulkbar button:hover { border-color: var(--link); }
  .skin-bulkbar button:disabled { opacity: 0.55; cursor: default; }
  .bulk-actions button { min-width: 5em; }
  #bulktags {
    margin: 0;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    min-width: 0;
    min-height: 38px;
    padding: 4px 9px;
    gap: 4px;
    box-sizing: border-box;
    background: var(--skin-raised);
    border: 1px solid var(--border);
    border-radius: 7px;
  }
  #bulktags .tag-picker-chips:not(:empty) { display: contents; }
  #bulktags .tag-chip {
    font-size: 0.9em;
    background: var(--skin-tint);
    padding: 3px 8px;
    border-radius: 5px;
    overflow-wrap: anywhere;
  }
  #bulktags input {
    flex: 1 1 11em;
    min-width: 0;
    width: auto;
    padding: 0;
    height: 28px;
    border: 0;
    outline: none;
    font: inherit;
    background: transparent;
  }
  #bulktags .tag-picker-list {
    top: auto;
    bottom: 100%;
    margin: 0 0 8px;
    background: var(--bg-block);
    border-radius: 7px;
    box-shadow: 0 4px 16px var(--darken);
    max-height: min(210px, 35vh);
  }
  #bulktags .tag-picker-list .on { background: var(--skin-tint); }
  @media (max-width: 860px) {
    .skin-bulkbar {
      grid-template-columns: 1fr auto;
      gap: 8px;
      padding-inline: 12px;
    }
    #bulktags { grid-area: 1 / 1 / 2 / -1; }
  }
  @media (max-width: 540px) {
    .skin-heading { display: grid; gap: 2px; }
    .skin-login { margin-left: auto; }
    .skin-dash-head { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .skin-dash-head strong { grid-column: 1 / -1; margin-bottom: 4px; }
    .skin-dash-head button { padding-inline: 5px; min-height: 38px; }
    .skin-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    #editorlogin input { font-size: 16px; }
    .skin-bulkbar { grid-template-columns: 1fr; }
    .bulk-selection { grid-row: 1; flex-wrap: wrap; }
    #bulkcount { margin-right: auto; }
    #bulktags { grid-row: 2; }
    .bulk-actions button { flex: 1; }
    .skin-bulkbar button { padding-inline: 9px; }
  }
  .skin-card.picked {
    box-shadow: 0 0 0 2px var(--link);
  }
  .skin-pick {
    font-size: 1rem;
    color: var(--link);
    line-height: 1;
  }

  .skin-toasts {
    position: fixed;
    bottom: 16px;
    right: 16px;
    z-index: 300;
    display: flex;
    flex-direction: column;
    gap: 6px;
    max-width: min(380px, calc(100vw - 32px));
  }
  .skin-toast {
    background: var(--bg-block);
    color: var(--fg);
    border: 1px solid var(--border);
    border-left: 4px solid var(--link);
    border-radius: 4px;
    padding: 8px 12px;
    font-size: 0.85em;
    overflow-wrap: anywhere;
    cursor: pointer;
  }
  .skin-toast.progress {
    cursor: default;
    opacity: 0.85;
  }
  .skin-toast.error {
    border-left-color: #c0392b;
  }
  .skin-toast.warning {
    border-left-color: darkgoldenrod;
  }
</style>

<div class="block" id="contentblock">

<div class="skin-toolbar">
  <div class="skin-heading">
    <h2 id="skin-database">Skin Database</h2>
    <span class="skin-count" id="skincount" aria-live="polite"></span>
  </div>
  <label class="skin-search">
    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
      <circle cx="10" cy="10" r="7"/><path d="M15 15l6 6"/>
    </svg>
    <input type="text" id="skinsearch" aria-label="Search skins by name, creator or skin pack" placeholder="Search name, creator or skin pack" oninput="OnSearchInput();">
  </label>
  <span class="skin-login" id="dashlogin"><button type="button" onclick="SignIn()">Editor sign-in</button></span>
</div>

<div class="skin-facets" id="skinfacets">
  <div class="skin-types" role="group" aria-label="Skin type">
    <button class="skin-chip" data-facet="type" data-value="">All</button>
    <button class="skin-chip" data-facet="type" data-value="normal">Normal</button>
    <button class="skin-chip" data-facet="type" data-value="community">Community</button>
    <button class="skin-chip" data-facet="type" data-value="template">Template</button>
  </div>
  <div class="skin-filter-group skin-quality" role="group" aria-label="UHD options">
    <button class="skin-chip" data-facet="uhd" data-value="yes">UHD only</button>
    <label><input id="uhdpreviews" class="skin-switch" type="checkbox" role="switch" onchange="Render()">UHD previews</label>
  </div>
  <div class="skin-filter-group skin-metadata" role="group" aria-label="License and tag">
    <select id="licensefacet" aria-label="License" onchange="OnLicenseFacet();">
      <option value="">Any license</option>
    </select>
    <select id="tagfacet" aria-label="Tag" onchange="OnTagFacet();">
      <option value="">Any tag</option>
    </select>
  </div>
  <div class="skin-filter-group skin-sort">
    <span>Sort by</span>
    <select id="sortfacet" aria-label="Sort by" onchange="OnSortFacet();">
    <option value="name">Name</option>
    <option value="creator">Creator</option>
    <option value="skin_pack">Skin pack</option>
    <option value="release_date">Release date</option>
    <option value="license">License</option>
    <option value="type">Group</option>
    <option value="uhd">UHD</option>
  </select>
  <button id="sortdir" type="button" onclick="OnSortDir();" title="Sort descending" aria-label="Sort descending">
    <svg width="16" height="16" viewBox="0 0 16 16" stroke="currentColor" stroke-width="1.7" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M8 14V2M3 7l5-5 5 5"/>
    </svg>
  </button>
  </div>
  <button class="skin-reset" onclick="ResetFilters();">Reset</button>
</div>

<div class="skin-dash" id="dashboard" style="display: none;">
  <div class="skin-dash-head">
    <strong>Editor dashboard</strong>
    <button onclick="OpenAddModal();">Add skin</button>
    <button onclick="document.getElementById('zipinput').click();">Import ZIP</button>
    <input id="zipinput" type="file" accept=".zip" style="display: none;" onchange="OnZipPicked(this.files);">
    <button onclick="ToggleBulkMode();" id="bulktoggle">Bulk tag mode</button>
    <button onclick="TogglePanel('tags');">Tags</button>
    <button onclick="TogglePanel('health');">Health check</button>
    <button onclick="TogglePanel('changes');">Recent changes</button>
  </div>
  <div class="skin-tiles" id="dashtiles"></div>
  <div class="skin-panel" id="tagspanel" style="display: none;"></div>
  <div class="skin-panel" id="healthpanel" style="display: none;"></div>
  <div class="skin-panel" id="changespanel" style="display: none;"></div>
</div>

<div class="skin-page-row">
  <div id="skin_download_link"></div>
  <nav class="skin-pages" aria-label="Skin pages"></nav>
</div>
<div id="skingrid"></div>
<nav class="skin-pages" aria-label="Skin pages below results"></nav>

</div>

<dialog class="skin-modal" id="editorlogin" aria-labelledby="logintitle">
  <form method="dialog" id="loginform">
    <h3 id="logintitle">Editor sign-in</h3>
    <label>Username<input id="editorname" type="text" autocomplete="username" required autofocus pattern="[^:]+"></label>
    <label>Password<input id="editorpassword" type="password" autocomplete="current-password" required></label>
    <span id="loginerror" role="alert"></span>
    <div class="skin-modal-actions">
      <button type="button" onclick="loginDialog.close()">Cancel</button>
      <button type="submit" class="primary">Sign in</button>
    </div>
  </form>
</dialog>
<dialog class="skin-modal" id="downloadwarning" aria-labelledby="downloadtitle" aria-describedby="downloadrisk">
  <h3 id="downloadtitle"></h3>
  <p id="downloadrisk">Installing a large collection of skins can slow down your DDNet client dramatically. <strong>Loading all skins can even crash the client.</strong></p>
  <strong>Just want one skin?</strong>
  <ol>
    <li>Pick a skin you like and use the copy button on its card to copy its name.</li>
    <li>In DDNet, enable <strong>Download skins</strong> and <strong>Download community skins</strong>.</li>
    <li>Paste the name into the <strong>skin name</strong> field.</li>
  </ol>
  <p>DDNet will download that skin automatically.</p>
  <div id="downloadquality" role="radiogroup" aria-labelledby="downloadquestion" hidden>
    <span id="downloadquestion">Download UHD Skins where available?</span>
    <label><input id="preferuhd" type="radio" name="downloadresolution" value="yes"><b>Yes</b></label>
    <label><input id="standardonly" type="radio" name="downloadresolution" value="no" checked><b>No</b></label>
  </div>
  <div class="skin-modal-actions">
    <button type="button" autofocus onclick="this.closest('dialog').close()">Cancel</button>
    <button type="button" class="primary" id="downloadconfirm">Download anyway</button>
  </div>
</dialog>

<div class="skin-modal-overlay" id="skinmodal" style="display: none;" onclick="if(event.target === this) CloseModal();">
  <div class="skin-modal" id="skinmodalbox"></div>
</div>

<div class="skin-bulkbar" id="bulkbar" style="display: none;">
  <div class="bulk-selection">
    <strong id="bulkcount" aria-live="polite">0 selected</strong>
    <button onclick="BulkSelectAll();" id="bulkall">Select All Shown</button>
    <button onclick="BulkClear();">Clear</button>
  </div>
  <div id="bulktags"></div>
  <div class="bulk-actions">
    <button class="primary" id="bulksave" onclick="BulkApply();">Save</button>
    <button onclick="ToggleBulkMode();">Abort</button>
  </div>
</div>

<div class="skin-toasts" id="toasts"></div>

<link rel="stylesheet" href="studio.css">
<script src="tee.js"></script>
<script src="jszip.min.js"></script>
<script src="FileSaver.js"></script>

<script>
  "use strict";

  var SkinList = { skins: [] };
  var Filtered = [];
  var standardCount = 0, uhdCount = 0;
  var downloadMode = false;
  var downloadPicks = Object.create(null);
  const pageSize = 60;
  var currentPage = 1;
  var gUser = null;
  var gState = { search: "", type: "", uhd: "", license: "", tag: "", sort: "name", dir: "down" };

  function GetParams(qs) {
    return Object.fromEntries(new URLSearchParams(qs));
  }

  function Esc(str) {
    return String(str).replace(/[&<>"']/g, function(ch) {
      return ch == "&" ? "&amp;" : ch == "<" ? "&lt;" : ch == ">" ? "&gt;" : ch == "\"" ? "&quot;" : "&#39;";
    });
  }

  function InitFromParams() {
    var p = GetParams(document.location.search);
    gState.search = p["search"] || "";
    gState.sort = p["sort"] || "name";
    gState.dir = p["dir"] || "down";
    gState.type = p["type"] || "";
    gState.uhd = p["uhd"] || "";
    gState.license = p["license"] || "";
    gState.tag = p["tag"] || "";
    currentPage = Math.max(1, parseInt(p["page"], 10) || 1);
  }

  function SyncURL(page = 1) {
    currentPage = page;
    var parts = [];
    if(page > 1) parts.push("page=" + page);
    if(gState.search != "") parts.push("search=" + encodeURIComponent(gState.search));
    if(gState.sort != "name") parts.push("sort=" + encodeURIComponent(gState.sort));
    if(gState.dir != "down") parts.push("dir=" + encodeURIComponent(gState.dir));
    if(gState.type != "") parts.push("type=" + encodeURIComponent(gState.type));
    if(gState.uhd != "") parts.push("uhd=" + encodeURIComponent(gState.uhd));
    if(gState.license != "") parts.push("license=" + encodeURIComponent(gState.license));
    if(gState.tag != "") parts.push("tag=" + encodeURIComponent(gState.tag));
    window.history.replaceState({}, "", "index.php" + (parts.length ? "?" + parts.join("&") : ""));
  }

  function SearchStrAndMode() {
    var s = gState.search, mode = "";
    var modes = ["creator", "skinpack", "skin", "type", "license", "tag", "uhd"];
    for(var i = 0; i < modes.length; ++i) {
      if(s.toLowerCase().indexOf("$" + modes[i] + ":") == 0) {
        mode = modes[i];
        s = s.substring(modes[i].length + 2);
        break;
      }
    }
    return { str: s, mode: mode };
  }

  function SkinPathOf(skin) {
    return skin.type == "normal" ? "skin/" : (skin.type == "community" ? "skin/community/" : "skin/template/");
  }

  function SkinFile(skin) {
    return skin.name + "." + skin.imgtype;
  }

  function SkinURL(skin, uhd) {
    return SkinPathOf(skin) + (uhd ? "uhd/" : "") + encodeURIComponent(SkinFile(skin));
  }

  function TagsMatchExact(skin, needle) {
    var tags = skin.tags || [];
    for(var i = 0; i < tags.length; ++i)
      if(tags[i].toLowerCase() == needle)
        return true;
    return false;
  }

  function TagsMatchSubstr(skin, needle) {
    var tags = skin.tags || [];
    for(var i = 0; i < tags.length; ++i)
      if(tags[i].toLowerCase().indexOf(needle) != -1)
        return true;
    return false;
  }

  function SortComparer(field) {
    if(field == "type")
      return function(a, b) { return a.type.toLowerCase().localeCompare(b.type.toLowerCase()); };
    if(field == "creator")
      return function(a, b) { return a.creator.toLowerCase().localeCompare(b.creator.toLowerCase()); };
    if(field == "skin_pack")
      return function(a, b) { return a.skinpack.toLowerCase().localeCompare(b.skinpack.toLowerCase()); };
    if(field == "release_date")
      return function(a, b) { return a.date.localeCompare(b.date); };
    if(field == "license")
      return function(a, b) { return a.license.toLowerCase().localeCompare(b.license.toLowerCase()); };
    if(field == "uhd")
      return function(a, b) { return Number(a.hd.uhd) - Number(b.hd.uhd); };
    return function(a, b) { return a.name.localeCompare(b.name); };
  }

  function GetSkinsFiltered() {
    var sm = SearchStrAndMode();
    var needle = sm.str.toLowerCase();
    var out = [];

    for(var i = 0; i < SkinList.skins.length; ++i) {
      var s = SkinList.skins[i];
      if(gState.type != "" && s.type != gState.type)
        continue;
      if(gState.uhd == "yes" && !s.hd.uhd)
        continue;
      if(gState.license != "" && s.license != gState.license)
        continue;
      if(gState.tag != "" && !TagsMatchExact(s, gState.tag))
        continue;

      if(needle != "") {
        if(sm.mode == "") {
          if(s.name.toLowerCase().indexOf(needle) == -1 &&
             s.creator.toLowerCase().indexOf(needle) == -1 &&
             s.skinpack.toLowerCase().indexOf(needle) == -1 &&
             !TagsMatchSubstr(s, needle))
            continue;
        }
        else if(sm.mode == "tag") {
          if(!TagsMatchExact(s, needle))
            continue;
        }
        else {
          var field = sm.mode == "skin" ? s.name :
                      sm.mode == "creator" ? s.creator :
                      sm.mode == "skinpack" ? s.skinpack :
                      sm.mode == "type" ? s.type :
                      sm.mode == "license" ? s.license :
                      (s.hd.uhd ? "yes" : "no");
          if(field.toLowerCase() != needle)
            continue;
        }
      }
      out.push(s);
    }

    var cmp = SortComparer(gState.sort);
    out.sort(function(a, b) {
      var r = cmp(a, b);
      if(r == 0)
        r = a.name.localeCompare(b.name);
      return gState.dir == "down" ? r : -r;
    });
    return out;
  }

  var FreshJSON = { cache: "no-cache" };

  var ImgCache = new Map();
  var gImgBust = "";

  function ImageFor(skin, cb, standardOnly = false) {
    var uhd = !standardOnly && skin.hd.uhd && document.getElementById("uhdpreviews").checked;
    var key = SkinURL(skin, uhd);
    var entry = ImgCache.get(key);
    if(entry && entry.loaded) {
      cb(entry.img);
      return;
    }
    if(!entry) {
      entry = { img: new Image(), loaded: false, cbs: [] };
      if(ImgCache.size >= pageSize)
        ImgCache.delete(ImgCache.keys().next().value);
      ImgCache.set(key, entry);
      entry.img.onerror = function() {
        if(ImgCache.get(key) === entry)
          ImgCache.delete(key);
        if(uhd)
          for(var callback of entry.cbs)
            ImageFor(skin, callback, true);
        entry.cbs = [];
      };
      entry.img.onload = function() {
        entry.loaded = true;
        for(var i = 0; i < entry.cbs.length; ++i)
          entry.cbs[i](entry.img);
        entry.cbs = [];
      };
      entry.img.src = key + gImgBust;
    }
    entry.cbs.push(cb);
  }

  var gridObserver = new IntersectionObserver(function(entries) {
    for(var i = 0; i < entries.length; ++i) {
      if(!entries[i].isIntersecting)
        continue;
      var canvas = entries[i].target;
      gridObserver.unobserve(canvas);
      if(!canvas.isConnected)
        continue;
      (function(canvas) {
        var idx = parseInt(canvas.getAttribute("data-idx"), 10);
        if(idx >= 0 && idx < Filtered.length)
          ImageFor(Filtered[idx], function(img) {
            if(canvas.isConnected)
              OnTeeSkinRender(canvas, img);
          });
      })(canvas);
    }
  }, { rootMargin: "300px" });

  function CleanTag(raw) {
    var tag = String(raw).trim().toLowerCase().replace(/\s+/g, " ");
    if(tag.length > 30)
      tag = tag.substring(0, 30).replace(/\s+$/, "");
    return /^[a-z0-9][a-z0-9 _\-]*$/.test(tag) ? tag : "";
  }

  var gTagCounts = Object.create(null);

  function CountTags() {
    gTagCounts = Object.create(null);
    for(var i = 0; i < SkinList.skins.length; ++i) {
      var tags = SkinList.skins[i].tags || [];
      for(var j = 0; j < tags.length; ++j)
        gTagCounts[tags[j]] = (gTagCounts[tags[j]] || 0) + 1;
    }
  }

  function TagNamesByUse() {
    return Object.keys(gTagCounts).sort(function(a, b) {
      return gTagCounts[b] - gTagCounts[a] || a.localeCompare(b);
    });
  }

  function SuggestTags(query, taken, limit) {
    var out = [];
    for(var tag in gTagCounts) {
      if(taken.indexOf(tag) != -1)
        continue;
      var at = query == "" ? 0 : tag.indexOf(query);
      if(at == -1)
        continue;
      out.push({ tag: tag, count: gTagCounts[tag], at: at });
    }
    out.sort(function(a, b) {
      return (a.at - b.at) || (b.count - a.count) || a.tag.localeCompare(b.tag);
    });
    return out.slice(0, limit);
  }

  function TagPicker(host, initial) {
    var picked = (initial || []).slice();
    var highlight = 0;

    host.className = "tag-picker";
    host.innerHTML = "<div class='tag-picker-chips'></div>" +
      "<input type='text' placeholder='Search tags, or type a new one'>" +
      "<div class='tag-picker-list' style='display: none;'></div>";
    var bulk = host.id == "bulktags";
    var chipbox = host.querySelector(".tag-picker-chips");
    var input = host.querySelector("input");
    var list = host.querySelector(".tag-picker-list");
    if(bulk) {
      input.placeholder = "Edit shared tags";
      input.setAttribute("aria-label", "Edit tags shared by selected skins");
    }

    function options() {
      return list.querySelectorAll("div[data-tag]");
    }

    function paintHighlight() {
      var opts = options();
      for(var i = 0; i < opts.length; ++i)
        opts[i].classList.toggle("on", i == highlight);
    }

    function drawChips() {
      var html = "";
      for(var i = 0; i < picked.length; ++i)
        html += "<span class='tag-chip'>#" + Esc(picked[i]) + "<b data-drop='" + Esc(picked[i]) + "'>&times;</b></span>";
      chipbox.innerHTML = html;
    }

    function drawList() {
      var raw = input.value.trim();
      var query = CleanTag(raw);
      var found = SuggestTags(query, picked, 10);
      var html = "";

      if(raw != "" && query == "")
        html += "<div class='hint'>\"" + Esc(raw) + "\" cannot be used as a tag name</div>";

      if(query == "" && found.length > 0)
        html += "<div class='hint'>most used</div>";
      for(var i = 0; i < found.length; ++i)
        html += "<div data-tag='" + Esc(found[i].tag) + "'>#" + Esc(found[i].tag) + "<span>" + found[i].count + "</span></div>";

      if(query != "" && gTagCounts[query] == null && picked.indexOf(query) == -1)
        html += "<div data-tag='" + Esc(query) + "'>#" + Esc(query) + "<span>create</span></div>";

      if(bulk && html == "") {
        list.innerHTML = "";
        list.style.display = "none";
        return;
      }
      if(html == "")
        html = "<div class='hint'>no tag matches</div>";

      list.innerHTML = html;
      highlight = 0;
      paintHighlight();
      list.style.display = "";
    }

    function add(tag, keepFocus = true) {
      if(tag == "" || picked.indexOf(tag) != -1)
        return;
      if(picked.length >= 15) {
        Toast("15 tags is the limit", "warning");
        return;
      }
      picked.push(tag);
      drawChips();
      input.value = "";
      if(keepFocus) {
        drawList();
        input.focus();
      }
    }

    chipbox.addEventListener("click", function(ev) {
      var drop = ev.target.closest("b[data-drop]");
      if(!drop)
        return;
      var at = picked.indexOf(drop.getAttribute("data-drop"));
      if(at != -1)
        picked.splice(at, 1);
      drawChips();
    });

    // A click would arrive after blur hides the list.
    list.addEventListener("mousedown", function(ev) {
      var row = ev.target.closest("div[data-tag]");
      if(!row)
        return;
      ev.preventDefault();
      add(row.getAttribute("data-tag"));
    });

    function pending() {
      var tag = CleanTag(input.value);
      return (tag != "" && picked.indexOf(tag) == -1) ? tag : "";
    }

    input.addEventListener("focus", drawList);
    input.addEventListener("input", drawList);
    input.addEventListener("blur", function() {
      var typed = input.value.trim();
      if(typed != "" && CleanTag(typed) == "")
        Toast("\"" + typed + "\" cannot be used as a tag name", "warning");
      else
        add(pending(), false);
      setTimeout(function() { list.style.display = "none"; }, 120);
    });
    input.addEventListener("keydown", function(ev) {
      var opts = options();
      if(ev.key == "ArrowDown" || ev.key == "ArrowUp") {
        ev.preventDefault();
        if(opts.length == 0)
          return;
        highlight = (highlight + (ev.key == "ArrowDown" ? 1 : opts.length - 1)) % opts.length;
        paintHighlight();
      }
      else if(ev.key == "Enter") {
        ev.preventDefault();
        if(opts.length > 0)
          add(opts[highlight].getAttribute("data-tag"));
      }
      else if(ev.key == "Escape" && list.style.display != "none") {
        ev.stopPropagation();
        list.style.display = "none";
      }
    });

    drawChips();
    return {
      tags: function() {
        var out = picked.slice();
        var extra = pending();
        if(extra != "" && out.length < 15)
          out.push(extra);
        return out;
      },
      set: function(next) {
        picked = (next || []).slice();
        if(bulk)
          input.value = "";
        drawChips();
      }
    };
  }

  function LicenseHTML(value) {
    var license = (value || "").trim().replace(/^CC-BY/, "CC BY");
    var url;
    if(/^CC BY(-SA|-NC-SA|-NC-ND|-NC|-ND)?$/.test(license))
      url = "https://creativecommons.org/cc-licenses/#:~:text=" + encodeURIComponent(license);
    else if(license == "CC0")
      url = "https://creativecommons.org/publicdomain/zero/1.0/";
    else if(license == "zlib")
      url = "https://opensource.org/license/zlib";
    else
      return !license || license == "unknown" ? "Unknown" : Esc(license);
    return "<a href='" + url + "' target='_blank' rel='noopener noreferrer'>" + Esc(license) + "</a>";
  }

  function SkinCategory(type) {
    return type.charAt(0).toUpperCase() + type.slice(1) + " Skin";
  }

  function BadgeHTML(skin) {
    var html = "<div class='skin-badges'>";
    if(skin.tags)
      for(var i = 0; i < skin.tags.length; ++i)
        html += "<button type='button' class='skin-badge tag" + (skin.tags[i] == gState.tag ? " active" : "") + "' data-tag='" + Esc(skin.tags[i]) + "'>#" + Esc(skin.tags[i]) + "</button>";
    html += "</div>";
    return html;
  }

  function PageStart() {
    return (currentPage - 1) * pageSize;
  }

  function ChangePage(page) {
    SyncURL(page);
    RenderPage();
    document.getElementById("skinfacets").scrollIntoView({ block: "start" });
  }

  function UpdatePages() {
    var total = Math.max(1, Math.ceil(Filtered.length / pageSize));
    if(currentPage > total)
      SyncURL(total);

    var html = "";
    if(total > 1) {
      html = "<button onclick='ChangePage(currentPage - 1)' " + (currentPage == 1 ? "disabled" : "") + ">Previous</button>";
      html += "<select aria-label='Go to page' onchange='ChangePage(Number(this.value))'>";
      for(var page = 1; page <= total; ++page)
        html += "<option value='" + page + "'" + (page == currentPage ? " selected" : "") + ">" + page + "</option>";
      html += "</select> of " + total;
      html += "<button onclick='ChangePage(currentPage + 1)' " + (currentPage == total ? "disabled" : "") + ">Next</button>";
    }
    for(var nav of document.querySelectorAll(".skin-pages"))
      nav.innerHTML = html;
  }

  function Render() {
    Filtered = GetSkinsFiltered();
    standardCount = uhdCount = 0;
    for(var skin of Filtered) {
      if(skin.type == "template")
        continue;
      ++standardCount;
      if(skin.hd.uhd)
        ++uhdCount;
    }
    RenderPage();
  }

  function RenderPage() {
    UpdatePages();
    gridObserver.disconnect();

    var html = "";
    var end = Math.min(PageStart() + pageSize, Filtered.length);
    for(var i = PageStart(); i < end; ++i) {
      var s = Filtered[i];
      var choosing = gBulkMode || (downloadMode && s.type != "template");
      var picked = choosing && !!(gBulkMode ? gPicked : downloadPicks)[s.name];
      html += "<div class='skin-card" + (picked ? " picked" : "") + "' data-idx='" + i + "'>";
      html += "<div class='skin-art'><h3><button class='skin-name'" + (choosing ? " aria-pressed='" + picked + "'" : "") + ">" + Esc(s.name) + "</button></h3>";
      html += "<canvas aria-hidden='true' width='96' height='64' data-idx='" + i + "'></canvas>";
      html += "</div>";
      html += "<div class='skin-details'><div class='skin-card-title'>";
      html += "<strong>" + Esc(SkinCategory(s.type)) + "</strong>";
      if(s.hd.uhd)
        html += "<span class='uhd'>UHD</span>";
      if(choosing)
        html += "<div class='skin-pick' aria-hidden='true'>" + (picked ? "&#9745;" : "&#9744;") + "</div>";
      else if(s.tags && s.tags.length) {
        html += "<button type='button' class='skin-tag-count' popovertarget='tags-" + i + "' aria-label='Show " + s.tags.length + " tags for " + Esc(s.name) + "'>";
        html += "<svg width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' aria-hidden='true'><path d='M3 3h9l10 10-9 9L3 12Z'/><circle cx='8' cy='8' r='1'/></svg>" + s.tags.length + "</button>";
        html += "<div popover class='skin-tag-list' id='tags-" + i + "'>Filter by tag" + BadgeHTML(s) + "</div>";
      }
      html += "</div><dl class='skin-meta'><dt>Creator</dt><dd>";
      html += s.creator ? "<a href='index.php?search=" + encodeURIComponent("$creator:" + s.creator.toLowerCase()) + "'>" + Esc(s.creator) + "</a>" : "Unknown";
      html += "</dd>";
      if(s.skinpack)
        html += "<dt>Pack</dt><dd><a href='index.php?search=" + encodeURIComponent("$skinpack:" + s.skinpack.toLowerCase()) + "'>" + Esc(s.skinpack) + "</a></dd>";
      html += "<dt>License</dt><dd class='skin-license'><span>" + LicenseHTML(s.license) + "</span>";
      if(!choosing) {
        html += "<button type='button' class='skin-copy' title='Copy skin name' aria-label='Copy skin name " + Esc(s.name) + "'>";
        html += "<svg width='12' height='12' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2' fill='none' aria-hidden='true'><rect x='8' y='8' width='13' height='13' rx='2'/><path d='M15 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h1'/></svg></button>";
      }
      html += "</dd></dl>";
      html += "</div></div>";
    }
    var grid = document.getElementById("skingrid");
    grid.innerHTML = html || "<p class='skin-empty'>No matching skins. <button onclick='ResetFilters()'>Clear filters</button></p>";

    var canvases = grid.querySelectorAll("canvas");
    for(var i = 0; i < canvases.length; ++i)
      gridObserver.observe(canvases[i]);

    document.getElementById("skincount").textContent = Filtered.length + " / " + SkinList.skins.length + " skins";
    UpdateFacetUI();
    UpdateDownloadLink();
    if(gBulkMode)
      UpdateBulkBar();
  }

  function UpdateFacetUI() {
    var chips = document.querySelectorAll("#skinfacets .skin-chip");
    for(var i = 0; i < chips.length; ++i) {
      var facet = chips[i].getAttribute("data-facet");
      var value = chips[i].getAttribute("data-value");
      var active = facet == "uhd" ? gState.uhd == value : gState.type == value;
      chips[i].classList.toggle("active", active);
      chips[i].setAttribute("aria-pressed", active ? "true" : "false");
    }
    document.getElementById("licensefacet").value = gState.license;
    document.getElementById("tagfacet").value = gState.tag;
    document.getElementById("sortfacet").value = gState.sort;
    var direction = document.getElementById("sortdir");
    var ascending = gState.dir == "down";
    direction.classList.toggle("descending", !ascending);
    direction.title = ascending ? "Sort descending" : "Sort ascending";
    direction.setAttribute("aria-label", direction.title);
    var search = document.getElementById("skinsearch");
    if(document.activeElement != search)
      search.value = gState.search;
  }

  function FillLicenseFacet() {
    var seen = {};
    for(var i = 0; i < SkinList.skins.length; ++i)
      seen[SkinList.skins[i].license] = true;
    var names = Object.keys(seen).sort();
    var sel = document.getElementById("licensefacet");
    for(var i = 0; i < names.length; ++i) {
      if(names[i] == "")
        continue;
      var opt = document.createElement("option");
      opt.value = names[i];
      opt.textContent = names[i];
      sel.appendChild(opt);
    }
  }

  function FillTagFacet() {
    var names = Object.keys(gTagCounts).sort();
    var sel = document.getElementById("tagfacet");
    while(sel.options.length > 1)
      sel.remove(1);
    for(var i = 0; i < names.length; ++i) {
      var opt = document.createElement("option");
      opt.value = names[i];
      opt.textContent = names[i];
      sel.appendChild(opt);
    }
  }

  function ToggleDownloadMode() {
    if(gBulkMode)
      return;
    downloadMode = !downloadMode;
    RenderPage();
  }

  function ClearDownloadSelection() {
    downloadMode = false;
    downloadPicks = Object.create(null);
    RenderPage();
  }

  function UpdateDownloadLink() {
    var count = standardCount, hdCount = uhdCount;
    var picked = Object.keys(downloadPicks).length;
    var html = "";
    if(!gBulkMode && (count || picked || downloadMode)) {
      html += "<div class='download-group'><span>Download:</span>";
      var action = picked ? "DownloadSkins(false, true)" : "ToggleDownloadMode()";
      var hint = picked ? "Download selected skins" : (downloadMode ? "Exit selection mode" : "Choose skins to download");
      html += "<button type='button' title='" + hint + "' aria-pressed='" + downloadMode + "' onclick='" + action + "'>Selected (" + picked + (picked == 1 ? " Skin" : " Skins") + ")</button>";
      if(picked) {
        html += "<button type='button' onclick='DownloadSkins(false, true)'>Download</button>";
        html += "<button type='button' onclick='ClearDownloadSelection()' aria-label='Clear download selection'>Clear</button>";
      }
      html += "</div>";
      if(count) {
        html += "<div class='download-group'><span title='All matching skins'>All:</span>";
        html += "<button type='button' onclick='DownloadSkins(false)'>Standard (" + count + (count == 1 ? " Skin" : " Skins") + ")</button>";
        html += "<button type='button' onclick='DownloadSkins(true)'" + (hdCount ? "" : " disabled") + ">UHD (" + hdCount + (hdCount == 1 ? " Skin" : " Skins") + ")</button></div>";
      }
    }
    document.getElementById("skin_download_link").innerHTML = html;
  }

  var gSearchTimer = null;

  function OnSearchInput() {
    clearTimeout(gSearchTimer);
    gSearchTimer = setTimeout(function() {
      gState.search = document.getElementById("skinsearch").value;
      SyncURL();
      Render();
    }, 120);
  }

  function OnLicenseFacet() {
    gState.license = document.getElementById("licensefacet").value;
    SyncURL();
    Render();
  }

  function OnTagFacet() {
    gState.tag = document.getElementById("tagfacet").value;
    SyncURL();
    Render();
  }

  function OnSortFacet() {
    gState.sort = document.getElementById("sortfacet").value;
    SyncURL();
    Render();
  }

  function OnSortDir() {
    gState.dir = gState.dir == "down" ? "up" : "down";
    SyncURL();
    Render();
  }

  function ResetFilters() {
    gState.search = "";
    gState.type = "";
    gState.uhd = "";
    gState.license = "";
    gState.tag = "";
    gState.sort = "name";
    gState.dir = "down";
    SyncURL();
    Render();
  }

  document.getElementById("skinfacets").addEventListener("click", function(ev) {
    var chip = ev.target.closest(".skin-chip");
    if(!chip)
      return;
    var facet = chip.getAttribute("data-facet");
    var value = chip.getAttribute("data-value");
    if(facet == "uhd")
      gState.uhd = gState.uhd == value ? "" : value;
    else
      gState.type = value;
    SyncURL();
    Render();
  });

  function SetTagFilter(tag) {
    gState.tag = gState.tag == tag ? "" : tag;
    SyncURL();
    Render();
  }

  document.getElementById("skingrid").addEventListener("click", async function(ev) {
    var card = ev.target.closest(".skin-card");

    if(gBulkMode || (downloadMode && card && card.querySelector(".skin-pick"))) {
      ev.preventDefault();
      if(!card || (gBulkMode && bulkBar.inert))
        return;
      var pos = parseInt(card.getAttribute("data-idx"), 10);
      if(!Filtered[pos])
        return;
      var name = Filtered[pos].name;
      var picks = gBulkMode ? gPicked : downloadPicks;
      if(picks[name])
        delete picks[name];
      else
        picks[name] = true;
      card.classList.toggle("picked", !!picks[name]);
      card.querySelector(".skin-name").setAttribute("aria-pressed", !!picks[name]);
      card.querySelector(".skin-pick").innerHTML = picks[name] ? "&#9745;" : "&#9744;";
      if(gBulkMode)
        UpdateBulkBar();
      else
        UpdateDownloadLink();
      return;
    }

    var tagEl = ev.target.closest(".skin-badge.tag");
    if(tagEl) {
      SetTagFilter(tagEl.getAttribute("data-tag"));
      return;
    }
    if(ev.target.closest("a, .skin-tag-count, .skin-tag-list"))
      return;
    if(!card)
      return;
    var idx = parseInt(card.getAttribute("data-idx"), 10);
    if(!(idx >= 0 && idx < Filtered.length))
      return;
    if(ev.target.closest(".skin-copy")) {
      var skinName = Filtered[idx].name;
      try {
        await navigator.clipboard.writeText(skinName);
        Toast("Copied " + skinName);
      } catch {
        Toast("Could not copy the skin name. Check clipboard permissions.", "error");
      }
      return;
    }
    OpenSkinModal(Filtered[idx], card.querySelector(".skin-name"));
  });

  document.getElementById("skinmodalbox").addEventListener("click", function(ev) {
    var tagEl = ev.target.closest(".skin-badge.tag");
    if(tagEl) {
      CloseModal();
      SetTagFilter(tagEl.getAttribute("data-tag"));
    }
  });

  document.addEventListener("keydown", function(ev) {
    if(ev.key == "Escape")
      CloseModal();
  });

  function Toast(text, level) {
    var box = document.getElementById("toasts");
    var el = document.createElement("div");
    el.className = "skin-toast" + (level ? " " + level : "");
    el.textContent = text;
    el.onclick = function() { el.remove(); };
    box.appendChild(el);
    while(box.children.length > 5) {
      var oldest = box.querySelector(".skin-toast:not(.progress)");
      if(!oldest || oldest == el)
        break;
      oldest.remove();
    }
    setTimeout(function() { el.remove(); }, 6000);
  }

  function ProgressToast(text) {
    var el = document.createElement("div");
    el.className = "skin-toast progress";
    el.textContent = text;
    document.getElementById("toasts").appendChild(el);
    return {
      set: function(next) { el.textContent = next; },
      close: function() { el.remove(); }
    };
  }

  function ToastMessages(messages, quiet) {
    for(var i = 0; i < messages.length; ++i) {
      var level = messages[i].level;
      if(quiet && level != "error" && level != "warning")
        continue;
      Toast(messages[i].text, level == "error" ? "error" : (level == "warning" ? "warning" : ""));
    }
  }

  var loginDialog = document.getElementById("editorlogin");
  var loginForm = document.getElementById("loginform");
  var loginError = document.getElementById("loginerror");

  async function EditorRequest(endpoint, body, authorization) {
    var headers = { "X-Requested-With": "XMLHttpRequest" };
    if(authorization)
      headers.Authorization = authorization;
    var response = await fetch("edit/" + endpoint + ".php", {
      method: body ? "POST" : "GET", body, headers,
      mode: "same-origin", redirect: "error", cache: "no-store"
    });
    if(response.status == 401 && gUser)
      LeaveEditor();
    if(!response.ok)
      throw new Error("Editor request failed (" + response.status + ")");
    return response.json();
  }

  function ShowEditor(data) {
    if(!data.user)
      throw new Error("Missing editor identity");
    gUser = data.user;
    sessionStorage.setItem("skins-dash", "1");
    var login = document.getElementById("dashlogin");
    login.innerHTML = '<strong></strong><button type="button" onclick="LogOut(this)">Log out</button>';
    login.firstElementChild.textContent = gUser;
    document.getElementById("dashboard").style.display = "";
    RenderTiles();
  }

  function SignIn() {
    if(!window.isSecureContext || (location.protocol !== "https:" &&
        !["localhost", "127.0.0.1"].includes(location.hostname))) {
      Toast("Editor sign-in requires HTTPS.", "error");
      return;
    }
    loginError.textContent = "";
    loginDialog.showModal();
  }

  loginDialog.onclose = function() { loginForm.reset(); };
  loginForm.onsubmit = async function(event) {
    event.preventDefault();
    var submit = loginForm.querySelector('[type="submit"]');
    var password = document.getElementById("editorpassword");
    var name = document.getElementById("editorname").value;
    submit.disabled = true;
    loginForm.querySelector('[type="button"]').disabled = true;
    loginDialog.oncancel = function(event) { event.preventDefault(); };
    loginError.textContent = "";
    try {
      var bytes = new TextEncoder().encode(name + ":" + password.value);
      password.value = "";
      var data = await EditorRequest("login", new FormData(), "Basic " + btoa(String.fromCharCode(...bytes)));
      ShowEditor(data);
      loginDialog.close();
    } catch {
      loginError.textContent = "Sign-in failed. Check your username and password.";
      password.focus();
    } finally {
      submit.disabled = false;
      loginForm.querySelector('[type="button"]').disabled = false;
      loginDialog.oncancel = null;
    }
  };

  function LeaveEditor() {
    StopChangesLive();
    sessionStorage.removeItem("skins-dash");
    var url = new URL(location.href);
    url.searchParams.delete("dash");
    location.replace(url.href);
  }

  async function LogOut(button) {
    button.disabled = true;
    try {
      await EditorRequest("whoami", new FormData());
      LeaveEditor();
    } catch {
      button.disabled = false;
      Toast("Logout failed. Please try again.", "error");
    }
  }

  function RenderTiles() {
    var total = SkinList.skins.length, community = 0, uhd = 0, newest = "";
    var licenses = {};
    for(var i = 0; i < total; ++i) {
      var s = SkinList.skins[i];
      if(s.type == "community")
        ++community;
      if(s.hd.uhd)
        ++uhd;
      if(s.date > newest)
        newest = s.date;
      licenses[s.license] = true;
    }
    var html = "";
    html += "<div class='skin-tile'><b>" + total + "</b><span>skins</span></div>";
    html += "<div class='skin-tile'><b>" + community + "</b><span>community</span></div>";
    html += "<div class='skin-tile'><b>" + uhd + "</b><span>UHD</span></div>";
    html += "<div class='skin-tile'><b>" + Object.keys(licenses).length + "</b><span>license values</span></div>";
    html += "<div class='skin-tile'><b>" + Object.keys(gTagCounts).length + "</b><span>tags</span></div>";
    html += "<div class='skin-tile'><b>" + (newest || "-") + "</b><span>latest addition</span></div>";
    document.getElementById("dashtiles").innerHTML = html;
  }

  function TogglePanel(which) {
    var panels = { tags: "tagspanel", health: "healthpanel", changes: "changespanel" };
    var target = document.getElementById(panels[which]);
    var show = target.style.display == "none";
    for(var key in panels)
      document.getElementById(panels[key]).style.display = "none";
    StopChangesLive();
    if(!show)
      return;
    target.style.display = "";
    if(which == "health")
      LoadHealth();
    else if(which == "changes") {
      LoadChanges();
      StartChangesLive();
    }
    else
      RenderTagPanel();
  }

  function PostTags(fields, cb) {
    var fd = new FormData();
    for(var key in fields)
      fd.append(key, fields[key]);
    return EditorRequest("tag_skins", fd).then(function(data) {
      ToastMessages(data.messages || []);
      if(data.ok && cb)
        cb();
    }).catch(function(err) {
      Toast("tag request failed: " + err.message, "error");
    });
  }

  function RenderTagPanel() {
    var panel = document.getElementById("tagspanel");
    panel.innerHTML =
      "<p><input type='text' id='tagfilter' placeholder='Filter tags' style='padding: 4px 8px;'> " +
      "<span id='tagtotal' style='opacity: 0.7;'></span></p><div id='tagrows'></div>";
    panel.querySelector("#tagfilter").addEventListener("input", DrawTagRows);
    panel.onclick = function(ev) {
      var link = ev.target.closest("a[data-act]");
      if(!link)
        return;
      ev.preventDefault();
      var tag = link.getAttribute("data-tag");
      if(link.getAttribute("data-act") == "filter")
        SetTagFilter(tag);
      else if(link.getAttribute("data-act") == "rename")
        RenameTag(tag);
      else
        DeleteTag(tag);
    };
    DrawTagRows();
  }

  function DrawTagRows() {
    var input = document.getElementById("tagfilter");
    if(!input)
      return;
    var needle = input.value.trim().toLowerCase();
    var names = TagNamesByUse();
    document.getElementById("tagtotal").textContent = names.length + " tags in use";

    var html = "<table>", shown = 0;
    for(var i = 0; i < names.length; ++i) {
      if(needle != "" && names[i].indexOf(needle) == -1)
        continue;
      var tag = Esc(names[i]);
      html += "<tr><td><a href='#' data-act='filter' data-tag='" + tag + "'>#" + tag + "</a></td>";
      html += "<td>" + gTagCounts[names[i]] + "</td>";
      html += "<td><a href='#' data-act='rename' data-tag='" + tag + "'>rename</a>&emsp;";
      html += "<a href='#' data-act='delete' data-tag='" + tag + "'>delete</a></td></tr>";
      ++shown;
    }
    html += "</table>";
    if(names.length == 0)
      html = "<p>No tags yet. Add some from a skin's editor or in bulk tag mode.</p>";
    else if(shown == 0)
      html = "<p>No tag matches that filter.</p>";
    document.getElementById("tagrows").innerHTML = html;
  }

  function RenameTag(tag) {
    var next = window.prompt("Rename #" + tag + " to:", tag);
    if(next == null)
      return;
    next = CleanTag(next);
    if(next == "") {
      Toast("that name cannot be used as a tag", "error");
      return;
    }
    if(gTagCounts[next] != null && !window.confirm("#" + next + " already exists. Merge #" + tag + " into it?"))
      return;
    PostTags({ op: "rename", tag: tag, to: next }, function() {
      ReloadSkins(DrawTagRows);
    });
  }

  function DeleteTag(tag) {
    if(!window.confirm("Remove #" + tag + " from all " + gTagCounts[tag] + " skins? The skins themselves stay."))
      return;
    PostTags({ op: "delete", tag: tag }, function() {
      ReloadSkins(DrawTagRows);
    });
  }

  var gBulkMode = false;
  var gPicked = Object.create(null);
  var gBulkPicker = null;

  var gCommonTags = [];

  var bulkBar = document.getElementById("bulkbar");
  new ResizeObserver(function() {
    var space = bulkBar.offsetHeight + 16 + "px";
    document.getElementById("toasts").style.bottom = gBulkMode ? space : "";
    document.getElementById("contentblock").style.paddingBottom = gBulkMode ? space : "";
  }).observe(bulkBar);

  function ToggleBulkMode() {
    if(bulkBar.inert)
      return;
    downloadMode = false;
    gBulkMode = !gBulkMode;
    gPicked = Object.create(null);
    gCommonTags = [];
    bulkBar.style.display = gBulkMode ? "" : "none";
    document.getElementById("bulktoggle").textContent = gBulkMode ? "Abort bulk edit" : "Bulk tag mode";
    var host = document.getElementById("bulktags");
    host.replaceChildren();
    gBulkPicker = gBulkMode ? TagPicker(host, []) : null;
    RenderPage();
  }

  function UpdateBulkBar() {
    var count = Object.keys(gPicked).length;
    document.getElementById("bulkcount").textContent = count + " selected";
    document.getElementById("bulksave").disabled = count == 0;
    document.getElementById("bulkall").disabled = Filtered.length == 0;

    var selected = SkinList.skins.filter(function(skin) { return gPicked[skin.name]; });
    var common = selected.length ? (selected[0].tags || []).filter(function(tag) {
      return selected.every(function(skin) { return (skin.tags || []).includes(tag); });
    }) : [];
    var draft = count ? gBulkPicker.tags() : [];
    var next = common.filter(function(tag) { return !gCommonTags.includes(tag) || draft.includes(tag); });
    draft.forEach(function(tag) {
      if(!gCommonTags.includes(tag) && !common.includes(tag))
        next.push(tag);
    });
    gCommonTags = common;
    gBulkPicker.set(next);
  }

  function BulkSelectAll() {
    for(var skin of Filtered.slice(PageStart(), PageStart() + pageSize))
      gPicked[skin.name] = true;
    RenderPage();
  }

  function BulkClear() {
    gPicked = Object.create(null);
    gCommonTags = [];
    RenderPage();
  }

  function BulkApply() {
    var names = Object.keys(gPicked);
    if(!names.length || bulkBar.inert)
      return;
    var tags = gBulkPicker.tags();
    var add = tags.filter(function(tag) { return !gCommonTags.includes(tag); });
    var remove = gCommonTags.filter(function(tag) { return !tags.includes(tag); });
    if(!add.length && !remove.length) {
      Toast("No tag changes to save.");
      return;
    }
    if(names.length > 50 && !window.confirm("Save tag changes for " + names.length + " skins?"))
      return;
    bulkBar.inert = true;
    return PostTags({ op: "edit", skins: JSON.stringify(names), tags: add.join(","), remove: remove.join(",") }, function() {
      bulkBar.inert = false;
      ToggleBulkMode();
      ReloadSkins();
    }).finally(function() { bulkBar.inert = false; });
  }

  function LoadHealth() {
    var panel = document.getElementById("healthpanel");
    panel.textContent = "checking ...";
    EditorRequest("health").then(function(h) {
      if(h.error) {
        panel.textContent = h.error;
        return;
      }
      var html = "";
      html += "<p><strong>" + h.skin_count + "</strong> entries&emsp;";
      html += "<strong>" + h.missing_files_total + "</strong> missing files&emsp;";
      html += "<strong>" + h.orphan_files_total + "</strong> orphan files&emsp;";
      html += "<strong>" + h.case_conflicts.length + "</strong> case conflicts</p>";
      if(h.missing_files.length > 0) {
        html += "<p><strong>Missing files</strong> (entry exists, file does not):</p><table>";
        for(var i = 0; i < h.missing_files.length; ++i)
          html += "<tr><td>" + Esc(h.missing_files[i].skin) + "</td><td>" + Esc(h.missing_files[i].path) + "</td></tr>";
        html += "</table>";
      }
      if(h.orphan_files.length > 0) {
        html += "<p><strong>Orphan files</strong> (file exists, no entry):</p><table>";
        for(var i = 0; i < h.orphan_files.length; ++i)
          html += "<tr><td>" + Esc(h.orphan_files[i]) + "</td></tr>";
        html += "</table>";
      }
      if(h.case_conflicts.length > 0) {
        html += "<p><strong>Case conflicts</strong>:</p><table>";
        for(var i = 0; i < h.case_conflicts.length; ++i)
          html += "<tr><td>" + Esc(h.case_conflicts[i][0]) + "</td><td>" + Esc(h.case_conflicts[i][1]) + "</td></tr>";
        html += "</table>";
      }
      html += "<p><strong>License histogram</strong>:</p><table>";
      var names = Object.keys(h.licenses).sort(function(a, b) { return h.licenses[b] - h.licenses[a]; });
      for(var i = 0; i < names.length; ++i)
        html += "<tr><td>" + Esc(names[i] == "" ? "(empty)" : names[i]) + "</td><td>" + h.licenses[names[i]] + "</td></tr>";
      html += "</table>";
      panel.innerHTML = html;
    }).catch(function(err) {
      panel.textContent = "health check failed: " + err.message;
    });
  }

  function ShowValue(value) {
    if(value === "" || value == null)
      return "(none)";
    if(value === true)
      return "yes";
    if(value === false)
      return "no";
    return String(value);
  }

  function SplitTags(csv) {
    return (csv == null || csv === "") ? [] : String(csv).split(",");
  }

  function FieldLabel(field) {
    if(field == "skinpack")
      return "pack";
    if(field == "hd image")
      return "HD image";
    return field;
  }

  function ChangeLine(field, body) {
    return "<div class='change'><span class='field'>" + Esc(FieldLabel(field)) + "</span><span>" + body + "</span></div>";
  }

  function TagDelta(wasCsv, nowCsv) {
    var before = SplitTags(wasCsv), after = SplitTags(nowCsv), out = [];
    for(var i = 0; i < after.length; ++i) {
      if(before.indexOf(after[i]) == -1)
        out.push("<span class='added'>#" + Esc(after[i]) + "</span>");
    }
    for(var j = 0; j < before.length; ++j) {
      if(after.indexOf(before[j]) == -1)
        out.push("<span class='dropped'>#" + Esc(before[j]) + "</span>");
    }
    return out.join(" ");
  }

  function ChangeNote(entry) {
    var d = entry.details || {};

    if(entry.action.indexOf("tag ") == 0) {
      var parts = [];
      if(d.to != null)
        parts.push("now #" + d.to);
      if(d.skins != null)
        parts.push("on " + d.skins + (d.skins == 1 ? " skin" : " skins"));
      return "<span class='quiet'>" + Esc(parts.join(", ")) + "</span>";
    }

    if(entry.action == "update") {
      var was = d.was || {};
      var fields = (d.changed || "").split(", ");
      var out = [];
      for(var i = 0; i < fields.length; ++i) {
        var name = fields[i];
        if(name == "")
          continue;
        if(name == "image" || name == "hd image")
          out.push(ChangeLine(name, "<span class='quiet'>replaced</span>"));
        else if(name == "tags" && was.tags != null)
          out.push(ChangeLine("tags", TagDelta(was.tags, d.tags)));
        else if(d[name] == null || was[name] == null)
          out.push(ChangeLine(name, "<span class='quiet'>changed</span>"));
        else
          out.push(ChangeLine(name, "<span class='quiet'>" + Esc(ShowValue(was[name])) + "</span> -> " + Esc(ShowValue(d[name]))));
      }
      return out.join("");
    }

    if(entry.action == "add") {
      var bits = [];
      if(d.creator)
        bits.push("by " + d.creator);
      if(d.skinpack)
        bits.push("pack " + d.skinpack);
      if(d.license)
        bits.push(d.license);
      if(d.tags)
        bits.push("#" + d.tags.split(",").join(" #"));
      return "<span class='quiet'>" + Esc(bits.join(", ")) + "</span>";
    }

    return "";
  }

  function SubjectCell(entry) {
    var isTag = entry.action.indexOf("tag ") == 0;
    var names = isTag ? String(entry.skin || "").split(", ") : [String(entry.skin || "")];
    var links = [];
    for(var i = 0; i < names.length; ++i) {
      if(names[i] == "")
        continue;
      links.push("<a href='#' data-jump='" + (isTag ? "tag" : "skin") + "' data-name='" + Esc(names[i]) + "'>" +
                 (isTag ? "#" : "") + Esc(names[i]) + "</a>");
    }
    return "<span style='opacity: 0.6;'>" + (isTag ? "tag" : "skin") + ":</span> " + (links.length ? links.join(", ") : "-");
  }

  function JumpToSkin(name) {
    gState.search = "$skin:" + name.toLowerCase();
    gState.type = "";
    gState.uhd = "";
    gState.license = "";
    gState.tag = "";
    SyncURL();
    Render();
    if(Filtered.length == 0)
      Toast("\"" + name + "\" is not in the database any more", "warning");
  }

  var gChangesTimer = null;
  var gChangesShown = "";
  var gChangesKeys = null;

  function ChangeKey(entry) {
    return (entry.ts || "") + "|" + (entry.action || "") + "|" + (entry.skin || "");
  }

  function StopChangesLive() {
    if(gChangesTimer != null) {
      clearInterval(gChangesTimer);
      gChangesTimer = null;
    }
  }

  function StartChangesLive() {
    StopChangesLive();
    gChangesTimer = setInterval(function() {
      if(!document.hidden)
        LoadChanges(true);
    }, 5000);
  }

  function RefreshChangesIfOpen() {
    if(document.getElementById("changespanel").style.display != "none")
      LoadChanges(true);
  }

  document.addEventListener("visibilitychange", function() {
    if(!document.hidden)
      RefreshChangesIfOpen();
  });

  function LoadChanges(quiet) {
    var panel = document.getElementById("changespanel");
    if(!quiet) {
      panel.textContent = "loading ...";
      gChangesShown = "";
      gChangesKeys = null;
    }
    EditorRequest("audit").then(function(data) {
      var entries = data.entries || [];
      var signature = JSON.stringify(entries);
      if(signature == gChangesShown)
        return;

      if(entries.length == 0) {
        gChangesShown = signature;
        panel.textContent = "No recorded changes yet (the audit log starts with the first edit made through this page).";
        return;
      }

      var before = gChangesKeys;
      var keys = {};
      for(var k = 0; k < entries.length; ++k)
        keys[ChangeKey(entries[k])] = true;

      var html = "<p style='opacity: 0.65;'>" + entries.length + " most recent, newest first, updating live.</p>";
      html += "<table><thead><tr>";
      html += "<th>Timestamp</th>";
      html += "<th>Editor</th>";
      html += "<th>Action</th>";
      html += "<th>Skin/Tag</th>";
      html += "<th>Details</th>";
      html += "</tr></thead><tbody>";

      for(var i = 0; i < entries.length; ++i) {
        var e = entries[i];
        var fresh = (before != null && before[ChangeKey(e)] == null) ? " class='fresh'" : "";
        html += "<tr" + fresh + "><td>" + Esc((e.ts || "").replace("T", " ").substring(0, 19)) + "</td>";
        html += "<td>" + Esc(e.user || "?") + "</td>";
        html += "<td>" + Esc(e.action || "?") + "</td>";
        html += "<td>" + SubjectCell(e) + "</td>";
        html += "<td>" + ChangeNote(e) + "</td></tr>";
      }
      html += "</tbody></table>";

      gChangesKeys = keys;
      gChangesShown = signature;
      var reading = panel.scrollTop;
      panel.innerHTML = html;
      panel.scrollTop = reading;

      panel.onclick = function(ev) {
        var link = ev.target.closest("a[data-jump]");
        if(!link)
          return;
        ev.preventDefault();
        var name = link.getAttribute("data-name");
        if(link.getAttribute("data-jump") == "tag")
          SetTagFilter(name);
        else
          JumpToSkin(name);
      };
    }).catch(function(err) {
      if(!quiet)
        panel.textContent = "failed to load audit log: " + err.message;
    });
  }

  function PostModify(formData, cb, quiet) {
    EditorRequest("modify_skin", formData).then(function(data) {
      ToastMessages(data.messages || [], quiet);
      cb(data.ok);
    }).catch(function(err) {
      Toast("request failed: " + err.message, "error");
      cb(false);
    });
  }

  function ReloadSkins(cb, bustImages) {
    if(bustImages) {
      ImgCache.clear();
      gImgBust = "?v=" + Date.now();
    }
    fetch("skin/skins.json", FreshJSON).then(function(resp) { return resp.json(); }).then(function(data) {
      SkinList = data;
      CountTags();
      FillTagFacet();
      if(gState.tag != "" && gTagCounts[gState.tag] == null) {
        gState.tag = "";
        SyncURL();
      }
      var y = window.scrollY;
      Render();
      window.scrollTo(0, y);
      if(gUser)
        RenderTiles();
      RefreshChangesIfOpen();
      if(cb)
        cb();
    }).catch(function(err) {
      Toast("could not refresh the skin list: " + err.message + " - reload the page", "error");
    });
  }

  function MetaFormData(meta) {
    var fd = new FormData();
    fd.append("creator", meta.creator);
    fd.append("skin_pack", meta.skinpack);
    fd.append("skin_license", meta.license);
    fd.append("skin_type", meta.type);
    fd.append("game_version", "tw-0.6");
    fd.append("skin_part", "full");
    fd.append("modifyaction", "add");
    if(meta.tags != null)
      fd.append("skin_tags", meta.tags);
    if(meta.uhd)
      fd.append("skinisuhd", "on");
    return fd;
  }

  function ValidateSkinFile(file, cb) {
    if(!file.name.toLowerCase().endsWith(".png")) {
      cb("file name must end with .png: " + file.name);
      return;
    }
    var url = URL.createObjectURL(file);
    var img = new Image();
    img.onload = function() {
      URL.revokeObjectURL(url);
      if(img.naturalWidth % 8 != 0 || img.naturalHeight % 4 != 0 || img.naturalWidth != 2 * img.naturalHeight)
        cb("bad dimensions " + img.naturalWidth + "x" + img.naturalHeight + " (need width % 8 == 0, height % 4 == 0, ratio 2:1): " + file.name);
      else
        cb(null, img);
    };
    img.onerror = function() {
      URL.revokeObjectURL(url);
      cb("not a readable image: " + file.name);
    };
    img.src = url;
  }

  function SaveSkinMeta(skin, meta, cb) {
    var fd = MetaFormData(meta);
    fd.append("skin_name", SkinFile(skin));
    PostModify(fd, cb);
  }

  function UploadSkinFile(file, meta, cb, quiet) {
    var fd = MetaFormData(meta);
    fd.append("image", file, file.name);
    PostModify(fd, cb, quiet);
  }

  function DeleteSkin(skin, cb) {
    var fd = new FormData();
    fd.append("modifyaction", "delete");
    fd.append("skin_name", SkinFile(skin));
    PostModify(fd, cb);
  }

  var disposeStudio = null;
  var studioTrigger = null;

  function CloseModal() {
    document.getElementById("skinmodal").style.display = "none";
    if(disposeStudio) {
      disposeStudio();
      disposeStudio = null;
    }
    var box = document.getElementById("skinmodalbox");
    if(box.classList.contains("studio-open")) {
      box.classList.remove("studio-open");
      box.removeAttribute("role");
      box.removeAttribute("aria-modal");
      box.removeAttribute("aria-labelledby");
      box.replaceChildren();
      if(studioTrigger && studioTrigger.isConnected)
        studioTrigger.focus({preventScroll: true});
      studioTrigger = null;
    }
  }

  document.getElementById("skinmodalbox").addEventListener("keydown", function(event) {
    if(event.key != "Tab" || !this.classList.contains("studio-open"))
      return;
    var controls = Array.from(this.querySelectorAll("button, a[href], input, select, summary, [tabindex='0']"))
      .filter(function(element) { return !element.disabled && element.getClientRects().length; });
    var first = controls[0], last = controls[controls.length - 1];
    if(event.shiftKey && event.target === first || !event.shiftKey && event.target === last) {
      event.preventDefault();
      (event.shiftKey ? last : first).focus();
    }
  });

  function ModalMetaInputs(skin) {
    var html = "";
    html += "<label>Creator</label><input type='text' id='m_creator' value='" + Esc(skin ? skin.creator : "") + "'>";
    html += "<label>Skin pack</label><input type='text' id='m_pack' value='" + Esc(skin ? skin.skinpack : "") + "'>";
    html += "<label>License</label><input type='text' id='m_license' placeholder='unknown' value='" + Esc(skin ? skin.license : "") + "'>";
    html += "<label>Tags</label><div id='m_tags'></div>";
    html += "<label>Type</label><select id='m_type'>";
    html += "<option value='normal'" + (!skin || skin.type == "normal" ? " selected" : "") + ">normal</option>";
    html += "<option value='community'" + (skin && skin.type == "community" ? " selected" : "") + ">community</option>";
    html += "</select>";
    return html;
  }

  var gModalTags = null;

  function MountModalTags(skin) {
    gModalTags = TagPicker(document.getElementById("m_tags"), skin ? (skin.tags || []) : []);
  }

  function ModalMeta() {
    return {
      creator: document.getElementById("m_creator").value,
      skinpack: document.getElementById("m_pack").value,
      license: document.getElementById("m_license").value || "unknown",
      type: document.getElementById("m_type").value,
      tags: gModalTags ? gModalTags.tags().join(", ") : "",
      uhd: false
    };
  }

  function OpenSkinModal(skin, trigger) {
    CloseModal();
    studioTrigger = trigger;
    var box = document.getElementById("skinmodalbox");
    var path = SkinURL(skin, false);
    var uhdPath = skin.hd.uhd ? SkinURL(skin, true) : "";
    var html = "<div class='studio-heading'><div><h3 id='studio-title'>" + Esc(skin.name) + "</h3>";
    html += "<span class='studio-author'>by " + Esc(skin.creator || "Unknown") + "</span>";
    html += "<div class='studio-meta'><span>" + Esc(SkinCategory(skin.type)) + "</span>";
    if(skin.skinpack)
      html += "<span>Pack <b>" + Esc(skin.skinpack) + "</b></span>";
    if(skin.date)
      html += "<span>Added <b>" + Esc(skin.date) + "</b></span>";
    html += "<span>License " + LicenseHTML(skin.license) + "</span>";
    if(skin.tags && skin.tags.length)
      html += BadgeHTML(skin);
    html += "</div></div><button type='button' class='studio-close' onclick='CloseModal()'>Close</button>";
    html += "<span class='studio-hint'>Aim with the pointer or arrow keys</span></div>";
    html += "<div id='studio-host'><div class='skin-preview'>Loading preview...</div></div>";
    html += "<div class='studio-footer'><div class='studio-actions'></div><div class='studio-downloads'>";
    html += "<a href='" + Esc(path) + "' download='" + Esc(skin.name) + ".png'>Download Standard</a>";
    if(uhdPath)
      html += "<a href='" + Esc(uhdPath) + "' download='" + Esc(skin.name) + ".png'>Download UHD</a>";
    html += "</div></div>";

    if(gUser) {
      html += "<details class='studio-editor'><summary>Edit skin</summary>";
      html += ModalMetaInputs(skin);
      html += "<label>Replace image (optional)</label><input type='file' id='m_file' accept='.png'>";
      html += "<label><input type='checkbox' id='m_uhd' style='width: auto;'> uploaded file is the UHD variant</label>";
      html += "<div class='skin-modal-actions'>";
      html += "<button class='primary' onclick='ModalSave();'>Save</button>";
      html += "<button class='danger' onclick='ModalDelete();'>Delete</button></div></details>";
    }

    box.innerHTML = html;
    box.classList.add("studio-open");
    box.setAttribute("role", "dialog");
    box.setAttribute("aria-modal", "true");
    box.setAttribute("aria-labelledby", "studio-title");
    document.getElementById("skinmodal").style.display = "";
    box.scrollTop = 0;
    box.querySelector(".studio-close").focus({preventScroll: true});
    gModalSkin = skin;
    gModalTags = null;
    if(gUser)
      MountModalTags(skin);

    var host = document.getElementById("studio-host");
    import("./studio.js").then(function(studio) {
      if(!host.isConnected)
        return;
      disposeStudio = studio.mountStudio(host, {
        name: skin.name,
        actions: box.querySelector(".studio-actions"),
        credit: skin.name + " by " + (skin.creator || "Unknown") + " (" + (skin.license || "Unknown") + ")",
        standard: path + gImgBust,
        uhd: uhdPath ? uhdPath + gImgBust : "",
        notify: Toast,
        save: saveAs
      });
    }).catch(function() {
      if(!host.isConnected)
        return;
      host.innerHTML = "<div class='skin-preview'><canvas width='96' height='64'></canvas></div>";
      ImageFor(skin, function(img) {
        if(host.isConnected)
          OnTeeSkinRender(host.querySelector("canvas"), img);
      });
      Toast("Interactive preview unavailable. Showing the basic preview.", "warning");
    });
  }

  var gModalSkin = null;

  function ModalSave() {
    var skin = gModalSkin;
    var meta = ModalMeta();
    meta.uhd = document.getElementById("m_uhd").checked;
    var fileInput = document.getElementById("m_file");
    var replacedImage = fileInput.files.length > 0;
    var done = function(ok) {
      if(ok) {
        CloseModal();
        ReloadSkins(null, replacedImage);
      }
    };

    if(replacedImage) {
      var file = fileInput.files[0];
      ValidateSkinFile(file, function(err) {
        if(err) {
          Toast(err, "error");
          return;
        }
        if(file.name != SkinFile(skin)) {
          Toast("file must be named \"" + SkinFile(skin) + "\" to replace this skin (got \"" + file.name + "\")", "error");
          return;
        }
        UploadSkinFile(file, meta, done);
      });
    }
    else {
      if(meta.uhd) {
        Toast("select a file to upload as the UHD variant", "error");
        return;
      }
      SaveSkinMeta(skin, meta, done);
    }
  }

  function ModalDelete() {
    var skin = gModalSkin;
    if(!window.confirm("Delete skin \"" + skin.name + "\"? This removes the image files and the database entry."))
      return;
    DeleteSkin(skin, function(ok) {
      if(ok) {
        CloseModal();
        ReloadSkins();
      }
    });
  }

  function OpenAddModal() {
    CloseModal();
    var box = document.getElementById("skinmodalbox");
    var html = "";
    html += "<h3>Add skin</h3>";
    html += "<div class='skin-drop' id='dropzone' onclick=\"document.getElementById('a_file').click();\">";
    html += "Drop .png files here or click to choose<br><span style='font-size: 0.8em; opacity: 0.7;'>width % 8 == 0, height % 4 == 0, ratio 2:1</span>";
    html += "</div>";
    html += "<input type='file' id='a_file' accept='.png' multiple style='display: none;' onchange='AddFilesChosen(this.files);'>";
    html += "<div id='a_filelist' style='font-size: 0.85em; margin-top: 6px;'></div>";
    html += ModalMetaInputs(null);
    html += "<label><input type='checkbox' id='m_uhd' style='width: auto;'> files are UHD variants of existing skins</label>";
    html += "<div class='skin-modal-actions'>";
    html += "<button class='primary' onclick='AddModalSubmit();'>Add</button>";
    html += "<button onclick='CloseModal();'>Cancel</button>";
    html += "</div>";
    box.innerHTML = html;
    document.getElementById("skinmodal").style.display = "";
    gAddFiles = [];
    MountModalTags(null);

    var drop = document.getElementById("dropzone");
    drop.addEventListener("dragover", function(ev) { ev.preventDefault(); drop.classList.add("dragover"); });
    drop.addEventListener("dragleave", function() { drop.classList.remove("dragover"); });
    drop.addEventListener("drop", function(ev) {
      ev.preventDefault();
      drop.classList.remove("dragover");
      AddFilesChosen(ev.dataTransfer.files);
    });
  }

  var gAddFiles = [];

  function AddFilesChosen(files) {
    var pending = files.length;
    for(var i = 0; i < files.length; ++i) {
      (function(file) {
        ValidateSkinFile(file, function(err) {
          if(err)
            Toast(err, "error");
          else
            gAddFiles.push(file);
          if(--pending == 0) {
            var names = [];
            for(var j = 0; j < gAddFiles.length; ++j)
              names.push(Esc(gAddFiles[j].name));
            document.getElementById("a_filelist").innerHTML = names.length ? "ready: " + names.join(", ") : "";
          }
        });
      })(files[i]);
    }
  }

  function AddModalSubmit() {
    if(gAddFiles.length == 0) {
      Toast("choose at least one valid .png file", "error");
      return;
    }
    var meta = ModalMeta();
    meta.uhd = document.getElementById("m_uhd").checked;
    var queue = gAddFiles.slice();
    var total = queue.length;
    var okCount = 0;
    var batch = total > 1;
    var progress = batch ? ProgressToast("adding 0 / " + total + " ...") : null;

    var next = function() {
      if(queue.length == 0) {
        if(progress) {
          progress.close();
          Toast(okCount + " of " + total + " skins added" + (okCount < total ? ", " + (total - okCount) + " failed" : ""));
        }
        CloseModal();
        ReloadSkins(null, true);
        return;
      }
      var file = queue.shift();
      if(progress)
        progress.set("adding " + (total - queue.length) + " / " + total + ": " + file.name);
      UploadSkinFile(file, meta, function(ok) {
        if(ok)
          ++okCount;
        next();
      }, batch);
    };
    next();
  }

  function OnZipPicked(files) {
    if(files.length == 0)
      return;
    var zipFile = files[0];
    JSZip.loadAsync(zipFile).then(function(zip) {
      var names = Object.keys(zip.files).filter(function(n) {
        return !zip.files[n].dir && n.toLowerCase().endsWith(".png") && n.indexOf("/") == -1;
      });
      if(names.length == 0) {
        Toast("no top-level .png files in this zip", "error");
        return;
      }
      if(!window.confirm("Add " + names.length + " skin(s) from " + zipFile.name + "? They will use the metadata you enter next."))
        return;

      var creator = window.prompt("Creator for all skins in this zip:", "") || "";
      var pack = window.prompt("Skin pack name (empty for none):", zipFile.name.replace(/\.zip$/i, "")) || "";
      var license = window.prompt("License:", "unknown") || "unknown";
      var meta = { creator: creator, skinpack: pack, license: license, type: "community", uhd: false };

      var queue = names.slice();
      var okCount = 0;
      var progress = ProgressToast("importing 0 / " + names.length + " ...");
      var next = function() {
        if(queue.length == 0) {
          progress.close();
          Toast("zip import done, " + okCount + " of " + names.length + " added");
          ReloadSkins(null, true);
          return;
        }
        var name = queue.shift();
        progress.set("importing " + (names.length - queue.length) + " / " + names.length + ": " + name);
        zip.files[name].async("blob").then(function(image) {
          var fd = MetaFormData(meta);
          fd.append("image", image, name);
          PostModify(fd, function(ok) {
            if(ok)
              ++okCount;
            next();
          }, true);
        }).catch(function(err) {
          Toast("cannot read " + name + " from the zip: " + err.message, "error");
          next();
        });
      };
      next();
    }).catch(function(err) {
      Toast("cannot read zip: " + err.message, "error");
    });
    document.getElementById("zipinput").value = "";
  }

  function DownloadSkins(asUHD, selectedOnly = false) {
    var source = selectedOnly ? SkinList.skins : Filtered;
    var list = source.filter(function(skin) {
      return skin.type != "template" && (!selectedOnly || downloadPicks[skin.name]) && (!asUHD || skin.hd.uhd);
    });
    if(!list.length)
      return;

    var dialog = document.getElementById("downloadwarning");
    var confirmButton = document.getElementById("downloadconfirm");
    var quality = document.getElementById("downloadquality");
    var preferUHD = document.getElementById("preferuhd");
    quality.hidden = !selectedOnly || !list.some(function(skin) { return skin.hd.uhd; });
    document.getElementById("standardonly").checked = true;
    var format = selectedOnly ? "selected" : (asUHD ? "UHD" : "Standard");
    document.getElementById("downloadtitle").textContent = "Download " + list.length + " " + format + (list.length == 1 ? " skin?" : " skins?");
    confirmButton.onclick = function() {
      var useUHD = asUHD || (!quality.hidden && preferUHD.checked);
      dialog.close();
      StartSkinDownload(list.map(function(skin) {
        return { name: SkinFile(skin), path: SkinURL(skin, useUHD && skin.hd.uhd) };
      }));
    };
    dialog.onclose = function() { confirmButton.onclick = null; };
    dialog.showModal();
  }

  var downloading = false;
  async function StartSkinDownload(list) {
    if(downloading) {
      Toast("A download is already being prepared.", "warning");
      return;
    }
    downloading = true;
    Toast("Preparing " + list.length + " skins...");
    var zip = new JSZip();
    var pending = list.values();
    var failed = 0;

    async function fetchNext() {
      for(var item of pending) {
        try {
          var response = await fetch(item.path);
          if(!response.ok)
            throw new Error(String(response.status));
          zip.file(item.name, await response.arrayBuffer());
        } catch {
          ++failed;
        }
      }
    }

    try {
      await Promise.all(Array.from({ length: Math.min(8, list.length) }, fetchNext));
      if(failed == list.length) {
        Toast("Could not download any skins.", "error");
        return;
      }
      saveAs(await zip.generateAsync({ type: "blob" }), "skins.zip");
      if(failed)
        Toast(failed + " skin(s) failed to download", "warning");
    } catch {
      Toast("Could not create the ZIP. Try selecting fewer skins.", "error");
    } finally {
      downloading = false;
    }
  }

  InitFromParams();

  fetch("skin/skins.json", FreshJSON).then(function(resp) { return resp.json(); }).then(function(data) {
    SkinList = data;
    CountTags();
    FillLicenseFacet();
    FillTagFacet();
    Render();
    var promptLogin = GetParams(location.search).dash == "1";
    if(sessionStorage.getItem("skins-dash") == "1")
      EditorRequest("whoami").then(ShowEditor).catch(function() {
        sessionStorage.removeItem("skins-dash");
        if(promptLogin) SignIn();
      });
    else if(promptLogin)
      SignIn();
  });
</script>
