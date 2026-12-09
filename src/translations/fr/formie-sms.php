<?php
/**
 * Formie SMS translation file (French)
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025 LindemannRock
 */

return [
    // Plugin meta
    'Formie SMS' => 'Formie SMS',
    'Send SMS notifications via SMS Manager on form submission.' => 'Envoyez des notifications SMS via SMS Manager lors de la soumission de formulaires.',
    'Configure SMS providers and connect Formie submission notifications from the plugin settings area.' => 'Configurez les fournisseurs SMS et connectez les notifications de soumission Formie depuis la zone des paramètres du plugin.',
    'Open Formie SMS' => 'Ouvrir Formie SMS',

    // Controller messages
    'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.' => 'Aucun identifiant d’expéditeur n’est configuré pour cette intégration. Choisissez un expéditeur dans les paramètres de l’intégration ou configurez un expéditeur par défaut dans SMS Manager, puis choisissez « Utiliser l\'expéditeur par défaut de SMS Manager ».',
    'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.' => 'SMS Manager a bloqué l\'envoi pour ce compte ou ce transport. Les destinataires restants n\'ont pas été traités. Vérifiez SMS Manager avant de réessayer.',
    'Failed to send SMS to {recipient}' => 'Échec de l\'envoi du SMS à {recipient}',
    'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.' => 'Aucun destinataire valide après le rendu — SMS non envoyé. Vérifiez le modèle « Destinataires » de l\'intégration et les données de soumission.',
    'SMS Manager plugin is not installed.' => 'Le plugin SMS Manager n\'est pas installé.',

    // Settings: General
    'General Settings' => 'Paramètres généraux',

    // Settings: Integration Information
    'Configure your SMS providers and sender IDs in SMS Manager, then use this integration in your Formie forms.' => 'Configurez vos fournisseurs SMS et vos identifiants d\'expéditeur dans SMS Manager, puis utilisez cette intégration dans vos formulaires Formie.',
    'SMS Manager Integration' => 'Intégration SMS Manager',
    'This plugin integrates with {link} to send SMS notifications when forms are submitted.' => 'Ce plugin s\'intègre à {link} pour envoyer des notifications SMS lors de la soumission de formulaires.',

    // Integration: Plugin settings
    'SMS Manager' => 'SMS Manager',
    'This integration uses SMS Manager to send SMS messages. Configure providers and sender IDs in the {link} settings.' => 'Cette intégration utilise SMS Manager pour envoyer des messages SMS. Configurez les fournisseurs et les identifiants d\'expéditeur dans les paramètres de {link}.',

    // Integration: Form settings
    '[Dev]' => '[Dev]',
    'Use SMS Manager default (currently: {sender})' => 'Utiliser l\'expéditeur par défaut de SMS Manager (actuellement : {sender})',
    'Senders are grouped by their provider. Pick "Use SMS Manager default" to follow whatever is configured plugin-wide; pick a specific sender to pin this form to that sender regardless of future default changes.' => 'Les expéditeurs sont regroupés par fournisseur. Choisissez « Utiliser l\'expéditeur par défaut de SMS Manager » pour suivre le paramètre global du plugin. Choisissez un expéditeur précis pour que ce formulaire continue à l’utiliser même si l’expéditeur par défaut change.',
    'Use a comma-separated list for multiple recipients. Prefer the {phone} variable over {phoneNumber} — it produces a full international (E.164) number that works with all SMS providers.' => 'Utilisez une liste séparée par des virgules pour plusieurs destinataires. Privilégiez la variable {phone} plutôt que {phoneNumber}. Elle fournit un numéro international complet au format E.164, compatible avec tous les fournisseurs de SMS.',
    'SMS Manager has paused sending until {time}.' => 'SMS Manager a suspendu l\'envoi jusqu\'à {time}.',
    'SMS sending is paused until this hold is released in SMS Manager.' => 'L\'envoi de SMS est suspendu jusqu\'à la levée de ce blocage dans SMS Manager.',
    'Hold status is unavailable here. Check SMS Manager.' => 'Le statut du blocage n\'est pas disponible ici. Vérifiez SMS Manager.',
    'Affected submissions will not send automatically later. Reload this page to refresh the status.' => 'Les soumissions concernées ne seront pas envoyées automatiquement plus tard. Rechargez cette page pour actualiser le statut.',
    'Any Language' => 'Toutes les langues',
    'Language Filter' => 'Filtre de langue',
    'Message' => 'Message',
    'Only send SMS when the form is submitted from a specific language site.' => 'Envoyer des SMS uniquement lorsque le formulaire est soumis depuis un site dans une langue spécifique.',
    'Recipient(s)' => 'Destinataire(s)',
    'Sender ID' => 'Identifiant d\'expéditeur',
    'The SMS message content. Use form field variables to personalize.' => 'Le contenu du message SMS. Utilisez des variables de champ de formulaire pour personnaliser.',
    'Use a comma-separated list for multiple recipients.' => 'Utilisez une liste séparée par des virgules pour plusieurs destinataires.',
];
