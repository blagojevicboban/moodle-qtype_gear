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

$string['aihints'] = 'Lab Tutor наговештаји';
$string['aihints_desc'] = 'Дозволи ученицима да траже постепене наговештаје од Lab Tutor-а на овом питању';
$string['aihints_help'] = 'Када је укључено и опциони додатак Lab Tutor (local_labtutor) је активан на сајту, ученици могу тражити постепене наговештаје без готовог решења.';
$string['camera'] = 'Почетни поглед камере';
$string['camera_help'] = 'Опциона позиција и мета камере (px,py,pz,tx,ty,tz). Окрените преглед и кликните Користи тренутни поглед да попуните аутоматски.';
$string['chosenpart'] = 'Изабрани део:';
$string['clearselection'] = 'Поништи избор';
$string['clip'] = 'Анимациони клип';
$string['correctparts'] = 'Тачан одговор: {$a}';
$string['correctparts_label'] = 'Тачни делови';
$string['correctparts_label_help'] = 'Имена делова који су тачан одговор, по једно у реду. Кликните на део у прегледу да додате његово име. Велика и мала слова нису битна.';
$string['error_camera'] = 'Унесите шест бројева px,py,pz,tx,ty,tz или кликните на Користи тренутни поглед.';
$string['error_height'] = 'Висина мора бити између 200 и 800 пиксела.';
$string['error_load'] = '3Д модел није могао да се учита.';
$string['error_model'] = 'Користите library:datoteka.glb из библиотеке или .glb односно .gltf датотеку овог сајта.';
$string['error_noparts'] = 'Унесите бар један тачан део.';
$string['error_targetpoint'] = 'Унесите исправну 3Д тачку (x,y,z) или кликните на тачку у прегледу.';
$string['error_tolerance'] = 'Полупречник толеранције мора бити већи од нуле.';
$string['gearheader'] = 'Модел и тачни делови';
$string['height'] = 'Висина приказа (пиксели)';
$string['height_help'] = 'Висина 3Д приказа у пикселима (од 200 до 800, подразумевано 360).';
$string['hidepartname'] = 'Сакриј назив дела током решавања';
$string['hidepartname_help'] = 'Када је укључено, ученик током покушаја види само да је део изабран уместо интерног назива дела 3Д модела. Назив дела приказује се у прегледу.';
$string['legend_rightpart'] = 'Тачан део';
$string['legend_yourpick'] = 'Ваш избор';
$string['loading'] = 'Учитавање 3Д модела...';
$string['mode_multi'] = 'Избор више делова (делимични бодови)';
$string['mode_point'] = 'Клик на 3Д тачку (за моделе из једног дела)';
$string['mode_single'] = 'Клик на један део';
$string['model'] = 'Извор модела';
$string['model_custom'] = 'Друго (УРЛ или отпремљена глТФ датотека)';
$string['model_dc_motor'] = 'Мотор једносмерне струје';
$string['model_engine_4stroke'] = 'Четворотактни мотор';
$string['model_help'] = 'library:datoteka.glb за модел из мод_геар, или адреса .glb или .gltf датотеке на овом сајту.';
$string['model_human_heart'] = 'Људско срце';
$string['model_mechanical_gearbox'] = 'Механички мењач';
$string['model_nacl_crystal'] = 'Кристал натријум-хлорида';
$string['model_plant_cell'] = 'Биљна ћелија';
$string['model_solar_system'] = 'Сунчев систем';
$string['model_water_molecule'] = 'Молекул воде';
$string['modelfile'] = 'Отпреми 3Д модел (.glb / .gltf)';
$string['modelfile_help'] = 'Опционо: отпремите .glb или .gltf датотеку директно уз ово питање како би се преносила у резервној копији и Moodle XML извозу. Када је датотека отпремљена, има предност над пољем Извор модела.';
$string['modelpick'] = 'Модел из библиотеке';
$string['nopick'] = 'још ништа';
$string['partaliases'] = 'Читљиви називи делова (алиаси)';
$string['partaliases_help'] = 'Опционо: мапирајте интерна имена делова у читљиве називе, по један у реду у облику Ime_Dela = Читљив назив.';
$string['partlist_label'] = 'Делови модела (кликните да додате или уклоните):';
$string['partselected'] = 'Део је изабран';
$string['partsselected'] = 'Изабрано делова: {$a}';
$string['pleasepick'] = 'Кликните на део модела.';
$string['pluginname'] = 'GEAR 3Д погоди део';
$string['pluginname_help'] = 'Ученик одговара кликом на део, више делова или 3Д тачку на 3Д моделу.';
$string['pluginnameadding'] = 'Додавање GEAR 3Д питања погоди део';
$string['pluginnameediting'] = 'Уређивање GEAR 3Д питања погоди део';
$string['pluginnamesummary'] = 'Ученик одговара кликом на тачан део, више делова или 3Д тачку GEAR 3Д модела.';
$string['pointselected'] = '3Д тачка је изабрана';
$string['preview'] = 'Преглед';
$string['preview_help'] = 'Кликните на део (или 3Д тачку у режиму тачке) у прегледу да попуните тачан одговор.';
$string['privacy:metadata'] = 'GEAR тип питања не чува никакве личне податке; покушаје чува механизам питања.';
$string['resetcamera'] = 'Врати почетни поглед';
$string['selectionmode'] = 'Режим одговора';
$string['selectionmode_help'] = 'Клик на један део: било који наведени део доноси пуне бодове. Избор више делова: потребно је изабрати све наведене делове, уз делимичне бодове. Клик на 3Д тачку: оцењује по 3Д растојању од задате тачке.';
$string['targetpoint'] = 'Циљна 3Д тачка (x,y,z)';
$string['targetpoint_help'] = 'Кликните на тачку у 3Д прегледу да поставите координате или их унесите ручно у облику x,y,z.';
$string['tolerance'] = 'Полупречник толеранције';
$string['tolerance_help'] = 'Највеће 3Д растојање од циљне тачке које се признаје као тачан одговор (у јединицама модела, подразумевано 0.25).';
$string['usecamera'] = 'Користи тренутни поглед';
$string['viewerlabel'] = 'Интерактивни 3Д модел';
