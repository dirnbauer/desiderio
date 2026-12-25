<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Configuration\FlexForm\FlexFormTools;
use TYPO3\CMS\Core\Configuration\Tca\TcaMigration;
use TYPO3\CMS\Core\Configuration\Tca\TcaPreparation;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\EventDispatcher\NoopEventDispatcher;
use TYPO3Fluid\Fluid\Core\Component\AbstractComponentCollection;
use TYPO3Fluid\Fluid\View\TemplatePaths;
use TYPO3Fluid\Fluid\View\TemplateView;
use Webconsulting\Desiderio\Command\PowermailDemoSeeder;
use Webconsulting\Desiderio\Data\PowermailDemoFormDefinitions;
use Webconsulting\Desiderio\Seeding\DatabaseSchemaHelper;
use Webconsulting\Desiderio\ViewHelpers\Powermail\DescribedByViewHelper;
use Webconsulting\Desiderio\ViewHelpers\Powermail\DescriptionIdViewHelper;

final class PowermailIntegrationTest extends TestCase
{
    public function testPowermailSiteSetExtendsBaseAndPointsToTemplateOverrides(): void
    {
        $config = (string)file_get_contents(__DIR__ . '/../../Configuration/Sets/DesiderioPowermail/config.yaml');
        $setup = (string)file_get_contents(__DIR__ . '/../../Configuration/Sets/DesiderioPowermail/setup.typoscript');
        $baseConfig = (string)file_get_contents(__DIR__ . '/../../Configuration/Sets/Desiderio/config.yaml');
        $contentTemplate = (string)file_get_contents(__DIR__ . '/../../Resources/Private/ClassicContent/Templates/PowermailPi1.fluid.html');

        self::assertStringContainsString('name: webconsulting/desiderio-powermail', $config);
        self::assertMatchesRegularExpression('/dependencies:\s+- webconsulting\/desiderio\s+- in2code\/powermail-main\s*$/s', $config);
        self::assertStringNotContainsString('studiomitte/friendlycaptcha', $config, 'FriendlyCaptcha ships no Site Set; its TypoScript is imported conditionally instead');
        self::assertStringNotContainsString('optionalDependencies:', $config);
        self::assertStringNotContainsString('webconsulting/desiderio-powermail', $baseConfig);
        self::assertStringContainsString('plugin.tx_powermail', $setup);
        self::assertStringContainsString('office@webconsulting.at', $setup);
        self::assertStringContainsString('htmlForHtmlFields = 1', $setup);
        self::assertStringContainsString('errorSummary {', $setup);
        self::assertStringContainsString('mode = off', $setup);
        self::assertStringContainsString('focus = first-error', $setup);
        self::assertStringContainsString('tt_content.powermail_pi1', $setup);
        self::assertStringContainsString('templateName = PowermailPi1', $setup);
        self::assertStringContainsString('20 = EXTBASEPLUGIN', $setup);
        self::assertStringContainsString('extensionName = Powermail', $setup);
        self::assertStringContainsString('pluginName = Pi1', $setup);
        self::assertStringNotContainsString('lib.desiderioPowermailPi1', $setup);
        self::assertStringNotContainsString('controller = Form', $setup);
        self::assertStringNotContainsString('action = form', $setup);
        self::assertStringContainsString('tt_content.{data.CType}.20', $contentTemplate);
        self::assertStringContainsString('ce-fsc-powermail', $contentTemplate);
        self::assertStringContainsString('partialRootPaths.1000000 = EXT:desiderio/Resources/Private/Extensions/Powermail/Partials/', $setup);
        self::assertStringContainsString('EXT:desiderio/Resources/Private/Extensions/Powermail/Templates/', $setup);
        self::assertStringContainsString('EXT:desiderio/Resources/Private/Extensions/Powermail/Partials/', $setup);
        self::assertStringContainsString('EXT:desiderio/Resources/Private/Extensions/Powermail/Layouts/', $setup);
    }

