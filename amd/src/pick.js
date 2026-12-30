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
 * Student side of the GEAR question: lazy-mount the 3D model with a WebGL pool, support single-part,
 * multi-part and 3D-point modes, human-readable part aliases, saved camera views and colour-coded review.
 *
 * @module     qtype_gear/pick
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {mount} from 'mod_gear/embed';
import {resolveSource} from 'filter_gear/viewer';

const COLOR_CORRECT = 0x22c55e;
const COLOR_WRONG = 0xef4444;
const MAX_ACTIVE_VIEWERS = 6;

const pool = [];
let sharedObserver = null;
const pendingByContainer = new WeakMap();

/**
 * Show a status message inside the viewer container.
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
 * Split newline-separated part names into a deduplicated list.
 *
 * @param {string} value
 * @returns {string[]}
 */
const splitParts = (value) => {
    const seen = new Set();
    const out = [];
    (value || '').split(/\r?\n/).forEach((line) => {
        const trimmed = line.trim();
        if (trimmed && !seen.has(trimmed.toLowerCase())) {
            seen.add(trimmed.toLowerCase());
            out.push(trimmed);
        }
    });
    return out;
};

/**
 * Parse a "x,y,z" point string into [x, y, z] or null.
 *
 * @param {string} value
 * @returns {number[]|null}
 */
const parsePoint = (value) => {
    const parts = (value || '').split(',').map((s) => Number(s.trim()));
    if (parts.length !== 3 || parts.some((n) => !Number.isFinite(n))) {
        return null;
    }
    return parts;
};

/**
 * Look up a human-readable alias for a mesh part name.
 *
 * @param {string} name
 * @param {Object} aliases
 * @returns {string}
 */
const displayName = (name, aliases) => {
    const key = (name || '').trim().toLowerCase();
    return (aliases && aliases[key]) ? aliases[key] : name;
};

/**
 * Render 3D markers for point selection mode.
 *
 * @param {Object} viewer Handle from mod_gear/embed
 * @param {Object} config Question config
 * @param {string} currentValue Current input value
 */
const applyPointVisuals = (viewer, config, currentValue) => {
    const markers = [];
    const picked = parsePoint(currentValue);
    const target = parsePoint(config.targetpoint);
    if (config.readonly && target) {
        markers.push({position: target, color: COLOR_CORRECT});
    }
    if (picked) {
        let color = COLOR_CORRECT;
        if (config.readonly && config.correctness && !config.iscorrect) {
            color = COLOR_WRONG;
        }
        markers.push({position: picked, color});
    }
    if (viewer.setMarkers) {
        viewer.setMarkers(markers, -1);
    }
};

/**
 * Apply highlights or 3D markers for attempt or review mode.
 *
 * @param {Object} viewer Handle from mod_gear/embed
 * @param {Object} config Question config
 * @param {string} currentValue Current input value
 */
const applyVisuals = (viewer, config, currentValue) => {
    const mode = config.mode || 'single';
    if (mode === 'point') {
        applyPointVisuals(viewer, config, currentValue);
        return;
    }

    let pickedList = [];
    if (mode === 'multi') {
        pickedList = splitParts(currentValue);
    } else if (currentValue) {
        pickedList = [currentValue];
    }
    const rightSet = new Set((config.rightparts || []).map((p) => p.toLowerCase()));
    if (config.readonly && (config.correctness || rightSet.size > 0)) {
        const items = [];
        (config.rightparts || []).forEach((name) => {
            items.push({name, color: COLOR_CORRECT});
        });
        pickedList.forEach((name) => {
            let color = COLOR_CORRECT;
            if (config.correctness && !config.iscorrect) {
                color = rightSet.has(name.toLowerCase()) ? COLOR_CORRECT : COLOR_WRONG;
            }
            items.push({name, color});
        });
        if (viewer.highlightMany) {
            viewer.highlightMany(items);
        }
        return;
    }
    if (pickedList.length && viewer.highlightMany) {
        viewer.highlightMany(pickedList.map((name) => ({name, color: COLOR_CORRECT})));
    } else if (pickedList.length) {
        viewer.highlight(pickedList[0], COLOR_CORRECT);
    } else {
        viewer.clear();
    }
};

/**
 * Format the text label shown beneath the 3D viewer.
 *
 * @param {string} value
 * @param {Object} config
 * @returns {string}
 */
const formatLabel = (value, config) => {
    if (!value) {
        return config.none;
    }
    const mode = config.mode || 'single';
    if (mode === 'point') {
        return config.pointselected || value;
    }
    if (mode === 'multi') {
        const list = splitParts(value);
        if (!list.length) {
            return config.none;
        }
        if (config.hidepartname) {
            return (config.partsselected || '{a}').replace('{a}', String(list.length));
        }
        return list.map((n) => displayName(n, config.aliases)).join(', ');
    }
    if (config.hidepartname) {
        return config.partselected || value;
    }
    return displayName(value, config.aliases);
};

