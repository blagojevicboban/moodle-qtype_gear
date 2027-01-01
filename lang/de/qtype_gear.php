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
 * Language strings (de) for qtype_gear.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Lab-Tutor-Hinweise';
$string['aihints_desc'] = 'Lernenden erlauben, bei dieser Frage schrittweise Hinweise vom Lab Tutor anzufordern';
$string['aihints_help'] = 'Wenn aktiviert und das optionale Plugin Lab Tutor (local_labtutor) auf der Website aktiv ist, können Lernende schrittweise Hinweise anfordern, ohne die Lösung zu sehen.';
$string['camera'] = 'Start-Kameraansicht';
$string['camera_help'] = 'Optionale Kameraposition und Zielpunkt (px,py,pz,tx,ty,tz). Drehen Sie die Vorschau und klicken Sie auf Aktuelle Ansicht verwenden.';
$string['chosenpart'] = 'Gewähltes Teil:';
$string['clearselection'] = 'Auswahl löschen';
$string['clip'] = 'Animationsclip';
$string['correctparts'] = 'Die richtige Antwort: {$a}';
$string['correctparts_label'] = 'Richtige Teile';
$string['correctparts_label_help'] = 'Namen der Teile, die als richtige Antwort gelten, einer pro Zeile. Klicken Sie ein Teil in der Vorschau an, um es hinzuzufügen.';
$string['error_camera'] = 'Geben Sie sechs Zahlen px,py,pz,tx,ty,tz ein oder klicken Sie auf Aktuelle Ansicht verwenden.';
$string['error_height'] = 'Die Höhe muss zwischen 200 und 800 Pixeln liegen.';
$string['error_load'] = 'Das 3D-Modell konnte nicht geladen werden.';
$string['error_model'] = 'Verwenden Sie library:datei.glb aus der Bibliothek oder eine .glb- bzw. .gltf-Datei dieser Website.';
$string['error_noparts'] = 'Geben Sie mindestens ein richtiges Teil an.';
$string['error_targetpoint'] = 'Geben Sie einen gültigen 3D-Punkt (x,y,z) ein oder klicken Sie einen Punkt in der Vorschau an.';
$string['error_tolerance'] = 'Der Toleranzradius muss größer als null sein.';
$string['gearheader'] = 'Modell und richtige Teile';
$string['height'] = 'Viewer-Höhe (Pixel)';
$string['height_help'] = 'Höhe des 3D-Viewers in Pixeln (200 bis 800, Standard 360).';
$string['hidepartname'] = 'Teilnamen während der Beantwortung ausblenden';
$string['hidepartname_help'] = 'Wenn aktiviert, sieht die lernende Person während des Versuchs nur, dass ein Teil ausgewählt ist, nicht den internen 3D-Namen des Teils. Der Name wird in der Überprüfung angezeigt.';
$string['legend_rightpart'] = 'Richtiges Teil';
$string['legend_yourpick'] = 'Ihre Auswahl';
$string['loading'] = '3D-Modell wird geladen...';
$string['mode_multi'] = 'Mehrere Teile auswählen (Teilpunkte)';
$string['mode_point'] = '3D-Punkt anklicken (für Einzel-Mesh-Modelle)';
$string['mode_single'] = 'Ein Teil anklicken';
$string['model'] = 'Modellquelle';
$string['model_custom'] = 'Benutzerdefiniert (URL oder hochgeladene glTF-Datei)';
$string['model_dc_motor'] = 'Gleichstrommotor';
$string['model_engine_4stroke'] = 'Viertaktmotor';
$string['model_help'] = 'library:datei.glb für ein Modell aus mod_gear oder die Adresse einer .glb- bzw. .gltf-Datei auf dieser Website.';
$string['model_human_heart'] = 'Menschliches Herz';
$string['model_mechanical_gearbox'] = 'Mechanisches Getriebe';
$string['model_nacl_crystal'] = 'Natriumchlorid-Kristall';
$string['model_plant_cell'] = 'Pflanzenzelle';
$string['model_solar_system'] = 'Sonnensystem';
$string['model_water_molecule'] = 'Wassermolekül';
$string['modelfile'] = '3D-Modell hochladen (.glb / .gltf)';
$string['modelfile_help'] = 'Optional: Laden Sie eine .glb- oder .gltf-Datei direkt zur Frage hoch, damit sie in Sicherungen und Moodle-XML-Exporten enthalten ist. Eine hochgeladene Datei hat Vorrang vor dem Feld für die Modellquelle.';
$string['modelpick'] = 'Bibliotheksmodell';
$string['nopick'] = 'noch nichts gewählt';
$string['partaliases'] = 'Anzeigenamen der Teile (Aliase)';
$string['partaliases_help'] = 'Optional: Ordnen Sie interne Mesh-Namen lesbaren Bezeichnungen zu, eine pro Zeile als Mesh_Name = Anzeigename.';
$string['partlist_label'] = 'Modellteile (zum Umschalten anklicken):';
$string['partselected'] = 'Teil ausgewählt';
$string['partsselected'] = '{$a} Teile ausgewählt';
$string['pleasepick'] = 'Klicken Sie ein Teil des Modells an.';
$string['pluginname'] = 'GEAR 3D-Teil auswählen';
$string['pluginname_help'] = 'Die Antwort erfolgt durch Anklicken eines Teils, mehrerer Teile oder eines 3D-Punkts am 3D-Modell.';
$string['pluginnameadding'] = 'GEAR-3D-Frage hinzufügen';
$string['pluginnameediting'] = 'GEAR-3D-Frage bearbeiten';
$string['pluginnamesummary'] = 'Lernende antworten durch Anklicken der richtigen Teile oder eines 3D-Punkts an einem GEAR-3D-Modell.';
$string['pointselected'] = '3D-Punkt ausgewählt';
$string['preview'] = 'Vorschau';
$string['preview_help'] = 'Klicken Sie ein Teil (oder einen 3D-Punkt im Punktmodus) in der Vorschau an, um die richtige Antwort einzutragen.';
$string['privacy:metadata'] = 'Der Fragetyp GEAR speichert keine personenbezogenen Daten; Versuche werden von der Frage-Engine gespeichert.';
$string['resetcamera'] = 'Ansicht zurücksetzen';
$string['selectionmode'] = 'Antwortmodus';
$string['selectionmode_help'] = 'Ein Teil: jedes aufgeführte Teil gibt volle Punktzahl. Mehrere Teile: alle müssen gewählt werden (mit Teilpunkten). 3D-Punkt: Bewertung nach Abstand.';
$string['targetpoint'] = 'Ziel-3D-Punkt (x,y,z)';
$string['targetpoint_help'] = 'Klicken Sie einen Punkt in der 3D-Vorschau an oder geben Sie x,y,z manuell ein.';
$string['tolerance'] = 'Toleranzradius';
$string['tolerance_help'] = 'Maximaler 3D-Abstand zum Zielpunkt, der noch als richtig gilt (in Modelleinheiten, Standard 0.25).';
$string['usecamera'] = 'Aktuelle Ansicht verwenden';
$string['viewerlabel'] = 'Interaktives 3D-Modell';
