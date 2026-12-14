<?php

/**
 * @file plugins/themes/classic/ClassicThemePlugin.php
 *
 * Copyright (c) 2014-2026 Simon Fraser University
 * Copyright (c) 2003-2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class ClassicThemePlugin
 * @ingroup plugins_themes_classic
 *
 * @brief Classic theme
 */

use APP\journal\enums\JournalContentOption;
use APP\publication\Publication;
use PKP\plugins\Hook;
use PKP\plugins\ThemePlugin;

class ClassicThemePlugin extends ThemePlugin
{
    public function init()
    {
        /* Additional theme options */
        // Changing theme primary color
        $this->addOption('primaryColor', 'FieldColor', [
            'label' => __('plugins.themes.classic.option.primaryColor.label'),
            'description' => __('plugins.themes.classic.option.primaryColor.description'),
            'default' => '#ffd120',
        ]);

        // Option to show journal summary
        $this->addOption('journalSummary', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('manager.setup.contextSummary'),
            'options' => [
                [
                    'value' => 0,
                    'label' => __('plugins.themes.classic.options.journalSummary.disable'),
                ],
                [
                    'value' => 1,
                    'label' => __('plugins.themes.classic.options.journalSummary.enable'),
                ],
            ],
            'default' => 0,
        ]);

        $this->addOption('journalContentOrganization', 'FieldOptions', [
            'label' => __('manager.setup.journalContentOrganization'),
            'description' => __('manager.setup.journalContentOrganization.description'),
            'options' => JournalContentOption::getOptions(),
            'default' => JournalContentOption::default(),
        ]);

