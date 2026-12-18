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
 * French strings for local_toolkit_coursefilters.
 *
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['course_modules_filters:addnewfilter'] = 'Ajouter un nouveau filtre';
$string['course_modules_filters:align'] = 'Alignement de la ressource';
$string['course_modules_filters:align_center'] = 'Centre';
$string['course_modules_filters:conflict_action'] = 'Action en cas de conflit';
$string['course_modules_filters:conflict_overwrite'] = 'Écraser l\'existant';
$string['course_modules_filters:conflict_rename'] = 'Renommer (garder les deux)';
$string['course_modules_filters:conflict_skip'] = 'Ignorer l\'existant';
$string['course_modules_filters:course_filters'] = 'Gestion des filtres de cours';
$string['course_modules_filters:deletecheckbulk'] = 'Voulez-vous vraiment supprimer les filtres sélectionnés ?';
$string['course_modules_filters:editfilter'] = 'Modifier le filtre';
$string['course_modules_filters:enable_course_filters'] = 'Activer les filtres des modules de cours';
$string['course_modules_filters:enable_course_filters_desc'] = 'Permet d\'analyser et de transformer des aspects spécifiques des modules dans la vue du cours en fonction de filtres dynamiques.';
$string['course_modules_filters:export_all'] = 'Tout exporter';
$string['course_modules_filters:filter_configuration'] = 'Configuration du filtre';
$string['course_modules_filters:filter_disabled_warning'] = 'Attention : Le moteur de filtres de cours est désactivé dans la configuration générale.';
$string['course_modules_filters:filter_management_desc'] = 'Configurez ici les fragments à remplacer et les paramètres que le plugin doit détecter pour les transformer automatiquement en éléments interactifs.';
$string['course_modules_filters:filter_match_pattern'] = 'Modèle de correspondance (Regex)';
$string['course_modules_filters:filter_match_pattern_help'] = 'Expression régulière qui déclenchera le filtre. Vous n\'avez pas besoin d\'ajouter de délimiteurs (comme / ou #). Vous pouvez utiliser des groupes de capture classiques () ou des groupes nommés, par exemple : ^https:\\/\\/www\\.youtube\\.com\\/watch\\?v=(?P<id_video>[a-zA-Z0-9_-]+)$';
$string['course_modules_filters:filter_match_type'] = 'Type de module à appliquer';
$string['course_modules_filters:filter_name'] = 'Nom du filtre';
$string['course_modules_filters:filter_replace_type'] = 'Format de sortie';
$string['course_modules_filters:filter_status'] = 'Statut du filtre';
$string['course_modules_filters:filter_template'] = 'Modèle de remplacement';
$string['course_modules_filters:filter_template_help'] = 'Code HTML résultant. Utilisez des accolades ou le signe dollar pour injecter les groupes de capture de votre expression régulière. Vous pouvez utiliser des chiffres pour les groupes normaux ({1}, $1) ou des noms pour les groupes nommés ({id_video}, $id_video). Exemple : <iframe src="https://youtube.com/embed/{id_video}"></iframe>';
$string['course_modules_filters:filteradded'] = 'Nouveau filtre ajouté avec succès.';
$string['course_modules_filters:filterdeleted'] = 'Le filtre a été supprimé avec succès.';
$string['course_modules_filters:filtersaved'] = 'Le filtre a été enregistré avec succès.';
$string['course_modules_filters:hide_name'] = 'Masquer le nom du module';
$string['course_modules_filters:hide_name_desc'] = 'Masquer le nom des modules affectés par le filtre.';
$string['course_modules_filters:ignore_display'] = 'Ignorer le paramètre d\'affichage de Moodle (autorise l\'interaction avec les éléments intégrés comme les iframes)';
$string['course_modules_filters:import_filters'] = 'Importer des filtres';
$string['course_modules_filters:import_success'] = '{$a->imported} filtre(s) importé(s) avec succès, {$a->skipped} ignoré(s).';
$string['course_modules_filters:invalid_yaml_file'] = 'Le fichier téléversé ne contient pas de données YAML ou JSON valides.';
$string['course_modules_filters:invalidregex'] = 'L\'expression régulière n\'est pas valide. Veuillez vérifier les parenthèses et la syntaxe Regex.';
$string['course_modules_filters:item_missing_required_fields'] = 'L\'élément #{$a} manque de champs obligatoires (nom, match_pattern ou modèle).';
$string['course_modules_filters:match_type_text'] = 'Module de type texte';
$string['course_modules_filters:match_type_url'] = 'Module de type URL';
$string['course_modules_filters:no_file_uploaded'] = 'Aucun fichier n\'a été téléversé.';
$string['course_modules_filters:nofilters'] = 'Aucun filtre n\'a encore été configuré. Cliquez sur "Ajouter un nouveau filtre" pour commencer.';
$string['course_modules_filters:selected_count'] = '{$a} sélectionné(s)';
$string['course_modules_filters:target_fields'] = 'Champs cibles';
$string['course_modules_filters:target_modules'] = 'Modules cibles';
$string['course_modules_filters:test_desc'] = 'Testez votre expression régulière et votre modèle avant d\'enregistrer.';
$string['course_modules_filters:test_error'] = 'Erreur de syntaxe dans l\'expression régulière :';
$string['course_modules_filters:test_header'] = 'Testeur en temps réel';
$string['course_modules_filters:test_initial'] = 'Le résultat du modèle apparaîtra ici...';
$string['course_modules_filters:test_input'] = 'Texte / URL de test';
$string['course_modules_filters:test_nomatch'] = 'Le texte de test ne correspond pas à votre modèle Regex.';
$string['course_modules_filters:test_success'] = 'Correspondance réussie ! Résultat HTML :';
$string['course_modules_filters:test_waiting'] = 'En attente des données de test... Saisissez le modèle Regex et une URL ou un texte de test.';
$string['course_modules_filters:test_warn'] = 'Filtre Toolkit : Tous les éléments du testeur n\'ont pas été trouvés.';
$string['course_modules_filters:type_html'] = 'Fragment HTML / Texte';
$string['course_modules_filters:type_iframe_embed'] = 'Iframe intégré';
$string['course_modules_filters:type_preview'] = 'Aperçu de la vignette intégrée';
$string['course_modules_filters:type_replace_name'] = 'Remplacer le nom';
$string['course_modules_filters:url_options'] = 'Options d\'URL';
$string['course_modules_filters:width'] = 'Largeur maximale';
$string['course_modules_filters:width_help'] = 'Définit la taille horizontale de l\'élément. Vous pouvez utiliser des pixels (ex. 320px, 600px) ou des pourcentages (ex. 100%, 50%). Par défaut, 320px.';
$string['plugindescription'] = 'Permet d\'analyser et de transformer des aspects spécifiques des modules dans la vue du cours en fonction de filtres dynamiques.';
$string['pluginname'] = 'Filtres des modules de cours';
$string['privacy:metadata'] = 'Le plugin Filtres de modules de cours ne stocke aucune donnée personnelle.';
