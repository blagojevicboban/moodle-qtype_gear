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
 * Student side of the GEAR question: lazy-mount the 3D model with a WebGL pool, put the clicked part into the response,
 * and show colour-coded highlights during review.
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
 * Apply the appropriate highlight(s) for attempt or review mode.
 *
 * @param {Object} viewer Handle from mod_gear/embed
 * @param {Object} config Question config
 * @param {string} currentValue Currently selected part name
 */
const applyHighlights = (viewer, config, currentValue) => {
    if (config.readonly && (config.correctness || (config.rightparts && config.rightparts.length))) {
        const items = [];
        if (Array.isArray(config.rightparts)) {
            config.rightparts.forEach((name) => {
                items.push({name, color: COLOR_CORRECT});
            });
        }
        if (currentValue) {
            let color = COLOR_CORRECT;
            if (config.correctness && !config.iscorrect) {
                color = COLOR_WRONG;
            }
            items.push({name: currentValue, color});
        }
        if (viewer.highlightMany) {
            viewer.highlightMany(items);
        } else if (currentValue) {
            viewer.highlight(currentValue);
        }
        return;
    }
    if (currentValue) {
        viewer.highlight(currentValue, COLOR_CORRECT);
    } else {
        viewer.clear();
    }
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
 * @param {Object} config viewer, input, label, clear, source, clip, readonly, selected,
 *   correctness, iscorrect, rightparts, hidepartname, ariaLabel, none, partselected, loading, error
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

    let viewer = null;
    const setViewer = (v) => {
        viewer = v;
    };

    const updateSelection = (value) => {
        input.value = value;
        if (label) {
            if (!value) {
                label.textContent = config.none;
            } else {
                label.textContent = config.hidepartname ? (config.partselected || value) : value;
            }
        }
        if (clearButton) {
            clearButton.hidden = !value;
        }
        if (viewer) {
            applyHighlights(viewer, config, value);
        }
        input.dispatchEvent(new Event('change', {bubbles: true}));
    };

    if (clearButton && !config.readonly) {
        clearButton.addEventListener('click', () => {
            updateSelection('');
        });
    }

    const start = async() => {
        evictIfNeeded();
        const loadingBox = config.loading ? showStatus(container, config.loading) : null;
        try {
            const created = await mount(container, {
                url,
                clip: config.clip,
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
                onpick: (name) => {
                    if (config.readonly) {
                        return;
                    }
                    updateSelection(name || '');
                },
            });
            if (loadingBox) {
                loadingBox.remove();
            }
            viewer = created;
            pool.push({container, viewer: created, setViewer, startFn: start});
            applyHighlights(created, config, input.value || config.selected || '');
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
