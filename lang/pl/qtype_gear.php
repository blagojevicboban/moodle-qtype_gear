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
 * Language strings (pl) for qtype_gear.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Wskazówki Lab Tutor';
$string['aihints_desc'] = 'Pozwól studentom prosić Lab Tutor o stopniowe wskazówki w tym pytaniu';
$string['aihints_help'] = 'Po włączeniu i gdy opcjonalna wtyczka Lab Tutor (local_labtutor) jest aktywna w witrynie, studenci mogą prosić o stopniowe wskazówki bez oglądania rozwiązania.';
$string['camera'] = 'Początkowy widok kamery';
$string['camera_help'] = 'Opcjonalna pozycja i cel kamery (px,py,pz,tx,ty,tz). Obróć podgląd i kliknij Użyj bieżącego widoku.';
$string['chosenpart'] = 'Wybrana część:';
$string['clearselection'] = 'Wyczyść wybór';
$string['clip'] = 'Klip animacji';
$string['correctparts'] = 'Prawidłowa odpowiedź: {$a}';
$string['correctparts_label'] = 'Prawidłowe części';
$string['correctparts_label_help'] = 'Nazwy prawidłowych części, po jednej w wierszu. Kliknij część na podglądzie, aby dodać jej nazwę.';
$string['error_camera'] = 'Wprowadź sześć liczb px,py,pz,tx,ty,tz lub kliknij Użyj bieżącego widoku.';
$string['error_height'] = 'Wysokość musi wynosić od 200 do 800 pikseli.';
$string['error_load'] = 'Nie udało się załadować modelu 3D.';
$string['error_model'] = 'Użyj library:plik.glb z biblioteki lub pliku .glb albo .gltf z tej witryny.';
$string['error_noparts'] = 'Wprowadź co najmniej jedną prawidłową część.';
$string['error_targetpoint'] = 'Wprowadź prawidłowy punkt 3D (x,y,z) lub kliknij punkt na podglądzie.';
$string['error_tolerance'] = 'Promień tolerancji musi być większy od zera.';
$string['gearheader'] = 'Model i prawidłowe części';
$string['height'] = 'Wysokość przeglądarki (piksele)';
$string['height_help'] = 'Wysokość przeglądarki 3D w pikselach (od 200 do 800, domyślnie 360).';
$string['hidepartname'] = 'Ukryj nazwę części podczas odpowiadania';
$string['hidepartname_help'] = 'Po włączeniu uczeń widzi podczas podejścia tylko informację o zaznaczeniu części zamiast wewnętrznej nazwy 3D.';
$string['legend_rightpart'] = 'Prawidłowa część';
$string['legend_yourpick'] = 'Twój wybór';
$string['loading'] = 'Ładowanie modelu 3D...';
$string['mode_multi'] = 'Wybierz wiele części (punkty częściowe)';
$string['mode_point'] = 'Kliknij punkt 3D (dla modeli jednoczęściowych)';
$string['mode_single'] = 'Kliknij jedną część';
$string['model'] = 'Źródło modelu';
$string['model_custom'] = 'Własne (adres URL lub przesłany plik glTF)';
$string['model_dc_motor'] = 'Silnik prądu stałego';
$string['model_engine_4stroke'] = 'Silnik czterosuwowy';
$string['model_help'] = 'library:plik.glb dla modelu z mod_gear lub adres pliku .glb albo .gltf w tej witrynie.';
$string['model_human_heart'] = 'Serce człowieka';
$string['model_mechanical_gearbox'] = 'Przekładnia mechaniczna';
$string['model_nacl_crystal'] = 'Kryształ chlorku sodu';
$string['model_plant_cell'] = 'Komórka roślinna';
$string['model_solar_system'] = 'Układ Słoneczny';
$string['model_water_molecule'] = 'Cząsteczka wody';
$string['modelfile'] = 'Prześlij model 3D (.glb / .gltf)';
$string['modelfile_help'] = 'Opcjonalnie: prześlij plik .glb lub .gltf zapisywany z pytaniem, aby był uwzględniany w kopiach zapasowych i eksporcie Moodle XML.';
$string['modelpick'] = 'Model z biblioteki';
$string['nopick'] = 'jeszcze nic';
$string['partaliases'] = 'Wyświetlane nazwy części (aliasy)';
$string['partaliases_help'] = 'Opcjonalnie: przypisz wewnętrzne nazwy siatek do czytelnych etykiet, po jednej w wierszu jako Mesh_Name = Nazwa.';
$string['partlist_label'] = 'Części modelu (kliknij, aby przełączyć):';
$string['partselected'] = 'Wybrano część';
$string['partsselected'] = 'Wybrano części: {$a}';
$string['pleasepick'] = 'Kliknij część modelu.';
$string['pluginname'] = 'GEAR 3D wybierz część';
$string['pluginname_help'] = 'Uczeń odpowiada, klikając część, wiele części lub punkt 3D na modelu 3D.';
$string['pluginnameadding'] = 'Dodawanie pytania GEAR 3D';
$string['pluginnameediting'] = 'Edycja pytania GEAR 3D';
$string['pluginnamesummary'] = 'Uczeń odpowiada, klikając prawidłowe części lub punkt 3D na modelu GEAR.';
$string['pointselected'] = 'Wybrano punkt 3D';
$string['preview'] = 'Podgląd';
$string['preview_help'] = 'Kliknij część (lub punkt 3D w trybie punktu) na podglądzie, aby uzupełnić prawidłową odpowiedź.';
$string['privacy:metadata'] = 'Typ pytania GEAR nie przechowuje danych osobowych; podejścia zapisuje silnik pytań.';
$string['resetcamera'] = 'Resetuj widok';
$string['selectionmode'] = 'Tryb odpowiedzi';
$string['selectionmode_help'] = 'Jedna część: dowolna z listy daje pełny wynik. Wiele części: trzeba wybrać wszystkie (punkty częściowe). Punkt 3D: ocena według odległości.';
$string['targetpoint'] = 'Docelowy punkt 3D (x,y,z)';
$string['targetpoint_help'] = 'Kliknij punkt na podglądzie 3D lub wpisz współrzędne x,y,z ręcznie.';
$string['tolerance'] = 'Promień tolerancji';
$string['tolerance_help'] = 'Maksymalna odległość 3D od punktu docelowego uznawana za poprawną (domyślnie 0.25).';
$string['usecamera'] = 'Użyj bieżącego widoku';
$string['viewerlabel'] = 'Interaktywny model 3D';
