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
 * Language strings (pt) for qtype_gear.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Dicas do Lab Tutor';
$string['aihints_desc'] = 'Permitir que os estudantes peçam dicas progressivas ao Lab Tutor nesta questão';
$string['aihints_help'] = 'Quando ativado e o plugin opcional Lab Tutor (local_labtutor) estiver ativo no site, os estudantes podem pedir dicas progressivas sem ver a solução.';
$string['camera'] = 'Vista inicial da câmara';
$string['camera_help'] = 'Posição e alvo opcionais da câmara (px,py,pz,tx,ty,tz). Rode a pré-visualização e clique em Usar vista atual.';
$string['chosenpart'] = 'Parte escolhida:';
$string['clearselection'] = 'Limpar seleção';
$string['clip'] = 'Clipe de animação';
$string['correctparts'] = 'Resposta correta: {$a}';
$string['correctparts_label'] = 'Partes corretas';
$string['correctparts_label_help'] = 'Nomes das partes corretas, um por linha. Clique numa parte na pré-visualização para adicionar o seu nome.';
$string['error_camera'] = 'Introduza seis números px,py,pz,tx,ty,tz ou clique em Usar vista atual.';
$string['error_height'] = 'A altura deve situar-se entre 200 e 800 píxeis.';
$string['error_load'] = 'Não foi possível carregar o modelo 3D.';
$string['error_model'] = 'Use library:ficheiro.glb da biblioteca ou um ficheiro .glb ou .gltf deste site.';
$string['error_noparts'] = 'Introduza pelo menos uma parte correta.';
$string['error_targetpoint'] = 'Introduza um ponto 3D válido (x,y,z) ou clique num ponto na pré-visualização.';
$string['error_tolerance'] = 'O raio de tolerância deve ser superior a zero.';
$string['gearheader'] = 'Modelo e partes corretas';
$string['height'] = 'Altura do visualizador (píxeis)';
$string['height_help'] = 'Altura do visualizador 3D em píxeis (200 a 800, predefinição 360).';
$string['hidepartname'] = 'Ocultar o nome da parte durante a resposta';
$string['hidepartname_help'] = 'Quando ativo, o estudante vê apenas que uma parte foi selecionada em vez do nome interno 3D durante a tentativa.';
$string['legend_rightpart'] = 'Parte correta';
$string['legend_yourpick'] = 'A sua escolha';
$string['loading'] = 'A carregar o modelo 3D...';
$string['mode_multi'] = 'Selecionar várias partes (crédito parcial)';
$string['mode_point'] = 'Clicar num ponto 3D (modelos de malha única)';
$string['mode_single'] = 'Clicar numa parte';
$string['model'] = 'Fonte do modelo';
$string['model_custom'] = 'Personalizado (URL ou ficheiro glTF carregado)';
$string['model_dc_motor'] = 'Motor de corrente contínua';
$string['model_engine_4stroke'] = 'Motor a 4 tempos';
$string['model_help'] = 'library:ficheiro.glb para um modelo do mod_gear ou o endereço de um ficheiro .glb ou .gltf neste site.';
$string['model_human_heart'] = 'Coração humano';
$string['model_mechanical_gearbox'] = 'Caixa de velocidades mecânica';
$string['model_nacl_crystal'] = 'Cristal de cloreto de sódio';
$string['model_plant_cell'] = 'Célula vegetal';
$string['model_solar_system'] = 'Sistema solar';
$string['model_water_molecule'] = 'Molécula de água';
$string['modelfile'] = 'Carregar modelo 3D (.glb / .gltf)';
$string['modelfile_help'] = 'Opcional: carregue um ficheiro .glb ou .gltf guardado com esta pergunta para o incluir em cópias de segurança e Moodle XML.';
$string['modelpick'] = 'Modelo da biblioteca';
$string['nopick'] = 'nada ainda';
$string['partaliases'] = 'Nomes de exibição das partes (aliases)';
$string['partaliases_help'] = 'Opcional: associe nomes internos de malha a etiquetas legíveis, um por linha como Mesh_Name = Nome visível.';
$string['partlist_label'] = 'Partes do modelo (clique para alternar):';
$string['partselected'] = 'Parte selecionada';
$string['partsselected'] = '{$a} partes selecionadas';
$string['pleasepick'] = 'Clique numa parte do modelo.';
$string['pluginname'] = 'GEAR 3D escolher parte';
$string['pluginname_help'] = 'O estudante responde clicando numa parte, em várias partes ou num ponto 3D num modelo 3D.';
$string['pluginnameadding'] = 'A adicionar pergunta GEAR 3D';
$string['pluginnameediting'] = 'A editar pergunta GEAR 3D';
$string['pluginnamesummary'] = 'O estudante responde clicando nas partes corretas ou num ponto 3D de um modelo GEAR.';
$string['pointselected'] = 'Ponto 3D selecionado';
$string['preview'] = 'Pré-visualização';
$string['preview_help'] = 'Clique numa parte (ou num ponto 3D no modo ponto) na pré-visualização para preencher a resposta correta.';
$string['privacy:metadata'] = 'O tipo de pergunta GEAR não armazena dados pessoais; as tentativas são guardadas pelo motor de perguntas.';
$string['resetcamera'] = 'Repor vista';
$string['selectionmode'] = 'Modo de resposta';
$string['selectionmode_help'] = 'Uma parte: qualquer parte listada dá nota total. Várias partes: todas devem ser selecionadas com crédito parcial. Ponto 3D: avalia pela distância.';
$string['targetpoint'] = 'Ponto 3D alvo (x,y,z)';
$string['targetpoint_help'] = 'Clique num ponto na pré-visualização 3D ou introduza x,y,z manualmente.';
$string['tolerance'] = 'Raio de tolerância';
$string['tolerance_help'] = 'Distância 3D máxima ao ponto alvo considerada correta (predefinição 0.25).';
$string['usecamera'] = 'Usar vista atual';
$string['viewerlabel'] = 'Modelo 3D interativo';