        // Add usage stats display options
        $this->addOption('displayStats', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.classic.option.displayStats.label'),
            'options' => [
                [
                    'value' => 'none',
                    'label' => __('plugins.themes.classic.option.displayStats.none'),
                ],
                [
                    'value' => 'bar',
                    'label' => __('plugins.themes.classic.option.displayStats.bar'),
                ],
                [
                    'value' => 'line',
                    'label' => __('plugins.themes.classic.option.displayStats.line'),
                ],
            ],
            'default' => 'none',
        ]);

        // Calculate secondary colour based on user’s primary colour choice
        $additionalLessVariables = [];
        $primaryColor = $this->getSixDigitColour($this->getOption('primaryColor')) ?? '#ffd120'; // pkp/pkp-lib#11974
        if ($primaryColor !== '#ffd120') {
            $additionalLessVariables[] = '
				@primary-colour:' . $primaryColor . ';
				@secondary-colour: darken(@primary-colour, 45%);
			';
        }

        // Update contrast colour based on primary colour
        if ($this->isColourDark($primaryColor)) {
            $additionalLessVariables[] = '
				@contrast-colour: #FFF;
				@secondary-colour: lighten(@primary-colour, 45%);
			';
        }

        // Importing Bootstrap's and tag-it CSS
        $this->addStyle('app_css', 'resources/app.min.css');

        // Styles for HTML galleys
        $this->addStyle('htmlGalley', 'templates/plugins/generic/htmlArticleGalley/css/default.less', ['contexts' => 'htmlGalley']);
        $this->addStyle('htmlFont', 'less/fonts.less', ['contexts' => 'htmlGalley']);

        $this->addStyle('stylesheet', 'less/import.less');
        $this->modifyStyle('stylesheet', ['addLessVariables' => join("\n", $additionalLessVariables)]);

        // Importing JQuery, Popper, Bootstrap, JQuery-ui, tag-it (own instance), and custom theme's javascript
        $this->addScript('app_js', 'resources/app.min.js');

        // Load icon font Ionicons
        $this->addScript(
            'ionicons',
            $this->getRequest()->getBaseUrl() . '/plugins/themes/classic/resources/ionicons.js',
            ['baseUrl' => '']
        );

        // Adding navigation menu as in OJS 3.1+ we can have custom
        $this->addMenuArea(['primary', 'user']);

        Hook::add('TemplateManager::display', [$this, 'loadAdditionalData']);
        // Get additional issue data to the issue page
        Hook::add('TemplateManager::display', [$this, 'loadIssueData']);
        // Check whether authors have additional info
        Hook::add('TemplateManager::display', [$this, 'hasAuthorsInfo']);
        // Display journal summary on the homepage
        Hook::add('TemplateManager::display', [$this, 'homepageJournalSummary']);

        // Give the Vue components on the article page the theme's button and form styles
        Hook::add('TemplateManager::display', [$this, 'addVueComponentStyles']);
    }

    /** @see ThemePlugin::saveOption */
    public function saveOption($name, $value, $contextId = null) {
        // Validate the base colour setting value.
        if ($name == 'primaryColor') $value = $this->getSixDigitColour($value); // pkp/pkp-lib#11974
        parent::saveOption($name, $value, $contextId);
    }

    /**
     * Get a hex colour in its six-digit form, expanding a three-digit one
     * (#fff to #ffffff), as isColourDark() only reads six digits
     *
     * @return ?string The colour, or null if it isn't a three- or six-digit hex colour
     */
    private function getSixDigitColour(mixed $colour): ?string
    {
        if (!is_string($colour) || !preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/D', $colour)) {
            return null;
        }
        return strlen($colour) === 4
            ? '#' . $colour[1] . $colour[1] . $colour[2] . $colour[2] . $colour[3] . $colour[3]
            : $colour;
    }

    public function getDisplayName(): string
    {
        return __('plugins.themes.classic.name');
    }

    public function getDescription(): string
    {
        return __('plugins.themes.classic.description');
    }

    public function loadAdditionalData($hookName, $args)
    {
        $smarty = $args[0];

        $request = $this->getRequest();
        $context = $request->getContext();

        if (!defined('SESSION_DISABLE_INIT')) {
            // Get possible locales
            if ($context) {
                $locales = $context->getSupportedLocaleNames();
            } else {
                $locales = $request->getSite()->getSupportedLocaleNames();
            }

            $smarty->assign([
                'languageToggleLocales' => $locales
            ]);
        }
    }

    public function loadIssueData($hookName, $args)
    {
        $templateMgr = $args[0];
        $template = $args[1];

        // Return false if not an issue or journal landing page
        if ($template !== 'frontend/pages/issue.tpl' && $template !== 'frontend/pages/indexJournal.tpl') {
            return false;
        }

        $issue = $templateMgr->getTemplateVars('issue');

        if (empty($issue)) {
            return false;
        }

        $issueIdentificationString = null;

        if ($issue->getVolume() && $issue->getShowVolume()) {
            $issueIdentificationString .= __('plugins.themes.classic.volume-abbr') . " " . $issue->getVolume();
        }
        if ($issue->getNumber() && $issue->getShowNumber()) {
            if ($issue->getVolume() && $issue->getShowVolume()) {
                $issueIdentificationString .= ", ";
            }
            $issueIdentificationString .= __('plugins.themes.classic.number-abbr') . " " . $issue->getNumber();
        }
        if ($issue->getYear() && $issue->getShowYear()) {
            if ($issueIdentificationString !== null) {
                $issueIdentificationString .= " (" . $issue->getYear() . ")";
            } else {
                $issueIdentificationString .= $issue->getYear();
            }
        }
        if ($issue->getLocalizedTitle() && $issue->getShowTitle()) {
            if ($issueIdentificationString !== null) {
                $issueIdentificationString .= ": " . $issue->getLocalizedTitle();
            } else {
                $issueIdentificationString .= $issue->getLocalizedTitle();
            }
        }

        $templateMgr->assign('issueIdentificationString', $issueIdentificationString);
    }

    public function hasAuthorsInfo($hookName, $args)
    {
        $templateMgr = $args[0];
        $template = $args[1];

        // Return false if not an article page
        if ($template !== 'frontend/pages/article.tpl') {
            return false;
        }

        /** @var Publication $publication */
        $publication = $templateMgr->getTemplateVars('publication');

        // Check if there is additional info on any of authors
        $boolAuthorInfo = false;
        foreach ($publication->getData('authors') as $author) {
            if ($author->getLocalizedData('affiliations') || $author->getLocalizedData('biography')) {
                $boolAuthorInfo = true;
                break;
            }
        }

        $templateMgr->assign('boolAuthorInfo', $boolAuthorInfo);
    }

    public function homepageJournalSummary($hookName, $args)
    {
        $templateMgr = $args[0];
        $template = $args[1];

        if ($template !== "frontend/pages/indexJournal.tpl") {
            return false;
        }

        $templateMgr->assign([
            'showJournalSummary' => $this->getOption('journalSummary'),
        ]);
    }

    /**
     * Give the Vue components on the article page the theme's button and form styles
     *
     * @param string $hookName TemplateManager::display
     * @param array $args [TemplateManager, string $template, ?string $output]
     */
    public function addVueComponentStyles(string $hookName, array $args): bool
    {
        if ($args[1] === 'frontend/pages/article.tpl') {
            $args[0]->addVueComponentStyles([
                'PkpCommentsNewSubmit' => ['root' => 'btn btn-primary mt-2'],
                'PkpCommentsNewInput' => ['PkpTextarea' => ['element' => 'form-control', 'label' => 'visually-hidden']],
                'PkpCommentsLogInto' => ['root' => 'btn btn-primary'],
                'PkpCommentsShowMore' => ['root' => 'btn btn-secondary'],
                'PkpCommentReportDialogReasonInput' => ['PkpTextarea' => ['element' => 'form-control']],
                'PkpDialog' => ['PkpButton' => ['root' => 'btn btn-secondary']],
            ]);
        }
        return Hook::CONTINUE;
    }
}
