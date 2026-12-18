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
 * Spanish strings for local_toolkit_coursefilters.
 *
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['course_modules_filters:addnewfilter'] = 'Añadir nuevo filtro';
$string['course_modules_filters:align'] = 'Alineación del recurso';
$string['course_modules_filters:align_center'] = 'Centro';
$string['course_modules_filters:conflict_action'] = 'Acción en caso de conflicto';
$string['course_modules_filters:conflict_overwrite'] = 'Sobrescribir existentes';
$string['course_modules_filters:conflict_rename'] = 'Renombrar (mantener ambos)';
$string['course_modules_filters:conflict_skip'] = 'Omitir existentes';
$string['course_modules_filters:course_filters'] = 'Gestión de filtros del curso';
$string['course_modules_filters:deletecheckbulk'] = '¿Está seguro de que desea eliminar los filtros seleccionados?';
$string['course_modules_filters:editfilter'] = 'Editar filtro';
$string['course_modules_filters:enable_course_filters'] = 'Habilitar filtros de módulos del curso';
$string['course_modules_filters:enable_course_filters_desc'] = 'Permite escanear y transformar aspectos específicos de módulos en la vista de cursos basados en filtros dinámicos.';
$string['course_modules_filters:export_all'] = 'Exportar todos';
$string['course_modules_filters:filter_configuration'] = 'Configuración del filtro';
$string['course_modules_filters:filter_disabled_warning'] = 'Atención: El motor de filtros del curso está deshabilitado en la configuración general.';
$string['course_modules_filters:filter_management_desc'] = 'Configure aquí los fragmentos a reemplazar y los parámetros que el plugin deberá detectar para transformarlos automáticamente en elementos interactivos.';
$string['course_modules_filters:filter_match_pattern'] = 'Patrón de coincidencia (Regex)';
$string['course_modules_filters:filter_match_pattern_help'] = 'Expresión regular que disparará el filtro. No necesitas añadir delimitadores (como / o #). Puedes usar grupos de captura clásicos () o nombrados, por ejemplo: ^https:\\/\\/www\\.youtube\\.com\\/watch\\?v=(?P<id_video>[a-zA-Z0-9_-]+)$';
$string['course_modules_filters:filter_match_type'] = 'Tipo de módulo a aplicar';
$string['course_modules_filters:filter_name'] = 'Nombre del filtro';
$string['course_modules_filters:filter_replace_type'] = 'Formato de Salida';
$string['course_modules_filters:filter_status'] = 'Estado del filtro';
$string['course_modules_filters:filter_template'] = 'Plantilla de Reemplazo';
$string['course_modules_filters:filter_template_help'] = 'Código HTML resultante. Usa llaves o el símbolo de dólar para inyectar los grupos de captura de tu Expresión Regular. Puedes usar números para grupos normales ({1}, $1) o nombres para grupos nombrados ({id_video}, $id_video). Ejemplo: <iframe src="https://youtube.com/embed/{id_video}"></iframe>';
$string['course_modules_filters:filteradded'] = 'Nuevo filtro añadido con éxito.';
$string['course_modules_filters:filterdeleted'] = 'El filtro se ha eliminado con éxito.';
$string['course_modules_filters:filtersaved'] = 'El filtro se ha guardado correctamente.';
$string['course_modules_filters:hide_name'] = 'Ocultar nombre del módulo';
$string['course_modules_filters:hide_name_desc'] = 'Ocultar nombre de los módulos que se verán afectados por el filtro.';
$string['course_modules_filters:ignore_display'] = 'Ignorar ajuste de visualización de Moodle (permite interactuar con incrustados como iframes)';
$string['course_modules_filters:import_filters'] = 'Importar filtros';
$string['course_modules_filters:import_success'] = 'Se importaron correctamente {$a->imported} filtro(s), {$a->skipped} omitido(s).';
$string['course_modules_filters:invalid_yaml_file'] = 'El archivo subido no contiene datos válidos en formato YAML o JSON.';
$string['course_modules_filters:invalidregex'] = 'La expresión regular no es válida. Por favor, revisa los paréntesis y la sintaxis Regex.';
$string['course_modules_filters:item_missing_required_fields'] = 'Al elemento #{$a} le faltan campos obligatorios (nombre, match_pattern o plantilla).';
$string['course_modules_filters:match_type_text'] = 'Módulo tipo texto';
$string['course_modules_filters:match_type_url'] = 'Módulo tipo URL';
$string['course_modules_filters:no_file_uploaded'] = 'No se ha subido ningún archivo.';
$string['course_modules_filters:nofilters'] = 'Todavía no hay ningún filtro configurado. Pulsa en "Añadir nuevo filtro" para empezar.';
$string['course_modules_filters:selected_count'] = '{$a} seleccionado(s)';
$string['course_modules_filters:target_fields'] = 'Campos objetivo';
$string['course_modules_filters:target_modules'] = 'Módulos objetivo';
$string['course_modules_filters:test_desc'] = 'Prueba tu Expresión Regular y tu Plantilla antes de guardar.';
$string['course_modules_filters:test_error'] = 'Error de sintaxis en la Expresión Regular:';
$string['course_modules_filters:test_header'] = 'Probador en Tiempo Real';
$string['course_modules_filters:test_initial'] = 'El resultado de la plantilla aparecerá aquí...';
$string['course_modules_filters:test_input'] = 'Texto / URL de prueba';
$string['course_modules_filters:test_nomatch'] = 'El texto de prueba no coincide con tu Patrón Regex.';
$string['course_modules_filters:test_success'] = '¡Coincidencia exitosa! Resultado HTML:';
$string['course_modules_filters:test_waiting'] = 'Esperando datos de prueba... Escribe el Patrón Regex y una URL/Texto de prueba.';
$string['course_modules_filters:test_warn'] = 'Filtro Toolkit: No se encontraron todos los elementos del probador.';
$string['course_modules_filters:type_html'] = 'Fragmento HTML / Texto';
$string['course_modules_filters:type_iframe_embed'] = 'Iframe embebido';
$string['course_modules_filters:type_preview'] = 'Preview de miniatura embebida';
$string['course_modules_filters:type_replace_name'] = 'Reemplazar nombre';
$string['course_modules_filters:url_options'] = 'Opciones de URL';
$string['course_modules_filters:width'] = 'Ancho máximo';
$string['course_modules_filters:width_help'] = 'Define el tamaño horizontal del elemento. Puedes usar píxeles (ej. 320px, 600px) o porcentajes (ej. 100%, 50%). Por defecto es 320px.';
$string['plugindescription'] = 'Permite escanear y transformar aspectos específicos de módulos en la vista de cursos basados en filtros dinámicos.';
$string['pluginname'] = 'Filtros de módulos del curso';
$string['privacy:metadata'] = 'El plugin Filtros de módulos del curso no almacena ningún dato personal.';
