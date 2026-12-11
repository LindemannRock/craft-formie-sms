<?php
/**
 * Formie SMS plugin for Craft CMS 5.x
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2026 LindemannRock
 */

namespace lindemannrock\formiesms\integrations\miscellaneous;

use Craft;
use craft\helpers\Json;
use craft\web\View;
use League\HTMLToMarkdown\HtmlConverter;
use lindemannrock\base\helpers\DateFormatHelper;
use lindemannrock\base\helpers\PluginHelper;
use lindemannrock\smsmanager\helpers\SmsPrivacyHelper;
use lindemannrock\smsmanager\SmsManager;
use verbb\formie\attributes\FormIntegrationSetting;
use verbb\formie\base\FormInterface;
use verbb\formie\base\Integration;
use verbb\formie\base\Miscellaneous;
use verbb\formie\elements\Submission;
use verbb\formie\fields\coercion\PhoneValueCoercer;
use verbb\formie\Formie;
use verbb\formie\helpers\RichTextHelper;
use verbb\formie\helpers\Variables;
use verbb\formie\models\IntegrationResult;

/**
 * SMS Integration for Formie
 *
 * Sends SMS notifications via SMS Manager on form submission.
 *
 * @author    LindemannRock
 * @package   FormieSms
 * @since     3.0.0
 */
class Sms extends Miscellaneous
{
    /**
     * @var string|null The sender ID handle from SMS Manager.
     *
     * Empty string (`''`) is the "Use SMS Manager default" sentinel — the
     * actual sender is resolved at dispatch time via
     * `SmsManager::$plugin->senderIds->getDefaultSenderId()`. `null` means
     * no handle has been saved yet (typically a legacy form saved before
     * 3.10.0 — `resolveSenderIdHandle()` falls back to the deprecated
     * `senderIdId` field in that case).
     *
     * @since 3.10.0
     */
    #[FormIntegrationSetting]
    public ?string $senderIdHandle = null;

    /**
     * @var int|null Legacy provider ID.
     *
     * Ignored at dispatch — the provider is derived from the sender's
     * `providerHandle` inside SMS Manager's `sendWithHandleDetails()`. Kept for
     * back-compat reads on forms saved before 3.10.0. Will be removed in
     * a future release once both prod test installs have migrated via the
     * `formie-sms/migrate/integration-handles` console command.
     *
     * @deprecated 3.10.0
     */
    #[FormIntegrationSetting]
    public ?int $providerId = null;

    /**
     * @var int|null Legacy sender ID.
     *
     * Used as a fallback by `resolveSenderIdHandle()` when
     * `senderIdHandle` is null (pre-3.10.0 forms). Will be removed once
     * all installs have migrated.
     *
     * @deprecated 3.10.0
     */
    #[FormIntegrationSetting]
    public ?int $senderIdId = null;

    /**
     * @var string|null The recipient phone number(s)
     */
    #[FormIntegrationSetting]
    public ?string $recipients = null;

    /**
     * @var string|null The message content
     */
    #[FormIntegrationSetting]
    public ?string $message = null;

    /**
     * @var string The language filter (site language code or 'any')
     */
    #[FormIntegrationSetting]
    public string $language = 'any';

    /**
     * @inheritdoc
     */
    public static function displayName(): string
    {
        return PluginHelper::getPluginName('sms-manager', Craft::t('formie-sms', 'SMS Manager'));
    }

    /**
     * @inheritdoc
     */
    public static function supportsConnection(): bool
    {
        return false;
    }

    /**
     * @inheritdoc
     */
    public function getDescription(): string
    {
        return Craft::t('formie-sms', 'Send SMS notifications via SMS Manager on form submission.');
    }

    /**
     * @inheritdoc
     */
    public function getIconUrl(): string
    {
        return Craft::$app->getAssetManager()->getPublishedUrl('@lindemannrock/formiesms/web/assets/sms-icon.svg', true) ?: '';
    }

    /**
     * @inheritdoc
     */
    public function getSettingsHtml(): ?string
    {
        return Craft::$app->getView()->renderTemplate('formie-sms/integrations/miscellaneous/sms/_plugin-settings', [
            'integration' => $this,
        ]);
    }

