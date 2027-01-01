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
 * Language strings (es) for qtype_gear.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Pistas de Lab Tutor';
$string['aihints_desc'] = 'Permitir que los estudiantes pidan pistas progresivas a Lab Tutor en esta pregunta';
$string['aihints_help'] = 'Cuando está activado y el plugin opcional Lab Tutor (local_labtutor) está activo en el sitio, los estudiantes pueden pedir pistas progresivas sin ver la solución.';
$string['camera'] = 'Vista inicial de cámara';
$string['camera_help'] = 'Posición y objetivo opcionales de la cámara (px,py,pz,tx,ty,tz). Gira la vista previa y haz clic en Usar vista actual.';
$string['chosenpart'] = 'Parte elegida:';
$string['clearselection'] = 'Borrar selección';
$string['clip'] = 'Clip de animación';
$string['correctparts'] = 'Respuesta correcta: {$a}';
$string['correctparts_label'] = 'Partes correctas';
$string['correctparts_label_help'] = 'Nombres de las partes correctas, uno por línea. Haz clic en una parte en la vista previa para añadir su nombre.';
$string['error_camera'] = 'Introduce seis números px,py,pz,tx,ty,tz o haz clic en Usar vista actual.';
$string['error_height'] = 'La altura debe estar entre 200 y 800 píxeles.';
$string['error_load'] = 'No se pudo cargar el modelo 3D.';
$string['error_model'] = 'Usa library:archivo.glb de la biblioteca o un archivo .glb o .gltf de este sitio.';
$string['error_noparts'] = 'Introduce al menos una parte correcta.';
$string['error_targetpoint'] = 'Introduce un punto 3D válido (x,y,z) o haz clic en un punto de la vista previa.';
$string['error_tolerance'] = 'El radio de tolerancia debe ser mayor que cero.';
$string['gearheader'] = 'Modelo y partes correctas';
$string['height'] = 'Altura del visor (píxeles)';
$string['height_help'] = 'Altura del visor 3D en píxeles (200 a 800, predeterminado 360).';
$string['hidepartname'] = 'Ocultar el nombre de la parte al responder';
$string['hidepartname_help'] = 'Si se activa, el estudiante solo ve que hay una parte seleccionada en lugar del nombre interno 3D durante el intento.';
$string['legend_rightpart'] = 'Parte correcta';
$string['legend_yourpick'] = 'Tu elección';
$string['loading'] = 'Cargando el modelo 3D...';
$string['mode_multi'] = 'Seleccionar varias partes (crédito parcial)';
$string['mode_point'] = 'Hacer clic en un punto 3D (modelos de malla única)';
$string['mode_single'] = 'Hacer clic en una parte';
$string['model'] = 'Fuente del modelo';
$string['model_custom'] = 'Personalizado (URL o archivo glTF subido)';
$string['model_dc_motor'] = 'Motor de CC';
$string['model_engine_4stroke'] = 'Motor de 4 tiempos';
$string['model_help'] = 'library:archivo.glb para un modelo de mod_gear o la dirección de un archivo .glb o .gltf en este sitio.';
$string['model_human_heart'] = 'Corazón humano';
$string['model_mechanical_gearbox'] = 'Caja de cambios mecánica';
$string['model_nacl_crystal'] = 'Cristal de cloruro de sodio';
$string['model_plant_cell'] = 'Célula vegetal';
$string['model_solar_system'] = 'Sistema solar';
$string['model_water_molecule'] = 'Molécula de agua';
$string['modelfile'] = 'Subir modelo 3D (.glb / .gltf)';
$string['modelfile_help'] = 'Opcional: sube un archivo .glb o .gltf guardado con esta pregunta para incluirlo en copias de seguridad y Moodle XML.';
$string['modelpick'] = 'Modelo de biblioteca';
$string['nopick'] = 'nada todavía';
$string['partaliases'] = 'Nombres visibles de partes (alias)';
$string['partaliases_help'] = 'Opcional: asigna nombres internos de malla a etiquetas legibles, una por línea como Mesh_Name = Nombre visible.';
$string['partlist_label'] = 'Partes del modelo (clic para alternar):';
$string['partselected'] = 'Parte seleccionada';
$string['partsselected'] = '{$a} partes seleccionadas';
$string['pleasepick'] = 'Haz clic en una parte del modelo.';
$string['pluginname'] = 'GEAR 3D seleccionar parte';
$string['pluginname_help'] = 'El estudiante responde haciendo clic en una parte, varias partes o un punto 3D en un modelo 3D.';
$string['pluginnameadding'] = 'Agregando una pregunta GEAR 3D';
$string['pluginnameediting'] = 'Editando una pregunta GEAR 3D';
$string['pluginnamesummary'] = 'El estudiante responde haciendo clic en las partes correctas o en un punto 3D de un modelo GEAR.';
$string['pointselected'] = 'Punto 3D seleccionado';
$string['preview'] = 'Vista previa';
$string['preview_help'] = 'Haz clic en una parte (o un punto 3D en modo punto) en la vista previa para rellenar la respuesta correcta.';
$string['privacy:metadata'] = 'El tipo de pregunta GEAR no almacena datos personales; los intentos los gestiona el motor de preguntas.';
$string['resetcamera'] = 'Restablecer vista';
$string['selectionmode'] = 'Modo de respuesta';
$string['selectionmode_help'] = 'Una parte: cualquiera de las listadas da nota completa. Varias partes: todas deben seleccionarse con crédito parcial. Punto 3D: califica por distancia.';
$string['targetpoint'] = 'Punto 3D objetivo (x,y,z)';
$string['targetpoint_help'] = 'Haz clic en un punto de la vista previa 3D o introduce x,y,z manualmente.';
$string['tolerance'] = 'Radio de tolerancia';
$string['tolerance_help'] = 'Distancia 3D máxima desde el punto objetivo que cuenta como respuesta correcta (predeterminado 0.25).';
$string['usecamera'] = 'Usar vista actual';
$string['viewerlabel'] = 'Modelo 3D interactivo';