    public function testPowermailTemplatesUseFluidArgumentsAndDesiderioComponents(): void
    {
        $files = [
            'Layouts/Default.html',
            'Templates/Form/Form.html',
            'Templates/Form/Create.html',
            'Templates/Form/Confirmation.html',
            'Partials/Form/Page.html',
            'Partials/Form/FieldLabel.html',
            'Partials/Form/Field/Input.html',
            'Partials/Form/Field/Select.html',
            'Partials/Form/Field/Check.html',
            'Partials/Form/Field/Radio.html',
            'Partials/Form/Field/Textarea.html',
            'Partials/Form/Field/File.html',
            'Partials/Form/Field/Friendlycaptcha.html',
            'Partials/Form/Field/Submit.html',
        ];

        foreach ($files as $file) {
            $path = __DIR__ . '/../../Resources/Private/Extensions/Powermail/' . $file;
            self::assertFileExists($path);
            $content = (string)file_get_contents($path);
            self::assertStringContainsString('<f:argument', $content, "{$file} must declare typed Fluid arguments");
        }

        $form = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Templates/Form/Form.html');
        self::assertStringContainsString('Webconsulting/Desiderio/Components/ComponentCollection', $form);
        // Forms align flush-left inside the element container: a nested
        // d:layout.container would re-centre them (the atom always carries
        // mx-auto), so the form wrapper is a plain width-capped div.
        self::assertStringNotContainsString('<d:layout.container', $form);
        self::assertStringContainsString('<div class="mt-8 w-full max-w-2xl">', $form);
        self::assertStringContainsString('<d:molecule.cardContent', $form);
        self::assertStringContainsString('<d:atom.controlClass slot="card"', $form);
        self::assertStringContainsString('<d:molecule.cardHeader', $form);
        // Behaviour, not styling: powermail_cond's script only starts on a
        // .powermail_form, and Powermail's own date handling keys on it too.
        // Without it no condition is ever asked (fixed in 4.7.1).
        self::assertStringContainsString('class="powermail_form powermail_form_{form.uid} ', $form);
        self::assertStringContainsString('<d:atom.controlClass slot="tabsTrigger"', $form);
        self::assertStringContainsString('<d:atom.button type="button" variant="unstyled"', $form);
        self::assertStringContainsString('data-powermail-morestep-show: iterationPages.index', $form);
        self::assertStringContainsString('data-powermail-morestep-current: iterationPages.index', $form);
        self::assertStringContainsString('data-powermail-fieldset: page.uid', $form);
        self::assertStringContainsString("aria-controls: 'powermail_fieldset_{page.uid}'", $form);
        self::assertStringContainsString('data-state: stepState', $form);
        self::assertStringContainsString("iterationPages.isFirst, then: 'active', else: 'inactive'", $form);
        self::assertStringContainsString('aria-current: stepCurrent', $form);
        self::assertStringContainsString("iterationPages.isFirst, then: 'step', else: 'false'", $form);
        // Step tabs take their name from their content ("Step 1 of 4: Contact"), which
        // contains the visible title; an aria-label did not (axe label-content-name-mismatch).
        self::assertStringNotContainsString('data-powermail-step-label', $form);
        self::assertStringContainsString("arguments: {0: iterationPages.cycle, 1: stepCount, 2: ''}", $form);
        self::assertStringContainsString('pm-step-num pointer-events-none" aria-hidden="true"', $form);
        self::assertStringContainsString('data-powermail-message-required', $form);
        self::assertStringContainsString('data-powermail-error-summary-mode="{settings.validation.errorSummary.mode}"', $form);
        self::assertStringContainsString('data-powermail-error-focus="{settings.validation.errorSummary.focus}"', $form);
        self::assertStringContainsString('novalidate="novalidate"', $form);
        self::assertStringContainsString('data-powermail-error-summary hidden role="alert"', $form);
        // A component renders its children through <f:slot />; wrapping them in <f:slot>…</f:slot>
        // in the calling template drops them, which left the thank-you and confirmation titles empty.
        $root = __DIR__ . '/../../Resources/Private/Extensions/Powermail/';
        foreach (['Templates/Form/Create.html', 'Templates/Form/Confirmation.html', 'Templates/Form/Form.html'] as $file) {
            self::assertStringNotContainsString('<f:slot>', (string)file_get_contents($root . $file), $file);
        }
        $create = (string)file_get_contents($root . 'Templates/Form/Create.html');
        self::assertStringContainsString('powermail.thanks.title', $create);
        // The way back is the page URL plus the anchor: typolink shortens "current page + section"
        // to the bare anchor, which on the /create/ URL never leaves the thank-you page.
        self::assertStringContainsString('href="{f:uri.page(pageUid: ttContentData.pid)}#c{ttContentData.uid}"', $create);

        // The conditions' starting state renders with the page, but only where powermail_cond
        // says it is there: the partial's pc: namespace does not exist without it.
        self::assertStringContainsString('<f:if condition="{settings.powermailCond.prerender}">', $form);
        self::assertStringContainsString('<f:render partial="Misc/ConditionsState" arguments="{form: form}" />', $form);
        $conditionsState = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Misc/ConditionsState.html');
        self::assertStringContainsString('id="form-{form.uid}-actions"', $conditionsState);
        self::assertStringContainsString('{pc:conditions(form: form) -> f:format.raw()}', $conditionsState);
        self::assertStringNotContainsString('aria-live="assertive"', $form);

        $fieldError = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Misc/FieldError.html');
        self::assertStringContainsString('data-powermail-field-error="{field.marker}"', $fieldError);
        self::assertStringNotContainsString('text-muted-foreground', $fieldError);
        self::assertStringNotContainsString('aria-live', $fieldError);

        $formError = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Misc/FormError.html');
        self::assertStringContainsString('data-powermail-server-error-summary', $formError);
        self::assertStringContainsString('role="alert"', $formError);
        self::assertStringNotContainsString('aria-live=', $formError);
        // A server rejection (a failed CAPTCHA has no field marker) must stay
        // visible when the client-side summary is switched off.
        self::assertStringContainsString('<f:translate key="validationerror_{singleError.message}" extensionName="Powermail">{singleError.message}</f:translate>', $formError);
        self::assertMatchesRegularExpression('#</d:molecule.cardHeader>\s*</f:if>\s*<!--[^>]*-->\s*<f:render partial="Misc/FormError" arguments="\{_all\}" />#', $form);
        self::assertStringContainsString('<d:atom.link variant="underline" href="#powermail_field_{singleError.arguments.marker}"', $formError);

        $input = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/Field/Input.html');
        $fieldLabel = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/FieldLabel.html');
        self::assertStringContainsString('<d:molecule.field role=""', $input);
        self::assertStringContainsString('<d:atom.controlClass slot="input"', $input);
        self::assertStringNotContainsString('powermail_input', $input);
        self::assertStringContainsString('<d:molecule.fieldLabel', $fieldLabel);
        self::assertStringNotContainsString('ms-1 text-destructive', $fieldLabel);

        $fieldComponent = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Components/Molecule/Field/Field.fluid.html');
        self::assertStringContainsString('{f:if(condition: role, then: \'role="{role}"\')}', $fieldComponent);

        $select = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/Field/Select.html');
        self::assertStringContainsString('<d:molecule.selectNative', $select);
        self::assertStringContainsString('<d:atom.icon name="chevron-down"', $select);
        self::assertStringContainsString('<d:atom.controlClass slot="selectNative"', $select);
        self::assertStringContainsString('<d:atom.controlClass slot="selectIcon"', $select);

        $checkbox = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/Field/Check.html');
        self::assertStringContainsString('<d:molecule.checkboxControl', $checkbox);
        self::assertStringContainsString('xmlns:di="http://typo3.org/ns/Webconsulting/Desiderio/ViewHelpers"', $checkbox);
        self::assertStringContainsString('<d:atom.icon name="check"', $checkbox);
        self::assertStringContainsString('<d:atom.controlClass slot="checkboxInput"', $checkbox);
        self::assertStringContainsString('<d:molecule.optionLabel', $checkbox);
        self::assertStringContainsString('<d:molecule.fieldLegend', $checkbox);
        self::assertStringNotContainsString('ms-1 text-destructive', $checkbox);
        self::assertStringNotContainsString('powermail_checkbox', $checkbox);
        self::assertStringNotContainsString('<f:render partial="Form/FieldLabel"', $checkbox);

        $radio = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/Field/Radio.html');
        self::assertStringContainsString('<d:molecule.fieldLegend', $radio);
        self::assertStringNotContainsString('ms-1 text-destructive', $radio);

        $html = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/Field/Html.html');
        self::assertStringContainsString('settings.misc.htmlForHtmlFields', $html);
        self::assertStringContainsString('<f:sanitize.html>{field.text -> f:format.raw()}</f:sanitize.html>', $html);

        $controlClass = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Components/Atom/ControlClass/ControlClass.fluid.html');
        self::assertStringContainsString('Generated by Build/Scripts/sync-shadcn-fluid-primitives.php', $controlClass);
        self::assertStringContainsString('<f:argument name="slot" type="string" />', $controlClass);
        self::assertStringContainsString('<f:case value="checkboxInput">', $controlClass);
        self::assertStringContainsString('<f:case value="radioInput">', $controlClass);
        self::assertStringContainsString('<f:case value="selectNative">', $controlClass);
        self::assertStringContainsString('<f:case value="selectIcon">', $controlClass);
        self::assertStringContainsString('<f:case value="buttonDefault">', $controlClass);
        self::assertStringContainsString('checked:border-foreground', $controlClass);
        self::assertStringContainsString('checked:bg-foreground', $controlClass);
        self::assertStringContainsString('checked:text-background', $controlClass);
        self::assertStringContainsString('aria-invalid:checked:border-destructive', $controlClass);
        self::assertDoesNotMatchRegularExpression('/(?:^|\\s)checked:border-primary(?:\\s|<)/', $controlClass);
        self::assertDoesNotMatchRegularExpression('/(?:^|\\s)checked:bg-primary(?:\\s|<)/', $controlClass);
        self::assertStringNotContainsString('aria-invalid:checked:border-primary', $controlClass);
        self::assertStringNotContainsString('has-data-checked:border-primary', $controlClass);
        self::assertStringNotContainsString('has-data-checked:bg-primary', $controlClass);

        $componentsCss = self::componentsCss();
        self::assertStringNotContainsString('.d-powermail :where(input.d-shadcn-control', $componentsCss, 'The control recipes own border, focus, checked and error states.');
        self::assertStringContainsString('.d-powermail .powermail-errors-list', $componentsCss);
        self::assertStringNotContainsString('.d-powermail .powermail-errors-list::before', $componentsCss);

        $tailwindCss = (string)file_get_contents(__DIR__ . '/../../Resources/Public/Css/desiderio-tailwind.css');
        self::assertStringContainsString('.d-powermail .d-powermail-field-error-list', $tailwindCss);
        self::assertStringContainsString('.d-powermail .d-powermail-field-error-stack', $tailwindCss);
        self::assertStringNotContainsString('.d-powermail .d-powermail-field-error-icon', $tailwindCss);

        $flashMessages = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Misc/FlashMessages.html');
        self::assertStringContainsString('as="flashMessages"', $flashMessages);
        self::assertStringContainsString('<d:molecule.alert variant="destructive"', $flashMessages);
        self::assertStringNotContainsString('<f:flashMessages queueIdentifier="extbase.flashmessages.tx_powermail_pi1" class=', $flashMessages);

        $page = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/Page.html');
        self::assertStringContainsString('<f:argument name="iterationPages" type="array"', $page);
        self::assertStringContainsString('powermail_fieldset_{page.uid}', $page);
        self::assertStringContainsString('<d:molecule.actionGroup', $page);
        self::assertSame(2, substr_count($page, '<d:atom.button type="button"'));
        self::assertStringContainsString('name="previousIndex" value="{iterationPages.index - 1}"', $page);
        self::assertStringContainsString('data-powermail-morestep-show: previousIndex, data-powermail-morestep-previous:', $page);
        self::assertStringContainsString('data-powermail-morestep-validate: settings.validation.morestep.fieldset, data-powermail-morestep-show: iterationPages.cycle', $page);
        // A multi-step form sends from its last page only: no page renders a submit
        // field among its fields (one on step 1 posted the whole form from there),
        // and the last page's renders once, in the step row.
        self::assertStringContainsString("<f:if condition=\"{settings.main.moresteps} && {field.type} == 'submit'\">", $page);
        self::assertSame(2, substr_count($page, '<f:render partial="Form/Field/{vh:string.upper(string: field.type)}"'));
        self::assertStringContainsString('{iterationPages.isLast}', $page);
        self::assertStringContainsString('class="ms-auto"', $page);
        self::assertStringContainsString("{field.type} == 'submit'", $page);

        $javascript = (string)file_get_contents(__DIR__ . '/../../Resources/Public/Js/desiderio.js');
        self::assertStringContainsString('Powermail multi-step state', $javascript);
        self::assertStringContainsString('powermailErrorSelector', $javascript);
        self::assertStringContainsString('focusPowermailFirstInvalidControl', $javascript);
        self::assertStringContainsString("form.dataset.powermailA11ySubmitted = 'true';", $javascript);
        self::assertStringContainsString("message.className = 'd-powermail-field-error-message';", $javascript);
        self::assertStringContainsString("list.className = 'd-powermail-field-error-list';", $javascript);
        self::assertStringNotContainsString('d-powermail-field-error-icon', $javascript);
        self::assertStringContainsString('powermailGeneratedErrorSelector', $javascript);
        self::assertStringContainsString("trim().replace(',', '.')", $javascript);
        self::assertStringContainsString('removePowermailGeneratedErrors(field);', $javascript);
        self::assertStringContainsString("control.setAttribute('aria-errormessage', errorContainer.id);", $javascript);
        self::assertStringContainsString("control.removeAttribute('aria-errormessage');", $javascript);
        self::assertStringNotContainsString("container.setAttribute('role', 'alert');", $javascript);
        self::assertStringContainsString("container.removeAttribute('role');", $javascript);
        self::assertStringContainsString("field.wrapper.dataset.invalid = 'true';", $javascript);
        self::assertStringContainsString('delete field.wrapper.dataset.invalid;', $javascript);
        self::assertStringContainsString("shouldFocusServerErrors ? { delay: 300, behavior: 'smooth' } : {}", $javascript);
        self::assertStringContainsString('const refreshedInvalidFields = syncPowermailA11y(form);', $javascript);
        self::assertStringContainsString('event.preventDefault();', $javascript);
        self::assertStringContainsString('dataset.powermailMorestepCurrent', $javascript);
        self::assertStringContainsString('link.textContent = label;', $javascript);
        self::assertStringContainsString("messageList.className = 'mt-1 list-disc space-y-1 ps-4 text-muted-foreground';", $javascript);
        self::assertStringContainsString('MutationObserver', $javascript);

        $friendlyCaptcha = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/Field/Friendlycaptcha.html');
        self::assertStringContainsString('friendlycaptcha:configuration()', $friendlyCaptcha);
        self::assertStringContainsString('di:friendlyCaptchaTestModeEnabled()', $friendlyCaptcha);
        self::assertStringContainsString('identifier="friendlycaptcha"', $friendlyCaptcha);
        self::assertStringContainsString('friendlyCaptchaTestMode', $friendlyCaptcha);
        self::assertStringContainsString('class="frc-captcha"', $friendlyCaptcha);
        self::assertStringContainsString('configuration_missing', $friendlyCaptcha);
    }

