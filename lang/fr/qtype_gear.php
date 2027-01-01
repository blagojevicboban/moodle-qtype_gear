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
 * Language strings (fr) for qtype_gear.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Indices Lab Tutor';
$string['aihints_desc'] = 'Autoriser les étudiants à demander des indices progressifs à Lab Tutor sur cette question';
$string['aihints_help'] = 'Lorsque cette option est activée et que le plugin facultatif Lab Tutor (local_labtutor) est actif sur le site, les étudiants peuvent demander des indices progressifs sans voir la solution.';
$string['camera'] = 'Vue caméra initiale';
$string['camera_help'] = 'Position et cible optionnelles de la caméra (px,py,pz,tx,ty,tz). Faites pivoter l\'aperçu et cliquez sur Utiliser la vue actuelle.';
$string['chosenpart'] = 'Partie choisie :';
$string['clearselection'] = 'Effacer la sélection';
$string['clip'] = 'Clip d\'animation';
$string['correctparts'] = 'Bonne réponse : {$a}';
$string['correctparts_label'] = 'Parties correctes';
$string['correctparts_label_help'] = 'Les noms des parties attendues, un par ligne. Cliquez sur une partie dans l’aperçu pour ajouter son nom. La casse n’a pas d’importance.';
$string['error_camera'] = 'Saisissez six nombres px,py,pz,tx,ty,tz ou cliquez sur Utiliser la vue actuelle.';
$string['error_height'] = 'La hauteur doit être comprise entre 200 et 800 pixels.';
$string['error_load'] = 'Impossible de charger le modèle 3D.';
$string['error_model'] = 'Utilisez library:fichier.glb de la bibliothèque ou un fichier .glb ou .gltf de ce site.';
$string['error_noparts'] = 'Saisissez au moins une partie correcte.';
$string['error_targetpoint'] = 'Saisissez un point 3D valide (x,y,z) ou cliquez un point sur l\'aperçu.';
$string['error_tolerance'] = 'Le rayon de tolérance doit être supérieur à zéro.';
$string['gearheader'] = 'Modèle et parties correctes';
$string['height'] = 'Hauteur de la visionneuse (pixels)';
$string['height_help'] = 'Hauteur de la visionneuse 3D en pixels (200 à 800, 360 par défaut).';
$string['hidepartname'] = 'Masquer le nom de la partie pendant la tentative';
$string['hidepartname_help'] = 'Si activé, pendant la tentative l’étudiant voit seulement qu’une partie est sélectionnée au lieu de son nom 3D interne. Le nom de la partie est affiché lors de la relecture.';
$string['legend_rightpart'] = 'Partie correcte';
$string['legend_yourpick'] = 'Votre choix';
$string['loading'] = 'Chargement du modèle 3D...';
$string['mode_multi'] = 'Sélectionner plusieurs parties (crédit partiel)';
$string['mode_point'] = 'Cliquer un point 3D (modèles à maillage unique)';
$string['mode_single'] = 'Cliquer une partie';
$string['model'] = 'Source du modèle';
$string['model_custom'] = 'Personnalisé (URL ou fichier glTF déposé)';
$string['model_dc_motor'] = 'Moteur à courant continu';
$string['model_engine_4stroke'] = 'Moteur à 4 temps';
$string['model_help'] = 'library:fichier.glb pour un modèle de mod_gear ou l\'adresse d\'un fichier .glb ou .gltf sur ce site.';
$string['model_human_heart'] = 'Cœur humain';
$string['model_mechanical_gearbox'] = 'Boîte de vitesses mécanique';
$string['model_nacl_crystal'] = 'Cristal de chlorure de sodium';
$string['model_plant_cell'] = 'Cellule végétale';
$string['model_solar_system'] = 'Système solaire';
$string['model_water_molecule'] = 'Molécule d\'eau';
$string['modelfile'] = 'Déposer un modèle 3D (.glb / .gltf)';
$string['modelfile_help'] = 'Facultatif : déposez un fichier .glb ou .gltf stocké directement avec la question, pour qu’il soit inclus dans les sauvegardes et les exportations Moodle XML. Un fichier déposé remplace le champ de source du modèle.';
$string['modelpick'] = 'Modèle de la bibliothèque';
$string['nopick'] = 'aucune sélection';
$string['partaliases'] = 'Noms d\'affichage des parties (alias)';
$string['partaliases_help'] = 'Optionnel : associez les noms internes de maillage à des libellés lisibles, un par ligne sous la forme Mesh_Name = Libellé.';
$string['partlist_label'] = 'Parties du modèle (cliquer pour basculer) :';
$string['partselected'] = 'Partie sélectionnée';
$string['partsselected'] = '{$a} parties sélectionnées';
$string['pleasepick'] = 'Cliquez sur une partie du modèle.';
$string['pluginname'] = 'GEAR 3D sélection de partie';
$string['pluginname_help'] = 'L\'étudiant répond en cliquant sur une partie, plusieurs parties ou un point 3D sur un modèle 3D.';
$string['pluginnameadding'] = 'Ajout d\'une question GEAR 3D';
$string['pluginnameediting'] = 'Modification d\'une question GEAR 3D';
$string['pluginnamesummary'] = 'L\'étudiant répond en cliquant les bonnes parties ou un point 3D sur un modèle GEAR.';
$string['pointselected'] = 'Point 3D sélectionné';
$string['preview'] = 'Aperçu';
$string['preview_help'] = 'Cliquez une partie (ou un point 3D en mode point) dans l\'aperçu pour remplir la bonne réponse.';
$string['privacy:metadata'] = 'Le type de question GEAR ne stocke aucune donnée personnelle ; les tentatives sont gérées par le moteur de questions.';
$string['resetcamera'] = 'Réinitialiser la vue';
$string['selectionmode'] = 'Mode de réponse';
$string['selectionmode_help'] = 'Une partie : toute partie listée donne tous les points. Plusieurs parties : toutes doivent être choisies avec crédit partiel. Point 3D : notation par distance.';
$string['targetpoint'] = 'Point 3D cible (x,y,z)';
$string['targetpoint_help'] = 'Cliquez un point sur l\'aperçu 3D ou saisissez x,y,z manuellement.';
$string['tolerance'] = 'Rayon de tolérance';
$string['tolerance_help'] = 'Distance 3D maximale au point cible comptant comme bonne réponse (0.25 par défaut).';
$string['usecamera'] = 'Utiliser la vue actuelle';
$string['viewerlabel'] = 'Modèle 3D interactif';
