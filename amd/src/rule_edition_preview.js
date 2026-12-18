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
 * @module     local_toolkit_coursefilters/rule_edition_preview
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
 * Render a Didactika rich alert block.
 *
 * @param {string} variant Bootstrap/Didactika alert variant (light, success, warning, danger).
 * @param {string} iconClass FontAwesome icon class (e.g. 'fa-check-circle').
 * @param {string} bodyHtml Inner HTML for `.ftk-alert-body`.
 * @param {string} role ARIA role ('status' or 'alert').
 * @return {string} Alert markup.
 */
const renderAlert = (variant, iconClass, bodyHtml, role = 'status') => [
    `<div class="alert alert-${variant} ftk-alert-rich mb-0" role="${role}">`,
    `<span class="icon-box" aria-hidden="true"><i class="icon fa ${iconClass} fa-fw" aria-hidden="true"></i></span>`,
    `<div class="ftk-alert-body">${bodyHtml}</div>`,
    `</div>`,
].join('');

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
                previewBox.innerHTML = renderAlert('light', 'fa-info-circle', escapeHTML(strWaiting));
                return;
            }

            try {
                const jsPattern = patternStr.replace(/\(\?P<([a-zA-Z_][a-zA-Z0-9_]*)>/g, '(?<$1>');
                const regex = new RegExp(jsPattern, 'iu');
                const match = testStr.match(regex);

                if (match) {
                    const resultHTML = applyTemplateMatches(match, templateStr);
                    const successBody = [
                        `<div class="alert-heading">${escapeHTML(strSuccess)}</div>`,
                        `<div class="card card-body mt-2 mb-2 p-2 overflow-auto">${resultHTML}</div>`,
                        `<div class="small"><strong>Raw HTML:</strong> ` +
                            `<code class="ftk-code">${escapeHTML(resultHTML)}</code></div>`,
                    ].join('');
                    previewBox.innerHTML = renderAlert('success', 'fa-check-circle', successBody);
                } else {
                    previewBox.innerHTML = renderAlert('warning', 'fa-exclamation-circle', escapeHTML(strNomatch));
                }
            } catch (e) {
                const errorBody = [
                    `<div class="alert-heading mb-0">${escapeHTML(strError)}</div>`,
                    `<div>${escapeHTML(e.message)}</div>`,
                ].join('');
                previewBox.innerHTML = renderAlert('danger', 'fa-exclamation-triangle', errorBody, 'alert');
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