    public function testBoundControlsKeepPowermailHelpersAndUseSharedInvalidState(): void
    {
        $root = __DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/Field/';
        foreach ([
            'Input' => ['f:form.textfield', 'input'],
            'Date' => ['f:form.textfield', 'input'],
            'Location' => ['f:form.textfield', 'input'],
            'Password' => ['f:form.password', 'input'],
            'Captcha' => ['f:form.textfield', 'input'],
            'Textarea' => ['f:form.textarea', 'textarea'],
            'Country' => ['vh:form.selectField', 'selectNative'],
            'Select' => ['vh:form.selectField', 'selectNative'],
            'File' => ['vh:form.multiUpload', 'fileInput'],
            'Radio' => ['f:form.radio', 'radioInput'],
            'Check' => ['f:form.checkbox', 'checkboxInput'],
        ] as $name => [$helper, $slot]) {
            $partial = (string)file_get_contents($root . $name . '.html');
            self::assertStringContainsString('<' . $helper, $partial, $name);
            self::assertStringContainsString('<d:atom.controlClass slot="' . $slot . '"', $partial, $name);
            self::assertStringContainsString('property="{field.marker}"', $partial, $name);
            self::assertStringContainsString("vh:validation.errorClass(field: field, class: 'powermail_field_error')", $partial, $name);
            self::assertSame(substr_count($partial, '<' . $helper), substr_count($partial, 'aria-invalid='), $name);
            self::assertStringNotContainsString('ring-destructive', $partial, $name);
        }

        $select = (string)file_get_contents($root . 'Select.html');
        self::assertStringContainsString('<d:atom.controlClass slot="select"', $select);
        self::assertStringContainsString('multiple="{field.multiselectForField}"', $select);
        self::assertStringContainsString('<vh:validation.captcha field="{field}"', (string)file_get_contents($root . 'Captcha.html'));
    }