    /**
     * @inheritdoc
     */
    protected function defineFormSettingsSchema(FormInterface $form): array
    {
        $options = $this->buildSenderIdOptions();
        $schema = Craft::$app->getView()->renderTemplate('formie-sms/integrations/miscellaneous/sms/_form-settings', [
            'senderIdOptions' => $options,
            'senderHoldNotices' => $this->buildSenderHoldNotices($options),
            'languages' => $this->getLanguageOptions(),
            'variableConfig' => [
                'usage' => 'text',
                'groups' => [Variables::STATIC_FIELDS, Variables::STATIC_FORM, Variables::STATIC_GENERAL, Variables::STATIC_SITE],
            ],
            'initialSenderIdHandle' => $this->resolveInitialSenderIdHandle($form->getSettings()->integrations[$this->handle] ?? []),
        ], View::TEMPLATE_MODE_CP);

        return array_merge(parent::defineFormSettingsSchema($form), Json::decode($schema));
    }

    /**
     * Read a safe page-load snapshot; SMS Manager still owns admission at send time.
     * Providers without readable hold status receive an informational fallback.
     */
    private function buildSenderHoldNotices(array $options): array
    {
        $notices = [];
        if (!$this->isSmsManagerInstalled()) {
            return $notices;
        }
        $plugin = SmsManager::$plugin;
        $transport = $plugin->has('transport') ? $plugin->get('transport') : null;
        $groups = array_map(static fn(array $option): array => $option['options'] ?? [$option], $options);
        foreach (array_merge(...$groups) as $option) {
            if (!array_key_exists('value', $option)) {
                continue;
            }
            $handle = (string)$option['value'];
            $notice = [
                'message' => Craft::t('formie-sms', 'Hold status is unavailable here. Check SMS Manager.'),
                'blocked' => false,
            ];
            try {
                $sender = $handle === '' ? $plugin->senderIds->getDefaultSenderId() : $plugin->senderIds->getSenderIdByHandle($handle);
                $provider = $sender?->providerHandle ? $plugin->providers->getProviderByHandle($sender->providerHandle) : null;
                if ($sender && $provider && $transport && method_exists($transport, 'status')) {
                    $instance = $plugin->providers->createProviderByType($provider->type);
                    if ($instance && method_exists($instance, 'getTransportContext')) {
                        $settings = $provider->getSettingsArray();
                        $settings['isDev'] = $plugin->senderIds->isDevelopmentSender($sender);
                        // The provider resolves development fallback and account identity.
                        $context = $instance->getTransportContext($settings);
                        $status = $transport->status($context);
                        if ($status['available']) {
                            $holds = array_filter($status['holds'], static fn(array $hold): bool => $hold['active'] && ($hold['scope'] === 'transport' || $hold['lane'] === $context->activeLane));
                            if ($holds === []) {
                                continue;
                            }
                            $recovery = null;
                            foreach ($holds as $hold) {
                                if ($hold['recoveryAt'] === null) {
                                    $recovery = null;
                                    break;
                                }
                                if ($recovery === null || $hold['recoveryAt'] > $recovery) {
                                    $recovery = $hold['recoveryAt'];
                                }
                            }
                            $notice = [
                                'message' => $recovery === null
                                    ? Craft::t('formie-sms', 'SMS sending is paused until this hold is released in SMS Manager.')
                                    : Craft::t('formie-sms', 'SMS Manager has paused sending until {time}.', ['time' => DateFormatHelper::formatDatetime($recovery)]),
                                'blocked' => true,
                            ];
                        }
                    }
                }
            } catch (\Throwable) {
                // Do not expose settings, credentials, guard tokens or exception details.
            }
            $notices[$handle] = $notice;
        }
        return $notices;
    }

    /**
     * Resolve the initial sender ID handle for the form-settings dropdown.
     *
     * Reads the new `senderIdHandle` field first (3.10+), falls back to the
     * legacy `senderIdId` int (pre-3.10) — looking up that record so we can
     * pre-select the handle that corresponds to it. Returns empty string
     * when no value is saved.
     *
     * @param array<string, mixed> $savedIntegration
     */
    private function resolveInitialSenderIdHandle(array $savedIntegration): string
    {
        $savedHandle = $savedIntegration['senderIdHandle'] ?? null;
        if ($savedHandle !== null) {
            return (string) $savedHandle;
        }

        $legacyId = $savedIntegration['senderIdId'] ?? null;
        if (!empty($legacyId) && $this->isSmsManagerInstalled()) {
            $record = SmsManager::$plugin->senderIds->getSenderIdById((int) $legacyId);
            if ($record && $record->handle) {
                return (string) $record->handle;
            }
        }

        return '';
    }

