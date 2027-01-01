<?php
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
 * Language strings for qtype_gear.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['aihints'] = 'Lab Tutor hints';
$string['aihints_desc'] = 'Allow students to ask Lab Tutor for progressive hints on this question';
$string['aihints_help'] = 'When enabled and the optional Lab Tutor plugin (local_labtutor) is active on the site, students may ask for progressive hints without seeing the solution.';
$string['camera'] = 'Starting camera view';
$string['camera_help'] = 'Optional camera position and target (px,py,pz,tx,ty,tz). Rotate the preview and click Use current view to fill this automatically.';
$string['chosenpart'] = 'Chosen part:';
$string['clearselection'] = 'Clear selection';
$string['clip'] = 'Animation clip';
$string['correctparts'] = 'The right answer: {$a}';
$string['correctparts_label'] = 'Right parts';
$string['correctparts_label_help'] = 'The names of the parts that are the right answer, one per line. Click a part in the preview to add its name. Case does not matter.';
$string['error_camera'] = 'Enter six numbers px,py,pz,tx,ty,tz, or click Use current view.';
$string['error_height'] = 'Height must be between 200 and 800 pixels.';
$string['error_load'] = 'The 3D model could not be loaded.';
$string['error_model'] = 'Use library:file.glb of the library, or a .glb or .gltf file of this site.';
$string['error_noparts'] = 'Enter at least one right part.';
$string['error_targetpoint'] = 'Enter a valid 3D point (x,y,z) or click a point on the preview.';
$string['error_tolerance'] = 'Tolerance radius must be greater than zero.';
$string['gearheader'] = 'Model and right parts';
$string['height'] = 'Viewer height (pixels)';
$string['height_help'] = 'Height of the 3D viewer in pixels (200 to 800, default 360).';
$string['hidepartname'] = 'Hide part name while answering';
$string['hidepartname_help'] = 'When enabled, the student sees only that a part is selected instead of the internal 3D part name during the attempt. The part name is shown during review.';
$string['legend_rightpart'] = 'Right part';
$string['legend_yourpick'] = 'Your pick';
$string['loading'] = 'Loading the 3D model...';
$string['mode_multi'] = 'Select multiple parts (partial credit)';
$string['mode_point'] = 'Click a 3D point (for single-mesh models)';
$string['mode_single'] = 'Click one part';
$string['model'] = 'Model source';
$string['model_custom'] = 'Custom (URL or uploaded glTF file)';
$string['model_dc_motor'] = 'DC motor';
$string['model_engine_4stroke'] = '4-stroke engine';
$string['model_help'] = 'library:file.glb for a model of mod_gear, or the address of a .glb or .gltf file on this site.';
$string['model_human_heart'] = 'Human heart';
$string['model_mechanical_gearbox'] = 'Mechanical gearbox';
$string['model_nacl_crystal'] = 'Sodium chloride crystal';
$string['model_plant_cell'] = 'Plant cell';
$string['model_solar_system'] = 'Solar system';
$string['model_water_molecule'] = 'Water molecule';
$string['modelfile'] = 'Upload 3D model (.glb / .gltf)';
$string['modelfile_help'] = 'Optional: upload a .glb or .gltf file stored directly with this question so it is included in backups and Moodle XML exports. When a file is uploaded, it overrides the model source field.';
$string['modelpick'] = 'Library model';
$string['nopick'] = 'nothing yet';
$string['partaliases'] = 'Part display names (aliases)';
$string['partaliases_help'] = 'Optional: map internal 3D mesh names to readable labels, one per line as Mesh_Name = Display Name.';
$string['partlist_label'] = 'Model parts (click to toggle):';
$string['partselected'] = 'Part selected';
$string['partsselected'] = '{$a} parts selected';
$string['pleasepick'] = 'Click a part of the model.';
$string['pluginname'] = 'GEAR 3D pick a part';
$string['pluginname_help'] = 'The student answers by clicking a part, multiple parts or a 3D point on a 3D model.';
$string['pluginnameadding'] = 'Adding a GEAR 3D pick-a-part question';
$string['pluginnameediting'] = 'Editing a GEAR 3D pick-a-part question';
$string['pluginnamesummary'] = 'The student answers by clicking the right part(s) or 3D point on a GEAR 3D model.';
$string['pointselected'] = '3D point selected';
$string['preview'] = 'Preview';
$string['preview_help'] = 'Click a part (or a 3D point in point mode) on the preview to fill the right answer.';
$string['privacy:metadata'] = 'The GEAR question type does not store any personal data; attempts are stored by the question engine.';
$string['resetcamera'] = 'Reset view';
$string['selectionmode'] = 'Answer mode';
$string['selectionmode_help'] = 'Click one part: any listed part gives full credit. Select multiple parts: all listed parts must be selected, with partial credit. Click a 3D point: grades by 3D distance to a target point.';
$string['targetpoint'] = 'Target 3D point (x,y,z)';
$string['targetpoint_help'] = 'Click a point on the 3D preview to set the target coordinates, or enter x,y,z manually.';
$string['tolerance'] = 'Tolerance radius';
$string['tolerance_help'] = 'Maximum 3D distance from the target point that counts as a right answer (in model units, default 0.25).';
$string['usecamera'] = 'Use current view';
$string['viewerlabel'] = 'Interactive 3D model';