    public function testActionButtonsKeepPowermailHooksAndBoundSubmitControls(): void
    {
        $root = __DIR__ . '/../../Resources/Private/Extensions/Powermail/';
        $fields = $root . 'Partials/Form/Field/';
        $reset = (string)file_get_contents($fields . 'Reset.html');
        $file = (string)file_get_contents($fields . 'File.html');
        $submit = (string)file_get_contents($fields . 'Submit.html');
        $confirmation = (string)file_get_contents($root . 'Templates/Form/Confirmation.html');
        self::assertStringContainsString('<d:atom.button type="reset" variant="outline" class="powermail_reset"', $reset);
        self::assertStringContainsString('<d:atom.button type="button" variant="destructive" class="deleteAllFiles', $file);
        self::assertStringContainsString('<f:form.submit value="{field.title}"', $submit);
        self::assertStringContainsString('<d:atom.controlClass slot="buttonDefault"', $submit);
        self::assertSame(2, substr_count($confirmation, '<f:form.submit'));
        self::assertStringContainsString('<d:atom.controlClass slot="buttonOutline"', $confirmation);
        self::assertStringContainsString('<d:atom.controlClass slot="buttonDefault"', $confirmation);
        self::assertStringContainsString("data-powermail-form-ajax: 'confirmation'", $confirmation);
        self::assertStringContainsString("data-powermail-form-ajax: 'submit'", $confirmation);

        foreach (['Create', 'Confirmation'] as $step) {
            $template = (string)file_get_contents($root . 'Templates/Form/' . $step . '.html');
            self::assertStringContainsString('<d:molecule.card ', $template);
            self::assertStringNotContainsString('slot="cardCompact"', $template, 'Do not duplicate the card recipe on the card molecule.');
        }
    }

