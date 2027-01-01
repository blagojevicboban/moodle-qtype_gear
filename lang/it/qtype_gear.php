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
 * Language strings (it) for qtype_gear.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Suggerimenti Lab Tutor';
$string['aihints_desc'] = 'Consenti agli studenti di chiedere suggerimenti progressivi a Lab Tutor per questa domanda';
$string['aihints_help'] = 'Quando è attivo e il plugin facoltativo Lab Tutor (local_labtutor) è abilitato sul sito, gli studenti possono chiedere suggerimenti progressivi senza vedere la soluzione.';
$string['camera'] = 'Vista camera iniziale';
$string['camera_help'] = 'Posizione e destinazione opzionali della camera (px,py,pz,tx,ty,tz). Ruota l\'anteprima e fai clic su Usa vista attuale.';
$string['chosenpart'] = 'Parte scelta:';
$string['clearselection'] = 'Cancella selezione';
$string['clip'] = 'Clip di animazione';
$string['correctparts'] = 'Risposta corretta: {$a}';
$string['correctparts_label'] = 'Parti corrette';
$string['correctparts_label_help'] = 'Nomi delle parti corrette, uno per riga. Fai clic su una parte nell\'anteprima per aggiungere il suo nome.';
$string['error_camera'] = 'Inserisci sei numeri px,py,pz,tx,ty,tz oppure fai clic su Usa vista attuale.';
$string['error_height'] = 'L\'altezza deve essere compresa tra 200 e 800 pixel.';
$string['error_load'] = 'Impossibile caricare il modello 3D.';
$string['error_model'] = 'Usa library:file.glb dalla libreria o un file .glb o .gltf di questo sito.';
$string['error_noparts'] = 'Inserisci almeno una parte corretta.';
$string['error_targetpoint'] = 'Inserisci un punto 3D valido (x,y,z) o fai clic su un punto nell\'anteprima.';
$string['error_tolerance'] = 'Il raggio di tolleranza deve essere maggiore di zero.';
$string['gearheader'] = 'Modello e parti corrette';
$string['height'] = 'Altezza del visualizzatore (pixel)';
$string['height_help'] = 'Altezza del visualizzatore 3D in pixel (da 200 a 800, predefinito 360).';
$string['hidepartname'] = 'Nascondi il nome della parte durante la risposta';
$string['hidepartname_help'] = 'Se attivo, lo studente vede solo che una parte è selezionata invece del nome interno 3D durante il tentativo.';
$string['legend_rightpart'] = 'Parte corretta';
$string['legend_yourpick'] = 'La tua scelta';
$string['loading'] = 'Caricamento del modello 3D...';
$string['mode_multi'] = 'Seleziona più parti (punteggio parziale)';
$string['mode_point'] = 'Fai clic su un punto 3D (modelli a mesh singola)';
$string['mode_single'] = 'Fai clic su una parte';
$string['model'] = 'Sorgente del modello';
$string['model_custom'] = 'Personalizzato (URL o file glTF caricato)';
$string['model_dc_motor'] = 'Motore a corrente continua';
$string['model_engine_4stroke'] = 'Motore a 4 tempi';
$string['model_help'] = 'library:file.glb per un modello di mod_gear oppure l\'indirizzo di un file .glb o .gltf su questo sito.';
$string['model_human_heart'] = 'Cuore umano';
$string['model_mechanical_gearbox'] = 'Riduttore meccanico';
$string['model_nacl_crystal'] = 'Cristallo di cloruro di sodio';
$string['model_plant_cell'] = 'Cellula vegetale';
$string['model_solar_system'] = 'Sistema solare';
$string['model_water_molecule'] = 'Molecola d\'acqua';
$string['modelfile'] = 'Carica modello 3D (.glb / .gltf)';
$string['modelfile_help'] = 'Opzionale: carica un file .glb o .gltf salvato con la domanda per includerlo nei backup e negli export Moodle XML.';
$string['modelpick'] = 'Modello della libreria';
$string['nopick'] = 'ancora nulla';
$string['partaliases'] = 'Nomi visualizzati delle parti (alias)';
$string['partaliases_help'] = 'Opzionale: associa i nomi interni delle mesh a etichette leggibili, una per riga come Mesh_Name = Nome visualizzato.';
$string['partlist_label'] = 'Parti del modello (clicca per selezionare):';
$string['partselected'] = 'Parte selezionata';
$string['partsselected'] = '{$a} parti selezionate';
$string['pleasepick'] = 'Fai clic su una parte del modello.';
$string['pluginname'] = 'GEAR 3D seleziona una parte';
$string['pluginname_help'] = 'Lo studente risponde cliccando su una parte, più parti o un punto 3D su un modello 3D.';
$string['pluginnameadding'] = 'Aggiunta domanda GEAR 3D';
$string['pluginnameediting'] = 'Modifica domanda GEAR 3D';
$string['pluginnamesummary'] = 'Lo studente risponde cliccando le parti corrette o un punto 3D su un modello GEAR.';
$string['pointselected'] = 'Punto 3D selezionato';
$string['preview'] = 'Anteprima';
$string['preview_help'] = 'Fai clic su una parte (o un punto 3D in modalità punto) nell\'anteprima per compilare la risposta corretta.';
$string['privacy:metadata'] = 'Il tipo di domanda GEAR non memorizza dati personali; i tentativi sono gestiti dal motore delle domande.';
$string['resetcamera'] = 'Ripristina vista';
$string['selectionmode'] = 'Modalità di risposta';
$string['selectionmode_help'] = 'Una parte: qualsiasi parte elencata assegna punteggio pieno. Più parti: tutte devono essere selezionate con credito parziale. Punto 3D: valuta per distanza.';
$string['targetpoint'] = 'Punto 3D bersaglio (x,y,z)';
$string['targetpoint_help'] = 'Fai clic su un punto nell\'anteprima 3D o inserisci x,y,z manualmente.';
$string['tolerance'] = 'Raggio di tolleranza';
$string['tolerance_help'] = 'Distanza 3D massima dal punto bersaglio considerata corretta (predefinito 0.25).';
$string['usecamera'] = 'Usa vista attuale';
$string['viewerlabel'] = 'Modello 3D interattivo';
