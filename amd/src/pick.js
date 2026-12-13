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
 * Initialise one question.
 *
 * @param {Object} config viewer, input, label, source, clip, readonly, selected, none
 */
export const init = async(config) => {
    const container = document.getElementById(config.viewer);
    const input = document.querySelector('input[name="' + config.input + '"]');
    const label = document.getElementById(config.label);
    const url = resolveSource(config.source);
    if (!container || !input || !url) {
        return;
    }
    let viewer = null;
    viewer = await mount(container, {
        url,
        clip: config.clip,
        label: config.label,
        onpick: (name) => {
            if (config.readonly) {
                return;
            }
            const value = name || '';
            input.value = value;
            label.textContent = value || config.none;
            viewer.highlight(value);
            input.dispatchEvent(new Event('change', {bubbles: true}));
        },
    });
    if (config.selected) {
        viewer.highlight(config.selected);
    }
};
