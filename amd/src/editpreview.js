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
 * 3D target point picker, saved camera view buttons and auto-detected animation clips.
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
 * Parse a "x,y,z" point string into [x, y, z] or null.
 *
 * @param {string} value
 * @returns {number[]|null}
 */
const parsePoint = (value) => {
    const coords = (value || '').split(',').map((s) => Number(s.trim()));
    if (coords.length !== 3 || coords.some((n) => !Number.isFinite(n))) {
        return null;
    }
    return coords;
};

/**
 * Address of the model file in the draft area of the file manager, or an empty string.
 *
 * @param {string} draftid
 * @returns {Promise<string>}
 */
const uploadedUrl = async(draftid) => {
    const body = new URLSearchParams({action: 'list', itemid: draftid, filepath: '/', sesskey: M.cfg.sesskey});
    const response = await fetch(M.cfg.wwwroot + '/repository/draftfiles_ajax.php', {method: 'POST', body});
    const data = await response.json();
    const file = (data.list || []).find((item) => /\.(glb|gltf)$/i.test(item.filename || ''));
    return file ? file.url : '';
};

/**
 * Initialise the preview. The settings are in the data-config attribute of the preview element: pick, model, clip,
 * cliplist, parts, partlist, mode, targetpoint, camera, usecamera, resetcamera, defaultclips, modelfile, ariaLabel,
 * loading, error, partlistlabel.
 *
 * @param {string} viewerid Id of the preview element
 */
export const init = (viewerid) => {
    const container = document.getElementById(viewerid);
    if (!container) {
        return;
    }
    const config = JSON.parse(container.dataset.config);
    const pick = document.getElementById(config.pick);
    const model = document.getElementById(config.model);
    const clip = document.getElementById(config.clip);
    const cliplist = config.cliplist ? document.getElementById(config.cliplist) : null;
    const parts = document.getElementById(config.parts);
    const partlist = config.partlist ? document.getElementById(config.partlist) : null;
    const modeSelect = config.mode ? document.getElementById(config.mode) : null;
    const targetInput = config.targetpoint ? document.getElementById(config.targetpoint) : null;
    const cameraInput = config.camera ? document.getElementById(config.camera) : null;
    const useCameraBtn = config.usecamera ? document.getElementById(config.usecamera) : null;
    const resetCameraBtn = config.resetcamera ? document.getElementById(config.resetcamera) : null;
    const defaultClips = config.defaultclips || {};
    if (!model || !parts) {
        return;
    }
    let viewer = null;
    let token = 0;
    // An uploaded file wins over the model field, as in the question itself.
    let uploaded = '';
    const modelfile = document.querySelector('input[name="' + config.modelfile + '"]');

    const currentMode = () => (modeSelect ? modeSelect.value : 'single');

    const syncVisuals = () => {
        if (currentMode() === 'point') {
            if (partlist) {
                partlist.hidden = true;
            }
            if (viewer && viewer.clear) {
                viewer.clear();
            }
            const pt = targetInput ? parsePoint(targetInput.value) : null;
            if (viewer && viewer.setMarkers) {
                viewer.setMarkers(pt ? [{position: pt, color: COLOR_CORRECT}] : [], -1);
            }
            return;
        }
        if (partlist) {
            partlist.hidden = false;
        }
        if (viewer && viewer.setMarkers) {
            viewer.setMarkers([], -1);
        }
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
        syncVisuals();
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
        syncVisuals();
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
        const url = resolveSource(uploaded || model.value);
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
                camera: cameraInput ? cameraInput.value.trim() : '',
                label: config.ariaLabel || '',
                onpick: (name, mesh, hit) => {
                    if (currentMode() === 'point') {
                        if (hit && hit.point && targetInput) {
                            const r = (n) => Math.round(n * 1000) / 1000;
                            targetInput.value = [r(hit.point.x), r(hit.point.y), r(hit.point.z)].join(',');
                            syncVisuals();
                        }
                        return;
                    }
                    if (!name) {
                        return;
                    }
                    const lines = readParts(parts);
                    if (!lines.some((line) => line.toLowerCase() === name.toLowerCase())) {
                        lines.push(name);
                        parts.value = lines.join('\n');
                    }
                    syncVisuals();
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
        syncVisuals();
    };

    // The saved view belongs to the previous model.
    const clearCamera = () => {
        if (cameraInput) {
            cameraInput.value = '';
        }
    };

    const refreshUploaded = async() => {
        if (!modelfile || !modelfile.value) {
            return false;
        }
        let url = '';
        try {
            url = await uploadedUrl(modelfile.value);
        } catch (e) {
            window.console.error('qtype_gear: the uploaded model could not be read', e);
        }
        const changed = url !== uploaded;
        uploaded = url;
        return changed;
    };

    if (pick) {
        syncPickDropdown();
        pick.addEventListener('change', () => {
            if (pick.value !== 'custom') {
                model.value = pick.value;
                if (clip && Object.prototype.hasOwnProperty.call(defaultClips, pick.value)) {
                    clip.value = defaultClips[pick.value];
                }
                clearCamera();
                render();
            }
        });
    }
    model.addEventListener('change', () => {
        syncPickDropdown();
        clearCamera();
        render();
    });
    // The file manager reports the end of an upload, a deletion or a rename.
    document.addEventListener('core_form/uploadChanged', async() => {
        if (await refreshUploaded()) {
            clearCamera();
            render();
        }
    });
    if (clip) {
        clip.addEventListener('change', render);
    }
    if (modeSelect) {
        modeSelect.addEventListener('change', syncVisuals);
    }
    if (targetInput) {
        targetInput.addEventListener('input', syncVisuals);
    }
    if (useCameraBtn && cameraInput) {
        useCameraBtn.addEventListener('click', () => {
            if (viewer && viewer.getCamera) {
                cameraInput.value = viewer.getCamera().join(',');
            }
        });
    }
    if (resetCameraBtn && cameraInput) {
        resetCameraBtn.addEventListener('click', () => {
            cameraInput.value = '';
            render();
        });
    }
    parts.addEventListener('input', syncVisuals);
    refreshUploaded().then(render).catch(window.console.error);
};