    /**
     * A field's help text is visible below its control and tied to it for
     * screen readers. Before, it was only a tooltip on the label.
     */
    public function testEveryControlPointsAtTheVisibleDescriptionOfItsField(): void
    {
        $partials = __DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/';
        $description = (string)file_get_contents($partials . 'FieldDescription.html');
        self::assertStringContainsString('<f:if condition="{field.description}">', $description, 'No empty paragraph for a field without help text.');
        self::assertStringContainsString('<p id="{di:powermail.descriptionId(field: field)}"', $description, 'The id comes from the same code as the aria-describedby value.');
        self::assertStringContainsString('xmlns:di="http://typo3.org/ns/Webconsulting/Desiderio/ViewHelpers"', $description);

        foreach (['Input', 'Textarea', 'Select', 'Country', 'Date', 'Password', 'Location', 'Check', 'Radio', 'File', 'Captcha'] as $name) {
            $partial = (string)file_get_contents($partials . 'Field/' . $name . '.html');
            self::assertStringContainsString('di:powermail.describedBy(field: field)', $partial, $name . ' does not connect its control to the description.');
            self::assertSame(1, substr_count($partial, '<f:render partial="Form/FieldDescription" arguments="{field: field}" />'), $name . ' must render the description exactly once.');
            self::assertLessThan(
                strpos($partial, '<f:render partial="Misc/FieldError"'),
                strpos($partial, '<f:render partial="Form/FieldDescription"'),
                $name . ': the description comes before the error message.'
            );
            self::assertStringContainsString('xmlns:di="http://typo3.org/ns/Webconsulting/Desiderio/ViewHelpers"', $partial, $name);
            self::assertStringNotContainsString('title="{field.description}"', $partial, $name . ' still shows the description as a tooltip.');
            // Every control of the field carries the attribute, not just the first.
            self::assertSame(
                substr_count($partial, 'additionalAttributes='),
                substr_count($partial, 'di:powermail.describedBy(field: field)'),
                $name . ' has a control without the description.'
            );
        }

        self::assertStringNotContainsString('title="{field.description}"', (string)file_get_contents($partials . 'FieldLabel.html'));
    }

