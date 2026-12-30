// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Teacher side: live 3D preview in the editing form, clickable list of all model parts,
 * auto-detected animation clips and multi-part highlight sync with correctparts.
 *
 * @module     qtype_gear/editpreview
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {mount} from 'mod_gear/embed';
import {resolveSource} from 'filter_gear/viewer';

const COLOR_CORRECT = 0x22c55e;

/**
 * Show a status message inside the preview container.
 *
 * @param {HTMLElement} container
 * @param {string} message
 * @returns {HTMLDivElement}
 */
const showStatus = (container, message) => {
    container.textContent = '';
    const box = document.createElement('div');
    box.className = 'qtype-gear-status';
    box.textContent = message;
    container.appendChild(box);
    return box;
};

/**
 * Parse lines from the correctparts textarea.
 *
 * @param {HTMLTextAreaElement} textarea
 * @returns {string[]}
 */
const readParts = (textarea) => textarea.value.split(/\r?\n/).map((line) => line.trim()).filter((line) => line !== '');

/**
 * Initialise the preview.
 *
 * @param {Object} config viewer, pick, model, clip, cliplist, parts, partlist, defaultclips,
 *   uploadedurl, ariaLabel, loading, error, partlistlabel
 */
export const init = (config) => {
    const container = document.getElementById(config.viewer);
    const pick = document.getElementById(config.pick);
    const model = document.getElementById(config.model);
    const clip = document.getElementById(config.clip);
    const cliplist = config.cliplist ? document.getElementById(config.cliplist) : null;
    const parts = document.getElementById(config.parts);
    const partlist = config.partlist ? document.getElementById(config.partlist) : null;
    const defaultClips = config.defaultclips || {};
    if (!container || !model || !parts) {
        return;
    }
    let viewer = null;
    let token = 0;

    const syncHighlights = () => {
        const selected = readParts(parts);
        if (viewer) {
            if (viewer.highlightMany) {
                viewer.highlightMany(selected.map((name) => ({name, color: COLOR_CORRECT})));
            } else if (selected.length) {
                viewer.highlight(selected[0]);
            } else {
                viewer.clear();
            }
        }
        if (partlist) {
            const lower = new Set(selected.map((s) => s.toLowerCase()));
            partlist.querySelectorAll('.qtype-gear-partchip').forEach((btn) => {
                const active = lower.has(btn.dataset.part.toLowerCase());
                btn.classList.toggle('is-selected', active);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        }
    };

    const togglePart = (name) => {
        if (!name) {
            return;
        }
        const lines = readParts(parts);
        const idx = lines.findIndex((line) => line.toLowerCase() === name.toLowerCase());
        if (idx === -1) {
            lines.push(name);
        } else {
            lines.splice(idx, 1);
        }
        parts.value = lines.join('\n');
        syncHighlights();
    };

    const renderPartList = (modelParts) => {
        if (!partlist) {
            return;
        }
        partlist.textContent = '';
        if (!modelParts.length) {
            return;
        }
        if (config.partlistlabel) {
            const heading = document.createElement('div');
            heading.className = 'small text-muted mb-1';
            heading.textContent = config.partlistlabel;
            partlist.appendChild(heading);
        }
        const wrap = document.createElement('div');
        wrap.className = 'd-flex flex-wrap gap-1';
        modelParts.forEach((name) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-outline-secondary qtype-gear-partchip';
            btn.dataset.part = name;
            btn.textContent = name;
            btn.addEventListener('click', () => togglePart(name));
            wrap.appendChild(btn);
        });
        partlist.appendChild(wrap);
        syncHighlights();
    };

    const updateClipList = (clips) => {
        if (!cliplist) {
            return;
        }
        cliplist.textContent = '';
        clips.forEach((name) => {
            const opt = document.createElement('option');
            opt.value = name;
            cliplist.appendChild(opt);
        });
    };

    const syncPickDropdown = () => {
        if (!pick) {
            return;
        }
        const hasOption = Array.from(pick.options).some((opt) => opt.value === model.value && opt.value !== 'custom');
        pick.value = hasOption ? model.value : 'custom';
    };

    const render = async() => {
        const mine = ++token;
        if (viewer) {
            viewer.destroy();
            viewer = null;
        }
        const source = config.uploadedurl && (!model.value.trim() || pick && pick.value === 'custom')
            ? config.uploadedurl
            : model.value;
        const url = resolveSource(source);
        if (!url) {
            updateClipList([]);
            renderPartList([]);
            if (config.error) {
                showStatus(container, config.error);
            }
            return;
        }
        const loadingBox = config.loading ? showStatus(container, config.loading) : null;
        let created = null;
        try {
            created = await mount(container, {
                url,
                clip: clip ? clip.value : '',
                label: config.ariaLabel || '',
                onpick: (name) => {
                    if (!name) {
                        return;
                    }
                    const lines = readParts(parts);
                    if (!lines.some((line) => line.toLowerCase() === name.toLowerCase())) {
                        lines.push(name);
                        parts.value = lines.join('\n');
                    }
                    syncHighlights();
                },
            });
            if (loadingBox) {
                loadingBox.remove();
            }
        } catch (e) {
            if (mine === token) {
                window.console.error('qtype_gear: preview model could not be loaded', e);
                updateClipList([]);
                renderPartList([]);
                if (config.error) {
                    showStatus(container, config.error);
                }
            }
            return;
        }
        if (mine !== token) {
            created.destroy();
            return;
        }
        viewer = created;
        updateClipList(created.clips ? created.clips() : []);
        renderPartList(created.parts ? created.parts() : []);
        syncHighlights();
    };

    if (pick) {
        syncPickDropdown();
        pick.addEventListener('change', () => {
            if (pick.value !== 'custom') {
                model.value = pick.value;
                if (clip && Object.prototype.hasOwnProperty.call(defaultClips, pick.value)) {
                    clip.value = defaultClips[pick.value];
                }
                render();
            }
        });
    }
    model.addEventListener('change', () => {
        syncPickDropdown();
        render();
    });
    if (clip) {
        clip.addEventListener('change', render);
    }
    parts.addEventListener('input', syncHighlights);
    render();
};