    /**
     * Group enabled senders by provider for the Formie builder.
     *
     * @return list<array{label: string, value: string}|array{group: string, options: list<array{label: string, value: string}>}>
     */
    private function buildSenderIdOptions(): array
    {
        $options = [];

        if (!$this->isSmsManagerInstalled()) {
            return $options;
        }

        // First option: "Use SMS Manager default" sentinel, when a default
        // is actually configured. Empty value matches `senderIdHandle`'s
        // empty-string convention that `resolveSenderIdHandle()` reads as
        // "follow whatever sms-manager has at dispatch time."
        $defaultSender = SmsManager::$plugin->senderIds->getDefaultSenderId();
        if ($defaultSender) {
            $defaultLabel = (string) $defaultSender->name;
            if ($defaultSender->isDev) {
                $defaultLabel .= ' ' . Craft::t('formie-sms', '[Dev]');
            }
            $options[] = [
                'value' => '',
                'label' => Craft::t('formie-sms', 'Use SMS Manager default (currently: {sender})', [
                    'sender' => $defaultLabel,
                ]),
            ];
        }

        // Group enabled senders by provider. We walk providers in their
        // configured display order so the optgroup order in the dropdown
        // is stable + predictable across renders.
        $providers = SmsManager::$plugin->providers->getAllProviders(true);
        $allSenders = SmsManager::$plugin->senderIds->getAllSenderIds(true);

        $sendersByProvider = [];
        foreach ($allSenders as $sender) {
            if (!$sender->enabled || !$sender->handle || !$sender->providerHandle) {
                continue;
            }
            $sendersByProvider[$sender->providerHandle][] = $sender;
        }

        foreach ($providers as $provider) {
            if (!$provider->enabled || !$provider->handle) {
                continue;
            }
            $providerSenders = $sendersByProvider[$provider->handle] ?? [];
            if ($providerSenders === []) {
                continue;
            }

            $senderOptions = [];
            foreach ($providerSenders as $sender) {
                $label = (string) $sender->name;
                if ($sender->isDev) {
                    // Matches the `[Dev]` suffix convention from the SMS
                    // Manager Test SMS page so dev-mode senders are
                    // identifiable at a glance.
                    $label .= ' ' . Craft::t('formie-sms', '[Dev]');
                }
                $senderOptions[] = [
                    'value' => (string) $sender->handle,
                    'label' => $label,
                ];
            }
            $options[] = ['group' => (string) $provider->name, 'options' => $senderOptions];
        }

        return $options;
    }

    /**
     * @inheritdoc
     */
    public function defineRules(): array
    {
        $rules = parent::defineRules();

        // Validate the following when saving form settings. `senderIdHandle` is
        // intentionally not required — empty string is the "Use SMS Manager
        // default" sentinel and `sendPayload()`'s `resolveSenderIdHandle()`
        // helper resolves it at dispatch time (failing loudly if no default
        // is configured). The legacy `providerId` / `senderIdId` fields are
        // not validated either; they're read-only compat for pre-3.10 forms.
        $rules[] = [
            [
                'recipients',
                'message',
            ],
            'required',
            'on' => [Integration::SCENARIO_FORM],
            'when' => function($integration) {
                /** @var Integration $integration */
                return $integration->getEnabled();
            },
        ];

        return $rules;
    }

