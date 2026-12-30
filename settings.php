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
 * Admin settings for block_kursfilter.
 *
 * @package   block_kursfilter
 * @copyright 2026 Moodle in Niedersachsen e. V.
 * @author    Moodle in Niedersachsen e. V.
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_heading(
        'block_kursfilter/course_tree_heading',
        get_string('settings_course_tree_heading', 'block_kursfilter'),
        get_string('settings_course_tree_desc', 'block_kursfilter')
    ));
    $categories = [0 => get_string('filter_all', 'block_kursfilter')]
                    + \core_course_category::make_categories_list();
    $settings->add(new admin_setting_configselect(
        'block_kursfilter/course_tree',
        get_string('settings_course_tree', 'block_kursfilter'),
        get_string('settings_course_tree_desc', 'block_kursfilter'),
        0,
        $categories
    ));
    $settings->add(new admin_setting_heading(
        'block_kursfilter/filters_heading',
        get_string('settings_filters_heading', 'block_kursfilter'),
        get_string('settings_filters_desc', 'block_kursfilter')
    ));
    $settings->add(new admin_setting_configtext(
        'block_kursfilter/rootcategory',
        get_string('settings_rootcategory', 'block_kursfilter'),
        get_string('settings_rootcategory_help', 'block_kursfilter'),
        '',
        PARAM_RAW_TRIMMED
    ));
    $settings->add(new admin_setting_configtextarea(
        'block_kursfilter/' . \block_kursfilter\filter_values::setting('schooltype'),
        get_string('settings_schooltypes', 'block_kursfilter'),
        get_string('settings_schooltypes_help', 'block_kursfilter'),
        "Grundschule\nHauptschule\nRealschule\nOberschule\nGymnasium\nIGS\nKGS\nFörderschule\nFreie Waldorfschule\n" .
            "Abendrealschule\nAbendgymnasium\nKolleg\nBerufseinstiegsschule\nBerufsschule\nBerufsfachschule\n" .
            "Fachoberschule\nBerufsoberschule\nBerufliches Gymnasium\nFachschule"
    ));
    $settings->add(new admin_setting_configtextarea(
        'block_kursfilter/' . \block_kursfilter\filter_values::setting('subject'),
        get_string('settings_subjects', 'block_kursfilter'),
        get_string('settings_subjects_help', 'block_kursfilter'),
        "Mathematik\nDeutsch\nEnglisch\nFranzösisch\nSpanisch\nLatein\nNaturwissenschaften\nBiologie\nChemie\nPhysik\n" .
            "Gesellschaftslehre\nGeschichte\nErdkunde\nPolitik-Wirtschaft\nReligion\nWerte und Normen\nKunst\nMusik\n" .
            "Darstellendes Spiel\nSport\nInformatik\nArbeit-Wirtschaft-Technik\nHauswirtschaft\nTextiles Gestalten"
    ));
    $settings->add(new admin_setting_configtextarea(
        'block_kursfilter/' . \block_kursfilter\filter_values::setting('level'),
        get_string('settings_levels', 'block_kursfilter'),
        get_string('settings_levels_help', 'block_kursfilter'),
        "Klasse 1-4\nKlasse 5-6\nKlasse 7-9\nKlasse 10\nOberstufe"
    ));
    $settings->add(new admin_setting_configtext(
        'block_kursfilter/resultlimit',
        get_string('settings_resultlimit', 'block_kursfilter'),
        get_string('settings_resultlimit_help', 'block_kursfilter'),
        '100',
        PARAM_INT
    ));

    $settings->add(new admin_setting_heading(
        'block_kursfilter/pool_heading',
        get_string('settings_pool_heading', 'block_kursfilter'),
        get_string('settings_pool_desc', 'block_kursfilter')
    ));
    $settings->add(new admin_setting_configtext(
        'block_kursfilter/poolsize',
        get_string('settings_poolsize', 'block_kursfilter'),
        get_string('settings_poolsize_help', 'block_kursfilter'),
        '10',
        PARAM_INT
    ));

    $settings->add(new admin_setting_heading(
        'block_kursfilter/ai_heading',
        get_string('settings_ai_heading', 'block_kursfilter'),
        get_string('settings_ai_desc', 'block_kursfilter')
    ));
    $settings->add(new admin_setting_configcheckbox(
        'block_kursfilter/ai_enabled',
        get_string('settings_ai_enabled', 'block_kursfilter'),
        get_string('settings_ai_enabled_help', 'block_kursfilter'),
        0
    ));
    $settings->add(new admin_setting_configselect(
        'block_kursfilter/ai_backend',
        get_string('settings_ai_backend', 'block_kursfilter'),
        get_string('settings_ai_backend_help', 'block_kursfilter'),
        'coreai',
        [
            'coreai' => get_string('settings_ai_backend_coreai', 'block_kursfilter'),
            'claude' => get_string('settings_ai_backend_claude', 'block_kursfilter'),
        ]
    ));
    $settings->add(new admin_setting_configpasswordunmask(
        'block_kursfilter/ai_claude_apikey',
        get_string('settings_ai_claude_apikey', 'block_kursfilter'),
        get_string('settings_ai_claude_apikey_help', 'block_kursfilter'),
        ''
    ));
    $settings->add(new admin_setting_configtext(
        'block_kursfilter/ai_claude_model',
        get_string('settings_ai_claude_model', 'block_kursfilter'),
        get_string('settings_ai_claude_model_help', 'block_kursfilter'),
        'claude-haiku-4-5',
        PARAM_TEXT
    ));
    $settings->add(new admin_setting_configcheckbox(
        'block_kursfilter/ai_autoapply',
        get_string('settings_ai_autoapply', 'block_kursfilter'),
        get_string('settings_ai_autoapply_help', 'block_kursfilter'),
        0
    ));
    $settings->add(new admin_setting_configtext(
        'block_kursfilter/ai_batch_size',
        get_string('settings_ai_batch_size', 'block_kursfilter'),
        get_string('settings_ai_batch_size_help', 'block_kursfilter'),
        '20',
        PARAM_INT
    ));

    $settings->add(new admin_setting_heading(
        'block_kursfilter/backup_heading',
        get_string('settings_backup_heading', 'block_kursfilter'),
        get_string('settings_backup_desc', 'block_kursfilter')
    ));
    $settings->add(new admin_setting_configtext(
        'block_kursfilter/backup_userid',
        get_string('settings_backup_userid', 'block_kursfilter'),
        get_string('settings_backup_userid_help', 'block_kursfilter'),
        '',
        PARAM_INT
    ));
}