    public function testTheDescribedByViewHelperAddsTheDescriptionOnlyWhereThereIsOne(): void
    {
        $field = static fn(string $description, string $marker = 'phone'): object => new class ($description, $marker) {
            public function __construct(private readonly string $description, private readonly string $marker) {}

            public function getDescription(): string
            {
                return $this->description;
            }

            public function getMarker(): string
            {
                return $this->marker;
            }
        };
        $render = static function (object $field, mixed $chained): array {
            $viewHelper = new DescribedByViewHelper();
            $viewHelper->setArguments(['field' => $field]);
            // The attributes arrive as the chained value, as in the templates.
            $viewHelper->setRenderChildrenClosure(static fn(): mixed => $chained);

            return $viewHelper->render();
        };

        self::assertSame(['aria-describedby' => 'powermail_field_description_phone'], $render($field('Include the country code.'), null));
        self::assertSame(
            ['data-powermail-required' => 'true', 'aria-describedby' => 'hint powermail_field_description_phone'],
            $render($field('Include the country code.'), ['data-powermail-required' => 'true', 'aria-describedby' => 'hint']),
            'What is already there stays, and stays first.'
        );
        self::assertSame(
            ['aria-describedby' => 'powermail_field_description_phone'],
            $render($field('Include the country code.'), ['aria-describedby' => 'powermail_field_description_phone']),
            'The id is not listed twice.'
        );
        self::assertSame(['data-x' => '1'], $render($field('   '), ['data-x' => '1']), 'A blank description is none.');
        self::assertSame([], $render($field(''), null));
        self::assertSame(['data-x' => '1'], $render(new \stdClass(), ['data-x' => '1']), 'Anything that is no field leaves the attributes alone.');
    }

    /**
     * Markers are unique per form only. Two forms on one page that both ask
     * for an e-mail address must not share the id of the help text, or the
     * second field's aria-describedby points at the first form's text.
     */
    public function testTwoFormsWithTheSameMarkerOnOnePageDescribeEachFieldWithItsOwnText(): void
    {
        $contact = $this->powermailField(11, 'email', 'We answer within a day.');
        $newsletter = $this->powermailField(42, 'email', 'One mail a month, no more.');

        $contactId = DescribedByViewHelper::descriptionId($contact);
        $newsletterId = DescribedByViewHelper::descriptionId($newsletter);
        self::assertSame('powermail_field_description_11_email', $contactId);
        self::assertSame('powermail_field_description_42_email', $newsletterId);

        // The page as a screen reader meets it: both forms' controls and help
        // texts rendered by the real partial, one after the other.
        $page = '';
        foreach ([$contact, $newsletter] as $field) {
            $page .= $this->renderDescription($field);
            $page .= '<input aria-describedby="' . $this->describedBy($field, ['aria-describedby' => 'powermail_field_error_x'])['aria-describedby'] . '">';
        }
        $document = new \DOMDocument();
        $document->loadHTML('<!doctype html><meta charset="utf-8"><body>' . $page . '</body>', LIBXML_NOERROR);
        $xpath = new \DOMXPath($document);
        $descriptions = $xpath->query('//p[@data-slot="field-description"]');
        self::assertNotFalse($descriptions);
        self::assertSame(2, $descriptions->length);
        $ids = [];
        foreach ($descriptions as $description) {
            self::assertInstanceOf(\DOMElement::class, $description);
            $text = $xpath->query('./span[@data-slot="typography" and @data-variant="muted"]', $description);
            self::assertNotFalse($text);
            self::assertSame(1, $text->length);
            $ids[] = $description->getAttribute('id');
        }
        self::assertSame([$contactId, $newsletterId], $ids, 'Two different ids on one page.');

        $inputs = $xpath->query('//input');
        self::assertNotFalse($inputs);
        foreach ([[0, 'We answer within a day.'], [1, 'One mail a month, no more.']] as [$index, $text]) {
            $input = $inputs->item($index);
            self::assertInstanceOf(\DOMElement::class, $input);
            $tokens = explode(' ', $input->getAttribute('aria-describedby'));
            self::assertSame('powermail_field_error_x', $tokens[0], 'An id that was there before stays, and stays first.');
            $described = $document->getElementById($tokens[1]);
            self::assertNotNull($described, 'aria-describedby points at an element on the page.');
            self::assertSame($text, trim($described->textContent), 'Each field is described by its own text.');
        }

        self::assertSame('', $this->renderDescription($this->powermailField(11, 'phone', '')), 'No help text, no paragraph.');
    }

