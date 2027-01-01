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

$string['aihints'] = 'Lab Tutor nagoveštaji';
$string['aihints_desc'] = 'Dozvoli učenicima da traže postepene nagoveštaje od Lab Tutora na ovom pitanju';
$string['aihints_help'] = 'Kada je uključeno i opcioni plugin Lab Tutor (local_labtutor) je aktivan na sajtu, učenici mogu tražiti postepene nagoveštaje bez gotovog rešenja.';
$string['camera'] = 'Početni pogled kamere';
$string['camera_help'] = 'Opciona pozicija i meta kamere (px,py,pz,tx,ty,tz). Okrenite pregled i kliknite Koristi trenutni pogled da popunite automatski.';
$string['chosenpart'] = 'Izabrani deo:';
$string['clearselection'] = 'Poništi izbor';
$string['clip'] = 'Animacioni klip';
$string['correctparts'] = 'Tačan odgovor: {$a}';
$string['correctparts_label'] = 'Tačni delovi';
$string['correctparts_label_help'] = 'Imena delova koji su tačan odgovor, po jedno u redu. Kliknite na deo u pregledu da dodate njegovo ime. Velika i mala slova nisu bitna.';
$string['error_camera'] = 'Unesite šest brojeva px,py,pz,tx,ty,tz ili kliknite na Koristi trenutni pogled.';
$string['error_height'] = 'Visina mora biti između 200 i 800 piksela.';
$string['error_load'] = '3D model nije mogao da se učita.';
$string['error_model'] = 'Koristite library:datoteka.glb iz biblioteke ili .glb odnosno .gltf datoteku ovog sajta.';
$string['error_noparts'] = 'Unesite bar jedan tačan deo.';
$string['error_targetpoint'] = 'Unesite ispravnu 3D tačku (x,y,z) ili kliknite na tačku u pregledu.';
$string['error_tolerance'] = 'Poluprečnik tolerancije mora biti veći od nule.';
$string['gearheader'] = 'Model i tačni delovi';
$string['height'] = 'Visina prikaza (pikseli)';
$string['height_help'] = 'Visina 3D prikaza u pikselima (od 200 do 800, podrazumevano 360).';
$string['hidepartname'] = 'Sakrij naziv dela tokom rešavanja';
$string['hidepartname_help'] = 'Kada je uključeno, učenik tokom pokušaja vidi samo da je deo izabran umesto internog naziva dela 3D modela. Naziv dela prikazuje se u pregledu.';
$string['legend_rightpart'] = 'Tačan deo';
$string['legend_yourpick'] = 'Vaš izbor';
$string['loading'] = 'Učitavanje 3D modela...';
$string['mode_multi'] = 'Izbor više delova (delimični bodovi)';
$string['mode_point'] = 'Klik na 3D tačku (za modele iz jednog dela)';
$string['mode_single'] = 'Klik na jedan deo';
$string['model'] = 'Izvor modela';
$string['model_custom'] = 'Drugo (URL ili otpremljena glTF datoteka)';
$string['model_dc_motor'] = 'Motor jednosmerne struje';
$string['model_engine_4stroke'] = 'Četvorotaktni motor';
$string['model_help'] = 'library:datoteka.glb za model iz mod_gear, ili adresa .glb ili .gltf datoteke na ovom sajtu.';
$string['model_human_heart'] = 'Ljudsko srce';
$string['model_mechanical_gearbox'] = 'Mehanički menjač';
$string['model_nacl_crystal'] = 'Kristal natrijum-hlorida';
$string['model_plant_cell'] = 'Biljna ćelija';
$string['model_solar_system'] = 'Sunčev sistem';
$string['model_water_molecule'] = 'Molekul vode';
$string['modelfile'] = 'Otpremi 3D model (.glb / .gltf)';
$string['modelfile_help'] = 'Opciono: otpremite .glb ili .gltf datoteku direktno uz ovo pitanje kako bi se prenosila u rezervnoj kopiji i Moodle XML izvozu. Kada je datoteka otpremljena, ima prednost nad poljem Izvor modela.';
$string['modelpick'] = 'Model iz biblioteke';
$string['nopick'] = 'još ništa';
$string['partaliases'] = 'Čitljivi nazivi delova (aliasi)';
$string['partaliases_help'] = 'Opciono: mapirajte interna imena delova u čitljive nazive, po jedan u redu u obliku Ime_Dela = Čitljiv naziv.';
$string['partlist_label'] = 'Delovi modela (kliknite da dodate ili uklonite):';
$string['partselected'] = 'Deo je izabran';
$string['partsselected'] = 'Izabrano delova: {$a}';
$string['pleasepick'] = 'Kliknite na deo modela.';
$string['pluginname'] = 'GEAR 3D pogodi deo';
$string['pluginname_help'] = 'Učenik odgovara klikom na deo, više delova ili 3D tačku na 3D modelu.';
$string['pluginnameadding'] = 'Dodavanje GEAR 3D pitanja pogodi deo';
$string['pluginnameediting'] = 'Uređivanje GEAR 3D pitanja pogodi deo';
$string['pluginnamesummary'] = 'Učenik odgovara klikom na tačan deo, više delova ili 3D tačku GEAR 3D modela.';
$string['pointselected'] = '3D tačka je izabrana';
$string['preview'] = 'Pregled';
$string['preview_help'] = 'Kliknite na deo (ili 3D tačku u režimu tačke) u pregledu da popunite tačan odgovor.';
$string['privacy:metadata'] = 'GEAR tip pitanja ne čuva nikakve lične podatke; pokušaje čuva mehanizam pitanja.';
$string['resetcamera'] = 'Vrati početni pogled';
$string['selectionmode'] = 'Režim odgovora';
$string['selectionmode_help'] = 'Klik na jedan deo: bilo koji navedeni deo donosi pune bodove. Izbor više delova: potrebno je izabrati sve navedene delove, uz delimične bodove. Klik na 3D tačku: ocenjuje po 3D rastojanju od zadate tačke.';
$string['targetpoint'] = 'Ciljna 3D tačka (x,y,z)';
$string['targetpoint_help'] = 'Kliknite na tačku u 3D pregledu da postavite koordinate ili ih unesite ručno u obliku x,y,z.';
$string['tolerance'] = 'Poluprečnik tolerancije';
$string['tolerance_help'] = 'Najveće 3D rastojanje od ciljne tačke koje se priznaje kao tačan odgovor (u jedinicama modela, podrazumevano 0.25).';
$string['usecamera'] = 'Koristi trenutni pogled';
$string['viewerlabel'] = 'Interaktivni 3D model';
