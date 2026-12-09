<?php
/**
 * Formie SMS translation file (English)
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025 LindemannRock
 */

return [
    // Plugin meta
    'Formie SMS' => 'Formie SMS',
    'Send SMS notifications via SMS Manager on form submission.' => 'Send SMS notifications via SMS Manager on form submission.',
    'Configure SMS providers and connect Formie submission notifications from the plugin settings area.' => 'Configure SMS providers and connect Formie submission notifications from the plugin settings area.',
    'Open Formie SMS' => 'Open Formie SMS',

    // Controller messages
    'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.' => 'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.',
    'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.' => 'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.',
    'Failed to send SMS to {recipient}' => 'Failed to send SMS to {recipient}',
    'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.' => 'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.',
    'SMS Manager plugin is not installed.' => 'SMS Manager plugin is not installed.',

    // Settings: General
    'General Settings' => 'General Settings',

    // Settings: Integration Information
    'Configure your SMS providers and sender IDs in SMS Manager, then use this integration in your Formie forms.' => 'Configure your SMS providers and sender IDs in SMS Manager, then use this integration in your Formie forms.',
    'SMS Manager Integration' => 'SMS Manager Integration',
    'This plugin integrates with {link} to send SMS notifications when forms are submitted.' => 'This plugin integrates with {link} to send SMS notifications when forms are submitted.',

    // Integration: Plugin settings
    'SMS Manager' => 'SMS Manager',
    'This integration uses SMS Manager to send SMS messages. Configure providers and sender IDs in the {link} settings.' => 'This integration uses SMS Manager to send SMS messages. Configure providers and sender IDs in the {link} settings.',

    // Integration: Form settings
    '[Dev]' => '[Dev]',
    'Use SMS Manager default (currently: {sender})' => 'Use SMS Manager default (currently: {sender})',
    'Senders are grouped by their provider. Pick "Use SMS Manager default" to follow whatever is configured plugin-wide; pick a specific sender to pin this form to that sender regardless of future default changes.' => 'Senders are grouped by their provider. Pick "Use SMS Manager default" to follow whatever is configured plugin-wide; pick a specific sender to pin this form to that sender regardless of future default changes.',
    'Use a comma-separated list for multiple recipients. Prefer the {phone} variable over {phoneNumber} — it produces a full international (E.164) number that works with all SMS providers.' => 'Use a comma-separated list for multiple recipients. Prefer the {phone} variable over {phoneNumber} — it produces a full international (E.164) number that works with all SMS providers.',
    'SMS Manager has paused sending until {time}.' => 'SMS Manager has paused sending until {time}.',
    'SMS sending is paused until this hold is released in SMS Manager.' => 'SMS sending is paused until this hold is released in SMS Manager.',
    'Hold status is unavailable here. Check SMS Manager.' => 'Hold status is unavailable here. Check SMS Manager.',
    'Affected submissions will not send automatically later. Reload this page to refresh the status.' => 'Affected submissions will not send automatically later. Reload this page to refresh the status.',
    'Any Language' => 'Any Language',
    'Language Filter' => 'Language Filter',
    'Message' => 'Message',
    'Only send SMS when the form is submitted from a specific language site.' => 'Only send SMS when the form is submitted from a specific language site.',
    'Recipient(s)' => 'Recipient(s)',
    'Sender ID' => 'Sender ID',
    'The SMS message content. Use form field variables to personalize.' => 'The SMS message content. Use form field variables to personalize.',
    'Use a comma-separated list for multiple recipients.' => 'Use a comma-separated list for multiple recipients.',
];
