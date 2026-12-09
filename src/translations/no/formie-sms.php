<?php
/**
 * Formie SMS translation file (Norwegian)
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025 LindemannRock
 */

return [
    // Plugin meta
    'Formie SMS' => 'Formie SMS',
    'Send SMS notifications via SMS Manager on form submission.' => 'Send SMS-varsler via SMS Manager ved innsending av skjemaer.',
    'Configure SMS providers and connect Formie submission notifications from the plugin settings area.' => 'Konfigurer SMS-leverandører og koble Formie-innsendingsvarsler fra pluginens innstillingsområde.',
    'Open Formie SMS' => 'Åpne Formie SMS',

    // Controller messages
    'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.' => 'Ingen avsender-ID er konfigurert for denne integrasjonen. Velg en avsender i integrasjonsinnstillingene, eller konfigurer en standardavsender i SMS Manager og velg deretter «Bruk standardavsenderen i SMS Manager».',
    'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.' => 'SMS Manager har sperret sending for denne kontoen eller transporten. De resterende mottakerne ble ikke behandlet. Kontroller SMS Manager før du prøver igjen.',
    'Failed to send SMS to {recipient}' => 'Sending av SMS til {recipient} mislyktes',
    'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.' => 'Ingen gyldige mottakere etter rendering — SMS ble ikke sendt. Kontroller integrasjonens mal for «Mottakere» og de innsendte dataene.',
    'SMS Manager plugin is not installed.' => 'Plugin-programmet SMS Manager er ikke installert.',

    // Settings: General
    'General Settings' => 'Generelle innstillinger',

    // Settings: Integration Information
    'Configure your SMS providers and sender IDs in SMS Manager, then use this integration in your Formie forms.' => 'Konfigurer SMS-leverandørene og avsender-ID-ene dine i SMS Manager, og bruk deretter denne integrasjonen i Formie-skjemaene dine.',
    'SMS Manager Integration' => 'SMS Manager-integrasjon',
    'This plugin integrates with {link} to send SMS notifications when forms are submitted.' => 'Dette pluginet integrerer med {link} for å sende SMS-varsler når skjemaer sendes inn.',

    // Integration: Plugin settings
    'SMS Manager' => 'SMS Manager',
    'This integration uses SMS Manager to send SMS messages. Configure providers and sender IDs in the {link} settings.' => 'Denne integrasjonen bruker SMS Manager til å sende SMS-meldinger. Konfigurer leverandører og avsender-ID-er i innstillingene for {link}.',

    // Integration: Form settings
    '[Dev]' => '[Dev]',
    'Use SMS Manager default (currently: {sender})' => 'Bruk standardavsenderen i SMS Manager (for øyeblikket: {sender})',
    'Senders are grouped by their provider. Pick "Use SMS Manager default" to follow whatever is configured plugin-wide; pick a specific sender to pin this form to that sender regardless of future default changes.' => 'Avsenderne er gruppert etter leverandør. Velg «Bruk standardavsenderen i SMS Manager» for å følge innstillingen som gjelder for hele programtillegget. Velg en bestemt avsender hvis skjemaet fortsatt skal bruke denne avsenderen selv om standardavsenderen endres.',
    'Use a comma-separated list for multiple recipients. Prefer the {phone} variable over {phoneNumber} — it produces a full international (E.164) number that works with all SMS providers.' => 'Bruk en kommaseparert liste for flere mottakere. Bruk helst variabelen {phone} fremfor {phoneNumber}. Den gir et fullstendig internasjonalt nummer i E.164-format som fungerer med alle SMS-leverandører.',
    'SMS Manager has paused sending until {time}.' => 'SMS Manager har satt sending på pause til {time}.',
    'SMS sending is paused until this hold is released in SMS Manager.' => 'SMS-sending er satt på pause til denne sperren oppheves i SMS Manager.',
    'Hold status is unavailable here. Check SMS Manager.' => 'Sperrestatus er ikke tilgjengelig her. Kontroller SMS Manager.',
    'Affected submissions will not send automatically later. Reload this page to refresh the status.' => 'Berørte innsendinger blir ikke automatisk sendt senere. Last inn siden på nytt for å oppdatere statusen.',
    'Any Language' => 'Alle språk',
    'Language Filter' => 'Språkfilter',
    'Message' => 'Melding',
    'Only send SMS when the form is submitted from a specific language site.' => 'Send kun SMS når skjemaet sendes inn fra et nettsted med et bestemt språk.',
    'Recipient(s)' => 'Mottaker(e)',
    'Sender ID' => 'Avsender-ID',
    'The SMS message content. Use form field variables to personalize.' => 'Innholdet i SMS-meldingen. Bruk skjemafeltvariabler for å tilpasse.',
    'Use a comma-separated list for multiple recipients.' => 'Bruk en kommaseparert liste for flere mottakere.',
];
