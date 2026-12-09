<?php
/**
 * Formie SMS translation file (Danish)
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025 LindemannRock
 */

return [
    // Plugin meta
    'Formie SMS' => 'Formie SMS',
    'Send SMS notifications via SMS Manager on form submission.' => 'Send SMS-notifikationer via SMS Manager ved indsendelse af formularer.',
    'Configure SMS providers and connect Formie submission notifications from the plugin settings area.' => 'Konfigurer SMS-udbydere og tilslut Formie-indsendelsesnotifikationer fra pluginens indstillingsområde.',
    'Open Formie SMS' => 'Åbn Formie SMS',

    // Controller messages
    'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.' => 'Der er ikke konfigureret et afsender-ID for denne integration. Vælg en afsender i integrationsindstillingerne, eller konfigurer en standardafsender i SMS Manager, og vælg derefter «Brug standardafsenderen i SMS Manager».',
    'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.' => 'SMS Manager har blokeret afsendelse for denne konto eller transport. De resterende modtagere blev ikke behandlet. Kontrollér SMS Manager, før du prøver igen.',
    'Failed to send SMS to {recipient}' => 'Afsendelse af SMS til {recipient} mislykkedes',
    'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.' => 'Ingen gyldige modtagere efter gengivelse — SMS blev ikke sendt. Kontrollér integrationens skabelon for «Modtagere» og de indsendte data.',
    'SMS Manager plugin is not installed.' => 'Plugin-programmet SMS Manager er ikke installeret.',

    // Settings: General
    'General Settings' => 'Generelle indstillinger',

    // Settings: Integration Information
    'Configure your SMS providers and sender IDs in SMS Manager, then use this integration in your Formie forms.' => 'Konfigurer dine SMS-udbydere og afsender-ID\'er i SMS Manager, og brug derefter denne integration i dine Formie-formularer.',
    'SMS Manager Integration' => 'SMS Manager-integration',
    'This plugin integrates with {link} to send SMS notifications when forms are submitted.' => 'Dette plugin integrerer med {link} for at sende SMS-notifikationer, når formularer indsendes.',

    // Integration: Plugin settings
    'SMS Manager' => 'SMS Manager',
    'This integration uses SMS Manager to send SMS messages. Configure providers and sender IDs in the {link} settings.' => 'Denne integration bruger SMS Manager til at sende SMS-beskeder. Konfigurer udbydere og afsender-ID\'er i indstillingerne for {link}.',

    // Integration: Form settings
    '[Dev]' => '[Dev]',
    'Use SMS Manager default (currently: {sender})' => 'Brug standardafsenderen i SMS Manager (i øjeblikket: {sender})',
    'Senders are grouped by their provider. Pick "Use SMS Manager default" to follow whatever is configured plugin-wide; pick a specific sender to pin this form to that sender regardless of future default changes.' => 'Afsenderne er grupperet efter udbyder. Vælg «Brug standardafsenderen i SMS Manager» for at bruge den fælles indstilling for hele plugin-programmet. Vælg en bestemt afsender, hvis formularen fortsat skal bruge denne afsender, selv om standardafsenderen ændres.',
    'Use a comma-separated list for multiple recipients. Prefer the {phone} variable over {phoneNumber} — it produces a full international (E.164) number that works with all SMS providers.' => 'Brug en kommasepareret liste til flere modtagere. Brug helst {phone} frem for {phoneNumber}, da den giver et fuldstændigt internationalt nummer i E.164-format, som alle SMS-udbydere understøtter.',
    'SMS Manager has paused sending until {time}.' => 'SMS Manager har sat afsendelse på pause indtil {time}.',
    'SMS sending is paused until this hold is released in SMS Manager.' => 'Afsendelse af SMS er sat på pause, indtil denne blokering ophæves i SMS Manager.',
    'Hold status is unavailable here. Check SMS Manager.' => 'Blokeringsstatus er ikke tilgængelig her. Kontrollér SMS Manager.',
    'Affected submissions will not send automatically later. Reload this page to refresh the status.' => 'Berørte indsendelser bliver ikke automatisk sendt senere. Genindlæs denne side for at opdatere status.',
    'Any Language' => 'Alle sprog',
    'Language Filter' => 'Sprogfilter',
    'Message' => 'Besked',
    'Only send SMS when the form is submitted from a specific language site.' => 'Send kun SMS, når formularen indsendes fra et websted med et bestemt sprog.',
    'Recipient(s)' => 'Modtager(e)',
    'Sender ID' => 'Afsender-ID',
    'The SMS message content. Use form field variables to personalize.' => 'Indholdet af SMS-beskeden. Brug formularfeltvariabler til at personalisere.',
    'Use a comma-separated list for multiple recipients.' => 'Brug en kommasepareret liste til flere modtagere.',
];