    public function testADuckTypedFieldWithoutAFormKeepsTheMarkerOnlyId(): void
    {
        $field = new class {
            public function getDescription(): string
            {
                return 'Include the country code.';
            }

            public function getMarker(): string
            {
                return 'phone';
            }

            public function getPage(): object
            {
                return new class {
                    public function getForm(): object
                    {
                        throw new \TypeError('Powermail\'s Page::getForm() without a form');
                    }
                };
            }
        };

        self::assertSame('powermail_field_description_phone', DescribedByViewHelper::descriptionId($field));
        $viewHelper = new DescriptionIdViewHelper();
        $viewHelper->setArguments(['field' => $field]);
        self::assertSame('powermail_field_description_phone', $viewHelper->render());
        self::assertNull(DescribedByViewHelper::descriptionId(new \stdClass()));
    }

    private function powermailField(int $formUid, string $marker, string $description): object
    {
        $form = new class ($formUid) {
            public function __construct(private readonly int $uid) {}

            public function getUid(): int
            {
                return $this->uid;
            }
        };
        $page = new class ($form) {
            public function __construct(private readonly object $form) {}

            public function getForm(): object
            {
                return $this->form;
            }
        };

        return new class ($marker, $description, $page) {
            public function __construct(private readonly string $marker, private readonly string $description, private readonly object $page) {}

            public function getMarker(): string
            {
                return $this->marker;
            }

            public function getDescription(): string
            {
                return $this->description;
            }

            public function getPage(): object
            {
                return $this->page;
            }
        };
    }

    /**
     * @param array<string, mixed> $attributes
     * @return array<string, mixed>
     */
    private function describedBy(object $field, array $attributes): array
    {
        $viewHelper = new DescribedByViewHelper();
        $viewHelper->setArguments(['field' => $field]);
        $viewHelper->setRenderChildrenClosure(static fn(): array => $attributes);

        return $viewHelper->render();
    }

    /**
     * Renders Partials/Form/FieldDescription.html with standalone Fluid. The
     * partial uses Fluid's own f:if and the real Desiderio components, with
     * the EXT:desiderio path resolved locally without a TYPO3 bootstrap.
     */
    private function renderDescription(object $field): string
    {
        $source = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/Powermail/Partials/Form/FieldDescription.html');
        $source = str_replace([
            'xmlns:f="http://typo3.org/ns/TYPO3/CMS/Fluid/ViewHelpers"',
            'xmlns:d="http://typo3.org/ns/Webconsulting/Desiderio/Components/ComponentCollection"',
        ], '', $source);
        $view = new TemplateView();
        $view->getRenderingContext()->getViewHelperResolver()->addNamespace('d', new class extends AbstractComponentCollection {
            public function getTemplatePaths(): TemplatePaths
            {
                $paths = new TemplatePaths();
                $paths->setTemplateRootPaths([__DIR__ . '/../../Resources/Private/Components/']);
                return $paths;
            }
        });
        $view->getRenderingContext()->getTemplatePaths()->setTemplateSource($source);
        $view->assign('field', $field);

        return trim((string)$view->render());
    }

    /**
     * Powermail 14.3: request tokens (off by default) need the token on the
     * forms that submit, and a kept upload must not be overridden by the
     * submitted value after a failed validation.
     */
    public function testTemplatesCarryWhatPowermail143Added(): void
    {
        $root = __DIR__ . '/../../Resources/Private/Extensions/Powermail/';
        $form = (string)file_get_contents($root . 'Templates/Form/Form.html');
        $confirmation = (string)file_get_contents($root . 'Templates/Form/Confirmation.html');

        self::assertSame(1, substr_count($form, 'requestToken="{requestToken}"'));
        self::assertSame(1, preg_match('/<f:form\s+action="create"[^>]*requestToken="\{requestToken\}"/s', $confirmation), 'The form that creates the mail needs the token.');
        self::assertSame(1, substr_count($confirmation, 'requestToken="{requestToken}"'), 'The form that goes back to editing does not submit a mail.');
        self::assertStringContainsString(
            '<f:form.hidden property="{field.marker}." value="{file}" respectSubmittedDataValue="false" />',
            (string)file_get_contents($root . 'Partials/Form/Field/File.html')
        );
    }

