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
 * Teacher side: preview of the model in the editing form; a click on a part adds its name to the list of right parts.
 *
 * @module     qtype_gear/editpreview
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {mount} from 'mod_gear/embed';
import {resolveSource} from 'filter_gear/viewer';

/**
 * Initialise the preview.
 *
 * @param {Object} config viewer, pick, model, clip, parts (element ids)
 */
export const init = (config) => {
    const container = document.getElementById(config.viewer);
    const pick = document.getElementById(config.pick);
    const model = document.getElementById(config.model);
    const clip = document.getElementById(config.clip);
    const parts = document.getElementById(config.parts);
    if (!container || !model || !parts) {
        return;
    }
    let viewer = null;
    let token = 0;

    const render = async() => {
        const mine = ++token;
        if (viewer) {
            viewer.destroy();
            viewer = null;
        }
        const url = resolveSource(model.value);
        if (!url) {
            return;
        }
        let created = null;
        created = await mount(container, {
            url,
            clip: clip ? clip.value : '',
            label: 'preview',
            onpick: (name) => {
                if (!name) {
                    return;
                }
                const lines = parts.value.split(/\r?\n/).map((line) => line.trim()).filter((line) => line !== '');
                if (!lines.some((line) => line.toLowerCase() === name.toLowerCase())) {
                    lines.push(name);
                }
                parts.value = lines.join('\n');
                created.highlight(name);
            },
        });
        if (mine !== token) {
            created.destroy();
            return;
        }
        viewer = created;
    };

    if (pick) {
        if (Array.from(pick.options).some((option) => option.value === model.value)) {
            pick.value = model.value;
        }
        pick.addEventListener('change', () => {
            model.value = pick.value;
            render();
        });
    }
    model.addEventListener('change', render);
    if (clip) {
        clip.addEventListener('change', render);
    }
    render();
};