    /**
     * @inheritdoc
     */
    protected function executePayload(Submission $submission): IntegrationResult
    {
        $this->beginPayloadDelivery($submission);

        // Check if SMS Manager is installed
        if (!$this->isSmsManagerInstalled()) {
            Integration::error($this, Craft::t('formie-sms', 'SMS Manager plugin is not installed.'));
            return $this->resultForPayload(false);
        }

        // Get the submission's site language
        $originLanguage = $submission->getSite()->getLocale()->getLanguageID();

        // Check language filter
        if ($this->language !== 'any' && $originLanguage !== $this->language) {
            Craft::warning(
                "Skipping SMS as form submission was from a different language: '{$originLanguage}' (expected: '{$this->language}')",
                __METHOD__
            );
            return IntegrationResult::skipped('language_filter');
        }

        // Render the full recipients template first (RichTextHelper handles
        // Formie's rich-text JSON storage + variable tag substitution),
        // then split the rendered plain text on commas. Splitting the raw
        // JSON before rendering — which 3.9.0 briefly did for security —
        // fragments the JSON structure and breaks every code path that
        // expects intact rich-text JSON downstream. The per-token phone
        // regex below catches any tokens that don't look like E.164
        // phones, which preserves the security intent of the 3.9.0
        // change (a submitter-controlled variable that smuggles a comma
        // gets split into pieces that each fail the strict phone regex).
        $recipientsRaw = trim($this->renderMessage((string)$this->recipients, $submission));

        $recipients = [];
        foreach (explode(',', $recipientsRaw) as $token) {
            $token = trim($token);
            if ($token === '') {
                continue;
            }
            // Normalize via Formie's own libphonenumber-backed helper:
            // `{field:phone}` (the PhoneModel object) renders as INTERNATIONAL
            // format with spaces (`+965 6063 2020`) when the field has
            // country-code enabled, which our strict E.164 regex rejects.
            // `toPhoneString()` re-parses and re-formats as E.164 (no spaces).
            // No-op for already-clean inputs like `97255330` or `+96597255330`.
            $token = PhoneValueCoercer::toPhoneString($token);
            if (!preg_match('/^\+?[0-9]{6,15}$/', $token)) {
                Craft::warning('Skipping invalid SMS recipient (reference: ' . SmsPrivacyHelper::recipientReference($token) . ')', __METHOD__);
                continue;
            }
            $recipients[] = $token;
        }

        if ($recipients === []) {
            Integration::error($this, Craft::t('formie-sms', 'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.'));
            return $this->resultForPayload(false);
        }

        // Resolve which sender ID handle this integration should use. Handle
        // empty string ('') resolves to SMS Manager's current default at
        // dispatch time; null falls through the legacy senderIdId compat
        // shim for pre-3.10 forms.
        $senderIdHandle = $this->resolveSenderIdHandle();

        if ($senderIdHandle === null) {
            Integration::error($this, Craft::t('formie-sms', 'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.'));
            return $this->resultForPayload(false);
        }

        // Parse message
        $message = $this->renderMessage($this->message, $submission);

        // Route through SMS Manager's handle-based send so config-only
        // senders work the same as DB-backed ones, and so a misconfigured
        // SMS Manager default surfaces as an explicit failure rather than
        // a silent substitution (sms-manager audit 8.2).
        $allSent = true;
        $outcomeUnknown = false;
        $occurrences = [];
        foreach ($recipients as $recipient) {
            // Preserve intentionally repeated numbers and tolerate a reordered list on retry.
            $occurrence = $occurrences[$recipient] = ($occurrences[$recipient] ?? 0) + 1;
            try {
                $result = $this->sendRecipient($submission, $recipient, $occurrence, $message, $senderIdHandle, $originLanguage);

                if (!$result->isSuccessful()) {
                    $allSent = false;
                    $outcomeUnknown = $outcomeUnknown || in_array($result->code, ['sms_outcome_unknown', 'transport-uncertain'], true);
                    if (in_array($result->code, ['sms_hold', 'transport-uncertain'], true)) {
                        Integration::error($this, Craft::t('formie-sms', 'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.'));
                        break;
                    }
                    if ($result->code === 'sms_outcome_unknown') {
                        Craft::warning('SMS handoff outcome unknown for Formie attempt ' . $this->getDeliveryAttemptUid(), __METHOD__);
                        continue;
                    }
                    $recipient = SmsPrivacyHelper::recipientReference($recipient);
                    Integration::error($this, Craft::t('formie-sms', 'Failed to send SMS to {recipient}', [
                        'recipient' => $recipient,
                    ]));
                }
            } catch (\Throwable $e) {
                $allSent = false;
                $exception = $e instanceof \Exception ? $e : new \Exception($e->getMessage(), (int) $e->getCode(), $e);
                Integration::apiError($this, $exception);
            }
        }

        return $outcomeUnknown && $this->getDeliveryAttemptUid() !== null
            ? IntegrationResult::failed('sms_outcome_unknown')
            : $this->resultForPayload($allSent);
    }

