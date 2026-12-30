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
 * Student side of the GEAR question: show the model and put the clicked part into the response.
 *
 * @module     qtype_gear/pick
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {mount} from 'mod_gear/embed';
import {resolveSource} from 'filter_gear/viewer';

/**
 * Show a status message inside the viewer container.
 *
 * @param {HTMLElement} container
 * @param {string} message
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
 * Initialise one question.
 *
 * @param {Object} config viewer, input, label, clear, source, clip, readonly, selected,
 *   hidepartname, ariaLabel, none, partselected, loading, error
 */
export const init = async(config) => {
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

    const updateSelection = (value, viewer) => {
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
            if (value) {
                viewer.highlight(value);
            } else {
                viewer.clear();
            }
        }
        input.dispatchEvent(new Event('change', {bubbles: true}));
    };

    const loadingBox = config.loading ? showStatus(container, config.loading) : null;
    let viewer = null;
    try {
        viewer = await mount(container, {
            url,
            clip: config.clip,
            label: config.ariaLabel || '',
            onpick: (name) => {
                if (config.readonly) {
                    return;
                }
                updateSelection(name || '', viewer);
            },
        });
        if (loadingBox) {
            loadingBox.remove();
        }
    } catch (e) {
        window.console.error('qtype_gear: model could not be loaded', e);
        if (config.error) {
            showStatus(container, config.error);
        }
        return;
    }
    if (clearButton && !config.readonly) {
        clearButton.addEventListener('click', () => {
            updateSelection('', viewer);
        });
    }
    if (config.selected) {
        viewer.highlight(config.selected);
    }
};
