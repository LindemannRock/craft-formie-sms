<?php
/**
 * Formie SMS translation file (Dutch)
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025 LindemannRock
 */

return [
    // Plugin meta
    'Formie SMS' => 'Formie SMS',
    'Send SMS notifications via SMS Manager on form submission.' => 'Verstuur SMS-meldingen via SMS Manager bij het indienen van formulieren.',
    'Configure SMS providers and connect Formie submission notifications from the plugin settings area.' => 'Configureer SMS-providers en koppel Formie-inzendingsmeldingen vanuit het instellingengebied van de plugin.',
    'Open Formie SMS' => 'Formie SMS openen',

    // Controller messages
    'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.' => 'Er is geen afzender-ID ingesteld voor deze integratie. Kies een afzender in de integratie-instellingen of stel een standaardafzender in SMS Manager in en kies vervolgens ‘Standaardafzender van SMS Manager gebruiken’.',
    'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.' => 'SMS Manager heeft het verzenden voor dit account of dit transport geblokkeerd. De overige ontvangers zijn niet verwerkt. Controleer SMS Manager voordat u het opnieuw probeert.',
    'Failed to send SMS to {recipient}' => 'Verzenden van SMS naar {recipient} mislukt',
    'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.' => 'Geen geldige ontvangers na het renderen — SMS niet verzonden. Controleer de sjabloon "Ontvangers" van de integratie en de ingediende gegevens.',
    'SMS Manager plugin is not installed.' => 'De SMS Manager-plugin is niet geïnstalleerd.',

    // Settings: General
    'General Settings' => 'Algemene instellingen',

    // Settings: Integration Information
    'Configure your SMS providers and sender IDs in SMS Manager, then use this integration in your Formie forms.' => 'Configureer uw SMS-providers en afzender-ID\'s in SMS Manager en gebruik deze integratie vervolgens in uw Formie-formulieren.',
    'SMS Manager Integration' => 'SMS Manager-integratie',
    'This plugin integrates with {link} to send SMS notifications when forms are submitted.' => 'Deze plugin integreert met {link} om SMS-meldingen te verzenden wanneer formulieren worden ingediend.',

    // Integration: Plugin settings
    'SMS Manager' => 'SMS Manager',
    'This integration uses SMS Manager to send SMS messages. Configure providers and sender IDs in the {link} settings.' => 'Deze integratie gebruikt SMS Manager om SMS-berichten te verzenden. Configureer providers en afzender-ID\'s in de {link}-instellingen.',

    // Integration: Form settings
    '[Dev]' => '[Dev]',
    'Use SMS Manager default (currently: {sender})' => 'Standaardafzender van SMS Manager gebruiken (momenteel: {sender})',
    'Senders are grouped by their provider. Pick "Use SMS Manager default" to follow whatever is configured plugin-wide; pick a specific sender to pin this form to that sender regardless of future default changes.' => 'De afzenders zijn gegroepeerd per provider. Kies ‘Standaardafzender van SMS Manager gebruiken’ om de algemene instelling van de plugin te volgen. Kies een specifieke afzender als dit formulier die afzender ook na een wijziging van de standaardafzender moet blijven gebruiken.',
    'Use a comma-separated list for multiple recipients. Prefer the {phone} variable over {phoneNumber} — it produces a full international (E.164) number that works with all SMS providers.' => 'Gebruik een door komma\'s gescheiden lijst voor meerdere ontvangers. Gebruik bij voorkeur de variabele {phone} in plaats van {phoneNumber}. Deze geeft een volledig internationaal nummer in E.164-formaat dat bij alle SMS-providers werkt.',
    'SMS Manager has paused sending until {time}.' => 'SMS Manager heeft het verzenden gepauzeerd tot {time}.',
    'SMS sending is paused until this hold is released in SMS Manager.' => 'Het verzenden van SMS is gepauzeerd totdat deze blokkering in SMS Manager wordt opgeheven.',
    'Hold status is unavailable here. Check SMS Manager.' => 'De blokkeringsstatus is hier niet beschikbaar. Controleer SMS Manager.',
    'Affected submissions will not send automatically later. Reload this page to refresh the status.' => 'De betreffende inzendingen worden later niet automatisch verzonden. Laad deze pagina opnieuw om de status te vernieuwen.',
    'Any Language' => 'Elke taal',
    'Language Filter' => 'Taalfilter',
    'Message' => 'Bericht',
    'Only send SMS when the form is submitted from a specific language site.' => 'Stuur alleen SMS wanneer het formulier wordt ingediend vanuit een specifieke taalsite.',
    'Recipient(s)' => 'Ontvanger(s)',
    'Sender ID' => 'Afzender-ID',
    'The SMS message content. Use form field variables to personalize.' => 'De inhoud van het SMS-bericht. Gebruik formulierveldvariabelen om te personaliseren.',
    'Use a comma-separated list for multiple recipients.' => 'Gebruik een door komma\'s gescheiden lijst voor meerdere ontvangers.',
];
