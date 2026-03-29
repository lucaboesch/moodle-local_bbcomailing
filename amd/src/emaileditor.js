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
 * Restrict TinyMCE editor to email-safe HTML tags and toolbar.
 *
 * @module      local_bbcomailing/emaileditor
 * @copyright   2026 David Herney @ BambuCo
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const EMAIL_VALID_ELEMENTS = '' +
    'p[style|class|align],br,div[style|class|align],' +
    'h1[style|class|align],h2[style|class|align],h3[style|class|align],' +
    'h4[style|class|align],h5[style|class|align],h6[style|class|align],' +
    'blockquote[style|class],pre[style|class],hr[style],' +
    'table[style|class|width|cellpadding|cellspacing|border|align|bgcolor|role],' +
    'thead,tbody,tfoot,' +
    'tr[style|class|bgcolor|align|valign],' +
    'td[style|class|width|height|colspan|rowspan|align|valign|bgcolor],' +
    'th[style|class|width|height|colspan|rowspan|align|valign|bgcolor],' +
    'span[style|class],a[href|style|class|title|target],' +
    'strong,b,em,i,u,s,strike,sub,sup,small,big,' +
    'img[src|alt|width|height|style|class|border],' +
    'ul[style|class],ol[style|class|type|start],li[style|class],' +
    'center';

/**
 * Initialise the email editor restrictions.
 *
 * Waits for TinyMCE to fully initialise, then replaces it with an
 * email-restricted version keeping the same textarea target.
 *
 * @param {string} elementId The ID of the textarea element used by the editor.
 */
export const init = (elementId) => {
    const maxAttempts = 50;
    let attempts = 0;

    const tryRestrict = () => {
        attempts++;

        if (typeof window.tinymce === 'undefined') {
            if (attempts < maxAttempts) {
                setTimeout(tryRestrict, 300);
            }
            return;
        }

        // Find the editor instance.
        let editor = window.tinymce.get(elementId);

        if (!editor) {
            if (attempts < maxAttempts) {
                setTimeout(tryRestrict, 300);
            }
            return;
        }

        // Wait until the editor body is fully available.
        if (!editor.getBody()) {
            if (attempts < maxAttempts) {
                setTimeout(tryRestrict, 300);
            }
            return;
        }

        replaceEditor(editor);
    };

    /**
     * Replace the existing TinyMCE editor with an email-restricted version.
     *
     * @param {Object} editor The TinyMCE editor instance.
     */
    const replaceEditor = (editor) => {
        const targetElement = editor.getElement();

        // Capture settings from the original editor before removing it.
        const contentCss = editor.options.get('content_css') || [];
        const skin = editor.options.get('skin') || 'oxide';

        // Save content to the textarea before removing the editor.
        try {
            editor.save();
        } catch (e) {
            // Ignore save errors; the textarea may already have content.
        }

        // Remove the Moodle-configured editor.
        editor.remove();

        // Re-initialise with email-restricted configuration.
        const lang = document.querySelector('html').lang;
        window.tinymce.init({
            target: targetElement,
            language: lang,
            // eslint-disable-next-line camelcase
            content_css: contentCss,
            skin: skin,
            // eslint-disable-next-line camelcase
            valid_elements: EMAIL_VALID_ELEMENTS,
            toolbar: 'undo redo | blocks | bold italic underline strikethrough | ' +
                     'alignleft aligncenter alignright | bullist numlist | ' +
                     'link image table | outdent indent | removeformat code fullscreen',
            menu: {
                edit: {title: 'Edit', items: 'undo redo | selectall'},
                insert: {title: 'Insert', items: 'link image hr | charmap'},
                format: {title: 'Format', items: 'bold italic underline strikethrough | blocks | removeformat'},
                table: {title: 'Table', items: 'inserttable | cell row column | tableprops deletetable'},
            },
            menubar: 'edit insert format table',
            // eslint-disable-next-line camelcase
            block_formats: 'Paragraph=p;Heading 3=h3;Heading 4=h4;Heading 5=h5;Heading 6=h6;Preformatted=pre',
            plugins: 'link image table code lists fullscreen tiny_html/plugin',
            branding: false,
            promotion: false,
            // eslint-disable-next-line camelcase
            min_height: 400,
            // eslint-disable-next-line camelcase
            convert_urls: false,
            // eslint-disable-next-line camelcase
            entity_encoding: 'raw',
            // eslint-disable-next-line camelcase
            browser_spellcheck: true,
            // eslint-disable-next-line camelcase
            license_key: 'gpl',
            // eslint-disable-next-line camelcase
            xss_sanitization: false,
            setup: (newEditor) => {
                // Sync content back to textarea for Moodle form submission.
                newEditor.on('change', () => {
                    newEditor.save();
                });
                newEditor.on('blur', () => {
                    newEditor.save();
                });
            },
        });
    };

    // Start polling after a delay to let Moodle initialise TinyMCE first.
    setTimeout(tryRestrict, 500);
};