/**
 * Evict the oldest off-screen (or oldest) viewer when the WebGL pool reaches MAX_ACTIVE_VIEWERS.
 */
const evictIfNeeded = () => {
    while (pool.length >= MAX_ACTIVE_VIEWERS) {
        let index = pool.findIndex((entry) => {
            const rect = entry.container.getBoundingClientRect();
            return rect.bottom < -200 || rect.top > window.innerHeight + 200;
        });
        if (index === -1) {
            index = 0;
        }
        const [removed] = pool.splice(index, 1);
        if (removed.viewer) {
            removed.viewer.destroy();
        }
        removed.setViewer(null);
        removed.container.textContent = '';
        if (sharedObserver) {
            pendingByContainer.set(removed.container, removed.startFn);
            sharedObserver.observe(removed.container);
        }
    }
};

/**
 * Get or create the shared IntersectionObserver for lazy-mounting questions.
 *
 * @returns {IntersectionObserver|null}
 */
const getObserver = () => {
    if (sharedObserver || !window.IntersectionObserver) {
        return sharedObserver;
    }
    sharedObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }
            const startFn = pendingByContainer.get(entry.target);
            if (!startFn) {
                return;
            }
            pendingByContainer.delete(entry.target);
            sharedObserver.unobserve(entry.target);
            startFn();
        });
    }, {rootMargin: '200px'});
    return sharedObserver;
};

/**
 * Initialise one question.
 *
 * @param {Object} config viewer, input, label, clear, source, clip, camera, mode, readonly, selected,
 *   correctness, iscorrect, rightparts, targetpoint, aliases, hidepartname, ariaLabel,
 *   none, partselected, partsselected, pointselected, loading, error
 */
export const init = (config) => {
    const container = document.getElementById(config.viewer);
    const input = document.querySelector('input[name="' + config.input + '"]');
    const label = document.getElementById(config.label);
    const clearButton = config.clear ? document.getElementById(config.clear) : null;
    const url = resolveSource(config.source);
    if (!container || !input) {
        return;
    }
    if (!url) {
        if (config.error) {
            showStatus(container, config.error);
        }
        return;
    }

    const mode = config.mode || 'single';
    let viewer = null;
    const setViewer = (v) => {
        viewer = v;
    };

    const updateSelection = (value) => {
        input.value = value;
        if (label) {
            label.textContent = formatLabel(value, config);
        }
        if (clearButton) {
            clearButton.hidden = !value;
        }
        if (viewer) {
            applyVisuals(viewer, config, value);
        }
        input.dispatchEvent(new Event('change', {bubbles: true}));
    };

    if (clearButton && !config.readonly) {
        clearButton.addEventListener('click', () => {
            updateSelection('');
        });
    }

    const handlePick = (name, hit) => {
        if (config.readonly) {
            return;
        }
        if (mode === 'point') {
            if (!hit || !hit.point) {
                return;
            }
            const r = (n) => Math.round(n * 1000) / 1000;
            updateSelection([r(hit.point.x), r(hit.point.y), r(hit.point.z)].join(','));
            return;
        }
        if (mode === 'multi') {
            if (!name) {
                return;
            }
            const list = splitParts(input.value);
            const idx = list.findIndex((p) => p.toLowerCase() === name.toLowerCase());
            if (idx === -1) {
                list.push(name);
            } else {
                list.splice(idx, 1);
            }
            updateSelection(list.join('\n'));
            return;
        }
        updateSelection(name || '');
    };

    const start = async() => {
        evictIfNeeded();
        const loadingBox = config.loading ? showStatus(container, config.loading) : null;
        try {
            const created = await mount(container, {
                url,
                clip: config.clip,
                camera: config.camera || '',
                label: config.ariaLabel || '',
                oncontextlost: () => {
                    const idx = pool.findIndex((item) => item.container === container);
                    if (idx !== -1) {
                        pool.splice(idx, 1);
                    }
                    viewer = null;
                    if (config.error) {
                        showStatus(container, config.error);
                    }
                },
                onpick: (name, mesh, hit) => handlePick(name, hit),
            });
            if (loadingBox) {
                loadingBox.remove();
            }
            viewer = created;
            pool.push({container, viewer: created, setViewer, startFn: start});
            applyVisuals(created, config, input.value || config.selected || '');
        } catch (e) {
            window.console.error('qtype_gear: model could not be loaded', e);
            if (config.error) {
                showStatus(container, config.error);
            }
        }
    };

    const observer = getObserver();
    if (observer) {
        pendingByContainer.set(container, start);
        observer.observe(container);
    } else {
        start();
    }
};
