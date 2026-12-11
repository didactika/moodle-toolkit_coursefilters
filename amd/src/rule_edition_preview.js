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
 * Javascript for live preview of regex rules in tool_coursefilters.
 *
 * @module     tool_coursefilters/rule_edition_preview
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';

const HTML_ESCAPE_MAP = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    "'": '&#39;',
    '"': '&quot;',
};

/**
 * Escape HTML special characters in a string.
 *
 * @param {string} str Raw string.
 * @return {string} Escaped string.
 */
const escapeHTML = (str) => String(str).replace(/[&<>'"]/g, (tag) => HTML_ESCAPE_MAP[tag] || tag);

/**
 * Replace indexed and named regex capture groups into the template string.
 *
 * @param {Array} match RegExp match result.
 * @param {string} templateStr Template string.
 * @return {string} Rendered HTML string.
 */
const applyTemplateMatches = (match, templateStr) => {
    let resultHTML = templateStr;

    match.forEach((val, index) => {
        if (index > 0 && val !== undefined) {
            resultHTML = resultHTML.split(`{${index}}`).join(val);
            resultHTML = resultHTML.split(`$${index}`).join(val);
        }
    });

    if (!match.groups) {
        return resultHTML;
    }

    for (const [groupName, groupVal] of Object.entries(match.groups)) {
        if (groupVal !== undefined) {
            resultHTML = resultHTML.split(`{${groupName}}`).join(groupVal);
            resultHTML = resultHTML.split(`$${groupName}`).join(groupVal);
        }
    }

    return resultHTML;
};

/**
 * Initialize event listeners and live preview.
 *
 * @param {Object} strings Pre-resolved localized strings.
 */
export const init = (strings = {}) => {
    $(document).ready(() => {
        const inputPattern = document.querySelector('input[name="match_pattern"]');
        const inputTemplate = document.querySelector('textarea[name="template"], input[name="template"]');
        const inputTest = document.querySelector('input[name="test_input"]');
        const previewBox = document.getElementById('toolkit_live_preview');

        if (!inputPattern || !inputTemplate || !inputTest || !previewBox) {
            return;
        }

        const strWaiting = strings.waiting || '';
        const strSuccess = strings.success || '';
        const strNomatch = strings.nomatch || '';
        const strError = strings.error || '';

        const updatePreview = () => {
            const patternStr = inputPattern.value.trim();
            const templateStr = inputTemplate.value;
            const testStr = inputTest.value.trim();

            if (!patternStr || !testStr) {
                previewBox.innerHTML = `<span style="color: #6c757d;">${escapeHTML(strWaiting)}</span>`;
                return;
            }

            try {
                const jsPattern = patternStr.replace(/\(\?P<([a-zA-Z_][a-zA-Z0-9_]*)>/g, '(?<$1>');
                const regex = new RegExp(jsPattern, 'iu');
                const match = testStr.match(regex);

                if (match) {
                    const resultHTML = applyTemplateMatches(match, templateStr);
                    previewBox.innerHTML = [
                        `<div style="font-size: 0.85em; color: #198754; margin-bottom: 8px; font-weight: bold;">`,
                        `<i class="fa fa-check-circle"></i> ${escapeHTML(strSuccess)}`,
                        `</div>`,
                        `<div style="background: #ffffff; padding: 10px; border: 1px dashed #ced4da;`,
                        `border-radius: 4px; overflow-x: auto;">`,
                        resultHTML,
                        `</div>`,
                        `<div style="margin-top: 10px; font-size: 0.85em; color: #495057;">`,
                        `<strong>Raw HTML:</strong>`,
                        `<pre style="margin: 0; display: inline;">${escapeHTML(resultHTML)}</pre>`,
                        `</div>`,
                    ].join('\n');
                } else {
                    previewBox.innerHTML = [
                        `<span style="color: #dc3545;">`,
                        `<i class="fa fa-times-circle"></i> ${escapeHTML(strNomatch)}`,
                        `</span>`,
                    ].join('');
                }
            } catch (e) {
                previewBox.innerHTML = [
                    `<span style="color: #d63384;">`,
                    `<i class="fa fa-exclamation-triangle"></i> ${escapeHTML(strError)} ${escapeHTML(e.message)}`,
                    `</span>`,
                ].join('');
            }
        };

        inputPattern.addEventListener('input', updatePreview);
        inputTemplate.addEventListener('input', updatePreview);
        inputTest.addEventListener('input', updatePreview);

        const selectReplaceType = document.querySelector('select[name="url_replace_type"]');
        if (selectReplaceType) {
            selectReplaceType.addEventListener('change', updatePreview);
        }

        updatePreview();
    });
};