    private function sendRecipient(Submission $submission, string $recipient, int $occurrence, string $message, string $sender, string $language): IntegrationResult
    {
        $send = static function() use ($submission, $recipient, $message, $sender, $language): IntegrationResult {
            $result = SmsManager::$plugin->sms->sendWithHandleDetails($recipient, $message, $sender, $language, 'formie-sms', $submission->id, $submission->siteId);

            if ($result['success']) {
                return IntegrationResult::succeeded();
            }
            if (($result['failureCode'] ?? null) === 'transport-uncertain') {
                return IntegrationResult::failed('transport-uncertain');
            }

            return IntegrationResult::failed(in_array($result['failureScope'], ['account', 'transport'], true) ? 'sms_hold' : 'sms_failed');
        };

        $parent = $this->getDeliveryAttemptUid();
        $context = $this->getDeliveryExecutionContext();
        if ($parent === null || $context === null) {
            return $send();
        }

        // Formie's runner holds the binding mutex for the entire recipient loop.
        // Its child step is unique to the recipient occurrence in this execution.
        $attempts = Formie::$plugin->getDeliveryAttempts();
        $reference = SmsPrivacyHelper::recipientReference($recipient);
        if ($reference === '[redacted]') {
            throw new \RuntimeException('Unable to identify SMS recipient for delivery.');
        }
        $uid = $attempts->prepare($context, "sms:$reference:$occurrence", [], $parent);
        $row = $attempts->get($uid);
        if ($row['status'] === 'sending') {
            $unknown = IntegrationResult::failed('sms_outcome_unknown');
            $attempts->completeDirect($uid, $unknown);
            return $unknown;
        }
        if ($row['result']) {
            $previous = IntegrationResult::fromStorage(Json::decode($row['result']));
            if (in_array($previous->code, ['sms_outcome_unknown', 'transport-uncertain'], true)) {
                return IntegrationResult::failed('sms_outcome_unknown');
            }
        }

        // execute() persists sending before the call and reuses a confirmed success.
        return $attempts->execute($uid, function() use ($send): IntegrationResult {
            try {
                return $send();
            } catch (\Throwable $error) {
                $exception = $error instanceof \Exception ? $error : new \Exception($error->getMessage(), (int)$error->getCode(), $error);
                Integration::apiError($this, $exception, false);
                return IntegrationResult::failed('sms_outcome_unknown');
            }
        });
    }

    /**
     * Resolve the sender ID handle this integration should send under.
     *
     * Priority chain:
     *  1. `$senderIdHandle` set to a non-empty string → use it directly
     *     (the form is pinned to a specific sender).
     *  2. Legacy compat: `$senderIdId` set (pre-3.10 forms) → look up the
     *     record and use its handle. Pre-3.10 forms hadn't yet adopted
     *     `senderIdHandle`, so `senderIdId` is the only signal of intent.
     *  3. Neither set, OR `senderIdHandle === ''` (the "Use SMS Manager
     *     default" sentinel from the dropdown's first option) → resolve
     *     SMS Manager's current default at dispatch time. Returns the
     *     default's handle on success, or `null` if no default is
     *     configured / the configured default doesn't resolve (sms-manager
     *     8.2 fail-loud behaviour — caller surfaces an error).
     *
     * `null` and `""` get collapsed into "use default" because Formie/Yii
     * serialise the nullable `?string` property as `null` in JSON whether
     * the admin picked the empty-value sentinel or simply never made a
     * choice — both states mean "follow whatever sms-manager has".
     *
     * @return string|null The handle to dispatch under, or null on failure.
     */
    protected function resolveSenderIdHandle(): ?string
    {
        // Priority 1: explicit non-empty handle stored on this integration.
        if ($this->senderIdHandle !== null && $this->senderIdHandle !== '') {
            return $this->senderIdHandle;
        }

        // Priority 2: legacy int field on pre-3.10 forms — resolve to handle.
        if ($this->senderIdId !== null) {
            $record = SmsManager::$plugin->senderIds->getSenderIdById($this->senderIdId);
            return $record?->handle;
        }

        // Priority 3: no specific handle saved → "Use SMS Manager default"
        // sentinel. Resolve SMS Manager's current default at dispatch time.
        $default = SmsManager::$plugin->senderIds->getDefaultSenderId();
        return $default?->handle;
    }

    /**
     * Check if SMS Manager plugin is installed and enabled
     */
    private function isSmsManagerInstalled(): bool
    {
        return PluginHelper::isPluginInstalled('sms-manager')
            && PluginHelper::isPluginEnabled('sms-manager');
    }

    /**
     * Render a message template with submission data
     */
    protected function renderMessage(string $template, Submission $submission): string
    {
        $html = RichTextHelper::getHtmlContent($template, $submission);
        $converter = new HtmlConverter(['strip_tags' => true]);

        return $converter->convert($html);
    }

    /**
     * Get language options from Craft sites
     */
    private function getLanguageOptions(): array
    {
        $options = [
            [
                'value' => 'any',
                'label' => Craft::t('formie-sms', 'Any Language'),
            ],
        ];

        $seenLanguages = [];
        foreach (Craft::$app->getSites()->getAllSites() as $site) {
            $langCode = explode('-', $site->language)[0];
            if (!in_array($langCode, $seenLanguages, true)) {
                $seenLanguages[] = $langCode;
                $options[] = [
                    'value' => $langCode,
                    'label' => $site->language . ' (' . $site->name . ')',
                ];
            }
        }

        return $options;
    }
}