    public function testPowermailTemplatesDeclareDesiderioComponentNamespaceWhenUsingDViewHelpers(): void
    {
        $componentNamespace = 'xmlns:d="http://typo3.org/ns/Webconsulting/Desiderio/Components/ComponentCollection"';
        $root = __DIR__ . '/../../Resources/Private/Extensions/Powermail';
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $fileInfo) {
            if (!$fileInfo instanceof \SplFileInfo || $fileInfo->getExtension() !== 'html') {
                continue;
            }

            $path = $fileInfo->getPathname();
            $content = (string)file_get_contents($path);
            if (!str_contains($content, '<d:')) {
                continue;
            }

            self::assertStringContainsString(
                $componentNamespace,
                $content,
                $path . ' uses d: components but does not declare the Desiderio component namespace'
            );
        }
    }

    public function testPowermailTranslationsAreXliff20InEnglishAndGerman(): void
    {
        foreach (['powermail.xlf', 'de.powermail.xlf'] as $file) {
            $path = __DIR__ . '/../../Resources/Private/Language/' . $file;
            self::assertFileExists($path);
            $xml = simplexml_load_file($path);
            self::assertNotFalse($xml);
            self::assertSame('2.0', (string)$xml['version']);
            self::assertStringContainsString('powermail.form.requiredHint', (string)file_get_contents($path));
            self::assertStringContainsString('powermail.validation.required', (string)file_get_contents($path));
            self::assertStringContainsString('plural,', (string)file_get_contents($path));
        }
    }

    public function testPowermailDemoSeederDefinesSixStandardFormsWithFriendlyCaptcha(): void
    {
        $seeder = new PowermailDemoSeeder(
            self::createStub(ConnectionPool::class),
            new DatabaseSchemaHelper(self::createStub(ConnectionPool::class)),
            new FlexFormTools(new NoopEventDispatcher(), new TcaMigration(), new TcaPreparation()),
        );
        $forms = $seeder->getDemoForms();

        self::assertCount(6, $forms);
        self::assertSame(['contact', 'newsletter', 'callback', 'appointment', 'support', 'project'], array_column($forms, 'slug'));
        self::assertFalse($forms[0]['moresteps']);
        self::assertFalse($forms[2]['moresteps']);
        self::assertTrue($forms[3]['moresteps']);
        self::assertIsArray($forms[4]['pages']);
        self::assertCount(2, $forms[4]['pages']);
        // The project request wizard exercises the full multi-step range.
        self::assertTrue($forms[5]['moresteps']);
        self::assertCount(4, $forms[5]['pages']);

        $captchaFields = 0;
        foreach ($forms as $form) {
            foreach ($form['pages'] as $page) {
                foreach ($page['fields'] as $field) {
                    if ($field['type'] === 'friendlycaptcha') {
                        $captchaFields++;
                    }
                }
            }
        }
        self::assertSame(6, $captchaFields);
        self::assertSame($forms, PowermailDemoFormDefinitions::demoForms());

        $definitionsSource = (string)file_get_contents(__DIR__ . '/../../Classes/Data/PowermailDemoFormDefinitions.php');
        self::assertStringContainsString("'slug' => 'support'", $definitionsSource);
        self::assertStringContainsString("'friendlycaptcha'", $definitionsSource);
        self::assertStringContainsString("['Please select', 'Bitte auswählen', '']", $definitionsSource);

        $source = (string)file_get_contents(__DIR__ . '/../../Classes/Command/PowermailDemoSeeder.php');
        self::assertStringContainsString('office@webconsulting.at', $source);
        self::assertStringContainsString('Each page below holds one Powermail form', $source);
        // The lab page lists these forms and those of other extensions (webcon_jev
        // adds five), so its copy names no count that another seeder can make wrong.
        self::assertDoesNotMatchRegularExpression('/\b(six|sechs)\b/i', $source);
        self::assertStringContainsString("'/extensions/powermail/forms/' . \$form['slug'] . '/thank-you'", $source);
        self::assertStringContainsString("'nav_hide' => (int)\$navHide", $source);
        self::assertStringContainsString("'header_layout' => 100", $source);
        self::assertStringContainsString("'mandatory_text' => \$field['mandatory'] ? (", $source);
        self::assertStringNotContainsString('$introUid = $this->insertTextContent', $source);
        // Hidden until rewritten: only the English and German pages the seeder writes again.
        self::assertStringContainsString('$this->hidePages($this->findOwnedChildPageUids([0, $germanLanguageUid]), $now, $pageColumns);', $source);
        // German content on the lab page belongs to the default-language page; content attached
        // to the page's translation record never renders, so /de/ showed the English overview.
        self::assertDoesNotMatchRegularExpression('/insertTextContent\(\s*\$rootTranslationUid/', $source);
        // The same holds for the form and thank-you pages: /de/ showed their English text.
        self::assertDoesNotMatchRegularExpression('/insert(TextContent|PowermailPluginContent)\(\s*\$\w*TranslationUid/', $source);
        self::assertStringContainsString('Powermail-Vorlagen von Desiderio', $source);
    }

    /**
     * The former Resources/Public/Css/components.css; since 4.1.0 its source
     * lives in the manifest of Resources/Public/Css/desiderio.css.
     */
    private static function componentsCss(): string
    {
        $files = glob(__DIR__ . '/../../Resources/Private/Css/desiderio/components-*.css');
        self::assertIsArray($files);
        self::assertNotSame([], $files);
        return implode("\n", array_map(static fn(string $file): string => (string)file_get_contents($file), $files));
    }

}
