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
 * Italian strings for local_toolkit_coursefilters.
 *
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['course_modules_filters:addnewfilter'] = 'Aggiungi nuovo filtro';
$string['course_modules_filters:align'] = 'Allineamento della risorsa';
$string['course_modules_filters:align_center'] = 'Centro';
$string['course_modules_filters:conflict_action'] = 'Azione in caso di conflitto';
$string['course_modules_filters:conflict_overwrite'] = 'Sovrascrivi esistenti';
$string['course_modules_filters:conflict_rename'] = 'Rinomina (mantieni entrambi)';
$string['course_modules_filters:conflict_skip'] = 'Salta esistenti';
$string['course_modules_filters:course_filters'] = 'Gestione filtri del corso';
$string['course_modules_filters:deletecheckbulk'] = 'Sei sicuro di voler eliminare i filtri selezionati?';
$string['course_modules_filters:editfilter'] = 'Modifica filtro';
$string['course_modules_filters:enable_course_filters'] = 'Abilita filtri dei moduli del corso';
$string['course_modules_filters:enable_course_filters_desc'] = 'Consente di analizzare e trasformare aspetti specifici dei moduli nella vista del corso in base a filtri dinamici.';
$string['course_modules_filters:export_all'] = 'Esporta tutto';
$string['course_modules_filters:filter_configuration'] = 'Configurazione del filtro';
$string['course_modules_filters:filter_disabled_warning'] = 'Attenzione: Il motore dei filtri del corso è disabilitato nelle impostazioni generali.';
$string['course_modules_filters:filter_management_desc'] = 'Configura qui i frammenti da sostituire e i parametri che il plugin deve rilevare per trasformarli automaticamente in elementi interattivi.';
$string['course_modules_filters:filter_match_pattern'] = 'Modello di corrispondenza (Regex)';
$string['course_modules_filters:filter_match_pattern_help'] = 'Espressione regolare che attiverà il filtro. Non è necessario aggiungere delimitatori (come / o #). Puoi usare gruppi di cattura classici () o gruppi con nome, ad esempio: ^https:\\/\\/www\\.youtube\\.com\\/watch\\?v=(?P<id_video>[a-zA-Z0-9_-]+)$';
$string['course_modules_filters:filter_match_type'] = 'Tipo di modulo a cui applicare';
$string['course_modules_filters:filter_name'] = 'Nome del filtro';
$string['course_modules_filters:filter_replace_type'] = 'Formato di output';
$string['course_modules_filters:filter_status'] = 'Stato del filtro';
$string['course_modules_filters:filter_template'] = 'Modello di sostituzione';
$string['course_modules_filters:filter_template_help'] = 'Codice HTML risultante. Usa le parentesi graffe o il simbolo del dollaro per iniettare i gruppi di cattura della tua espressione regolare. Puoi usare i numeri per i gruppi normali ({1}, $1) o i nomi per i gruppi con nome ({id_video}, $id_video). Esempio: <iframe src="https://youtube.com/embed/{id_video}"></iframe>';
$string['course_modules_filters:filteradded'] = 'Nuovo filtro aggiunto con successo.';
$string['course_modules_filters:filterdeleted'] = 'Il filtro è stato eliminato con successo.';
$string['course_modules_filters:filtersaved'] = 'Il filtro è stato salvato correttamente.';
$string['course_modules_filters:hide_name'] = 'Nascondi nome del modulo';
$string['course_modules_filters:hide_name_desc'] = 'Nascondi il nome dei moduli interessati dal filtro.';
$string['course_modules_filters:ignore_display'] = 'Ignora le impostazioni di visualizzazione di Moodle (consente l\'interazione con gli elementi incorporati come gli iframe)';
$string['course_modules_filters:import_filters'] = 'Importa filtri';
$string['course_modules_filters:import_success'] = 'Importati con successo {$a->imported} filtro/i, {$a->skipped} ignorato/i.';
$string['course_modules_filters:invalid_yaml_file'] = 'Il file caricato non contiene dati YAML o JSON validi.';
$string['course_modules_filters:invalidregex'] = 'L\'espressione regolare non è valida. Controlla le parentesi e la sintassi Regex.';
$string['course_modules_filters:item_missing_required_fields'] = 'All\'elemento #{$a} mancano campi obbligatori (nome, match_pattern o modello).';
$string['course_modules_filters:match_type_text'] = 'Modulo tipo testo';
$string['course_modules_filters:match_type_url'] = 'Modulo tipo URL';
$string['course_modules_filters:no_file_uploaded'] = 'Nessun file è stato caricato.';
$string['course_modules_filters:nofilters'] = 'Nessun filtro ancora configurato. Clicca su "Aggiungi nuovo filtro" per iniziare.';
$string['course_modules_filters:selected_count'] = '{$a} selezionato/i';
$string['course_modules_filters:target_fields'] = 'Campi di destinazione';
$string['course_modules_filters:target_modules'] = 'Moduli di destinazione';
$string['course_modules_filters:test_desc'] = 'Verifica la tua espressione regolare e il tuo modello prima di salvare.';
$string['course_modules_filters:test_error'] = 'Errore di sintassi nell\'espressione regolare:';
$string['course_modules_filters:test_header'] = 'Tester in tempo reale';
$string['course_modules_filters:test_initial'] = 'Il risultato del modello apparirà qui...';
$string['course_modules_filters:test_input'] = 'Testo / URL di prova';
$string['course_modules_filters:test_nomatch'] = 'Il testo di prova non corrisponde al tuo modello Regex.';
$string['course_modules_filters:test_success'] = 'Corrispondenza riuscita! Risultato HTML:';
$string['course_modules_filters:test_waiting'] = 'In attesa dei dati di prova... Inserisci il modello Regex e un URL/Testo di prova.';
$string['course_modules_filters:test_warn'] = 'Filtro Toolkit: Non sono stati trovati tutti gli elementi del tester.';
$string['course_modules_filters:type_html'] = 'Frammento HTML / Testo';
$string['course_modules_filters:type_iframe_embed'] = 'Iframe incorporato';
$string['course_modules_filters:type_preview'] = 'Anteprima miniatura incorporata';
$string['course_modules_filters:type_replace_name'] = 'Sostituisci il nome';
$string['course_modules_filters:url_options'] = 'Opzioni URL';
$string['course_modules_filters:width'] = 'Larghezza massima';
$string['course_modules_filters:width_help'] = 'Definisce la dimensione orizzontale dell\'elemento. Puoi usare pixel (es. 320px, 600px) o percentuali (es. 100%, 50%). Il valore predefinito è 320px.';
$string['plugindescription'] = 'Consente di analizzare e trasformare aspetti specifici dei moduli nella vista del corso in base a filtri dinamici.';
$string['pluginname'] = 'Filtri dei moduli del corso';
$string['privacy:metadata'] = 'Il plugin Filtri dei moduli del corso non memorizza alcun dato personale.';
