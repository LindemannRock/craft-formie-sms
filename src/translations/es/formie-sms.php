<?php
/**
 * Formie SMS translation file (Spanish)
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025 LindemannRock
 */

return [
    // Plugin meta
    'Formie SMS' => 'Formie SMS',
    'Send SMS notifications via SMS Manager on form submission.' => 'Envíe notificaciones SMS a través de SMS Manager al enviar formularios.',
    'Configure SMS providers and connect Formie submission notifications from the plugin settings area.' => 'Configure los proveedores de SMS y conecte las notificaciones de envío de Formie desde el área de configuración del plugin.',
    'Open Formie SMS' => 'Abrir Formie SMS',

    // Controller messages
    'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.' => 'No se ha configurado ningún ID de remitente para esta integración. Elija un remitente en la configuración de la integración o configure uno como predeterminado en SMS Manager y luego elija «Usar el remitente predeterminado de SMS Manager».',
    'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.' => 'SMS Manager ha bloqueado el envío para esta cuenta o este transporte. No se han procesado los destinatarios restantes. Compruebe SMS Manager antes de volver a intentarlo.',
    'Failed to send SMS to {recipient}' => 'Error al enviar SMS a {recipient}',
    'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.' => 'No hay destinatarios válidos tras el procesado — SMS no enviado. Compruebe la plantilla «Destinatarios» de la integración y los datos del envío.',
    'SMS Manager plugin is not installed.' => 'El plugin SMS Manager no está instalado.',

    // Settings: General
    'General Settings' => 'Configuración general',

    // Settings: Integration Information
    'Configure your SMS providers and sender IDs in SMS Manager, then use this integration in your Formie forms.' => 'Configure sus proveedores de SMS e ID de remitente en SMS Manager y, a continuación, utilice esta integración en sus formularios de Formie.',
    'SMS Manager Integration' => 'Integración con SMS Manager',
    'This plugin integrates with {link} to send SMS notifications when forms are submitted.' => 'Este plugin se integra con {link} para enviar notificaciones SMS cuando se envían formularios.',

    // Integration: Plugin settings
    'SMS Manager' => 'SMS Manager',
    'This integration uses SMS Manager to send SMS messages. Configure providers and sender IDs in the {link} settings.' => 'Esta integración utiliza SMS Manager para enviar mensajes SMS. Configure los proveedores y los ID de remitente en la configuración de {link}.',

    // Integration: Form settings
    '[Dev]' => '[Dev]',
    'Use SMS Manager default (currently: {sender})' => 'Usar el remitente predeterminado de SMS Manager (actualmente: {sender})',
    'Senders are grouped by their provider. Pick "Use SMS Manager default" to follow whatever is configured plugin-wide; pick a specific sender to pin this form to that sender regardless of future default changes.' => 'Los remitentes están agrupados por proveedor. Elija «Usar el remitente predeterminado de SMS Manager» para usar la configuración general del plugin. Elija un remitente concreto si quiere que este formulario siga usándolo aunque cambie el predeterminado.',
    'Use a comma-separated list for multiple recipients. Prefer the {phone} variable over {phoneNumber} — it produces a full international (E.164) number that works with all SMS providers.' => 'Use una lista separada por comas para varios destinatarios. Se recomienda usar la variable {phone} en lugar de {phoneNumber} porque proporciona un número internacional completo en formato E.164, compatible con todos los proveedores de SMS.',
    'SMS Manager has paused sending until {time}.' => 'SMS Manager ha pausado el envío hasta {time}.',
    'SMS sending is paused until this hold is released in SMS Manager.' => 'El envío de SMS está en pausa hasta que se levante este bloqueo en SMS Manager.',
    'Hold status is unavailable here. Check SMS Manager.' => 'El estado del bloqueo no está disponible aquí. Compruebe SMS Manager.',
    'Affected submissions will not send automatically later. Reload this page to refresh the status.' => 'Los envíos afectados no se enviarán automáticamente más tarde. Vuelva a cargar esta página para actualizar el estado.',
    'Any Language' => 'Cualquier idioma',
    'Language Filter' => 'Filtro de idioma',
    'Message' => 'Mensaje',
    'Only send SMS when the form is submitted from a specific language site.' => 'Enviar SMS solo cuando el formulario se envíe desde un sitio en un idioma específico.',
    'Recipient(s)' => 'Destinatario(s)',
    'Sender ID' => 'ID de remitente',
    'The SMS message content. Use form field variables to personalize.' => 'El contenido del mensaje SMS. Utilice variables de campos del formulario para personalizarlo.',
    'Use a comma-separated list for multiple recipients.' => 'Use una lista separada por comas para varios destinatarios.',
];
