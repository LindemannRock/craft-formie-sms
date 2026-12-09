<?php
/**
 * Formie SMS translation file (Swedish)
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025 LindemannRock
 */

return [
    // Plugin meta
    'Formie SMS' => 'Formie SMS',
    'Send SMS notifications via SMS Manager on form submission.' => 'Skicka SMS-meddelanden via SMS Manager när formulär skickas in.',
    'Configure SMS providers and connect Formie submission notifications from the plugin settings area.' => 'Konfigurera SMS-leverantörer och anslut Formie-inlämningsmeddelanden från pluginens inställningsområde.',
    'Open Formie SMS' => 'Öppna Formie SMS',

    // Controller messages
    'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.' => 'Inget avsändar-ID har konfigurerats för den här integrationen. Välj en avsändare i integrationsinställningarna eller konfigurera en standardavsändare i SMS Manager och välj sedan «Använd standardavsändaren i SMS Manager».',
    'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.' => 'SMS Manager har spärrat sändning för detta konto eller denna transport. Återstående mottagare har inte behandlats. Kontrollera SMS Manager innan du försöker igen.',
    'Failed to send SMS to {recipient}' => 'Det gick inte att skicka SMS till {recipient}',
    'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.' => 'Inga giltiga mottagare efter rendering — SMS skickades inte. Kontrollera integrationens mall för «Mottagare» och inlämningsdata.',
    'SMS Manager plugin is not installed.' => 'Plugin-programmet SMS Manager är inte installerat.',

    // Settings: General
    'General Settings' => 'Allmänna inställningar',

    // Settings: Integration Information
    'Configure your SMS providers and sender IDs in SMS Manager, then use this integration in your Formie forms.' => 'Konfigurera dina SMS-leverantörer och avsändar-ID:n i SMS Manager och använd sedan den här integrationen i dina Formie-formulär.',
    'SMS Manager Integration' => 'SMS Manager-integration',
    'This plugin integrates with {link} to send SMS notifications when forms are submitted.' => 'Det här plugin-programmet integreras med {link} för att skicka SMS-meddelanden när formulär skickas in.',

    // Integration: Plugin settings
    'SMS Manager' => 'SMS Manager',
    'This integration uses SMS Manager to send SMS messages. Configure providers and sender IDs in the {link} settings.' => 'Den här integrationen använder SMS Manager för att skicka SMS-meddelanden. Konfigurera leverantörer och avsändar-ID:n i inställningarna för {link}.',

    // Integration: Form settings
    '[Dev]' => '[Dev]',
    'Use SMS Manager default (currently: {sender})' => 'Använd standardavsändaren i SMS Manager (för närvarande: {sender})',
    'Senders are grouped by their provider. Pick "Use SMS Manager default" to follow whatever is configured plugin-wide; pick a specific sender to pin this form to that sender regardless of future default changes.' => 'Avsändarna är grupperade efter leverantör. Välj «Använd standardavsändaren i SMS Manager» för att använda inställningen som gäller för hela plugin-programmet. Välj en viss avsändare om formuläret ska fortsätta använda den även när standardavsändaren ändras.',
    'Use a comma-separated list for multiple recipients. Prefer the {phone} variable over {phoneNumber} — it produces a full international (E.164) number that works with all SMS providers.' => 'Använd en kommaseparerad lista för flera mottagare. Använd helst variabeln {phone} i stället för {phoneNumber}. Den ger ett fullständigt internationellt nummer i E.164-format som fungerar med alla SMS-leverantörer.',
    'SMS Manager has paused sending until {time}.' => 'SMS Manager har pausat sändning till {time}.',
    'SMS sending is paused until this hold is released in SMS Manager.' => 'SMS-sändning är pausad tills denna spärr hävs i SMS Manager.',
    'Hold status is unavailable here. Check SMS Manager.' => 'Spärrstatus är inte tillgänglig här. Kontrollera SMS Manager.',
    'Affected submissions will not send automatically later. Reload this page to refresh the status.' => 'Berörda inskickningar skickas inte automatiskt senare. Ladda om sidan för att uppdatera statusen.',
    'Any Language' => 'Valfritt språk',
    'Language Filter' => 'Språkfilter',
    'Message' => 'Meddelande',
    'Only send SMS when the form is submitted from a specific language site.' => 'Skicka SMS endast när formuläret skickas in från en webbplats med ett specifikt språk.',
    'Recipient(s)' => 'Mottagare',
    'Sender ID' => 'Avsändar-ID',
    'The SMS message content. Use form field variables to personalize.' => 'Innehållet i SMS-meddelandet. Använd formulärfältsvariabler för att anpassa.',
    'Use a comma-separated list for multiple recipients.' => 'Använd en kommaseparerad lista för flera mottagare.',
];
