<?php
/**
 * Formie SMS translation file (Portuguese)
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025 LindemannRock
 */

return [
    // Plugin meta
    'Formie SMS' => 'Formie SMS',
    'Send SMS notifications via SMS Manager on form submission.' => 'Envie notificações SMS via SMS Manager ao submeter formulários.',
    'Configure SMS providers and connect Formie submission notifications from the plugin settings area.' => 'Configure os fornecedores de SMS e ligue as notificações de submissão Formie a partir da área de definições do plugin.',
    'Open Formie SMS' => 'Abrir Formie SMS',

    // Controller messages
    'No sender ID configured for this integration. Edit the integration settings and pick a sender, or pick "Use SMS Manager default" after configuring one in SMS Manager.' => 'Não foi configurado um ID de remetente para esta integração. Selecione um remetente nas definições da integração ou configure um remetente predefinido no SMS Manager e selecione «Usar o remetente predefinido do SMS Manager».',
    'SMS Manager has blocked sending for this account or transport. Remaining recipients were not processed. Check SMS Manager before retrying.' => 'O SMS Manager bloqueou o envio para esta conta ou transporte. Os destinatários restantes não foram processados. Verifique o SMS Manager antes de tentar novamente.',
    'Failed to send SMS to {recipient}' => 'Falha ao enviar SMS para {recipient}',
    'No valid recipients after rendering — SMS not sent. Check the integration\'s "Recipients" template and the submission data.' => 'Nenhum destinatário válido após o processamento — SMS não enviado. Verifique o modelo «Destinatários» da integração e os dados de submissão.',
    'SMS Manager plugin is not installed.' => 'O plugin SMS Manager não está instalado.',

    // Settings: General
    'General Settings' => 'Definições gerais',

    // Settings: Integration Information
    'Configure your SMS providers and sender IDs in SMS Manager, then use this integration in your Formie forms.' => 'Configure os seus fornecedores de SMS e IDs de remetente no SMS Manager e, em seguida, utilize esta integração nos seus formulários Formie.',
    'SMS Manager Integration' => 'Integração com SMS Manager',
    'This plugin integrates with {link} to send SMS notifications when forms are submitted.' => 'Este plugin integra-se com {link} para enviar notificações SMS quando os formulários são submetidos.',

    // Integration: Plugin settings
    'SMS Manager' => 'SMS Manager',
    'This integration uses SMS Manager to send SMS messages. Configure providers and sender IDs in the {link} settings.' => 'Esta integração utiliza o SMS Manager para enviar mensagens SMS. Configure os fornecedores e os IDs de remetente nas definições de {link}.',

    // Integration: Form settings
    '[Dev]' => '[Dev]',
    'Use SMS Manager default (currently: {sender})' => 'Usar o remetente predefinido do SMS Manager (atualmente: {sender})',
    'Senders are grouped by their provider. Pick "Use SMS Manager default" to follow whatever is configured plugin-wide; pick a specific sender to pin this form to that sender regardless of future default changes.' => 'Os remetentes estão agrupados por fornecedor. Selecione «Usar o remetente predefinido do SMS Manager» para usar a definição global do plugin. Selecione um remetente específico para que este formulário continue a usá-lo mesmo que o remetente predefinido mude.',
    'Use a comma-separated list for multiple recipients. Prefer the {phone} variable over {phoneNumber} — it produces a full international (E.164) number that works with all SMS providers.' => 'Utilize uma lista separada por vírgulas para múltiplos destinatários. Prefira a variável {phone} a {phoneNumber}, pois fornece um número internacional completo no formato E.164, compatível com todos os fornecedores de SMS.',
    'SMS Manager has paused sending until {time}.' => 'O SMS Manager colocou o envio em pausa até {time}.',
    'SMS sending is paused until this hold is released in SMS Manager.' => 'O envio de SMS está em pausa até que este bloqueio seja levantado no SMS Manager.',
    'Hold status is unavailable here. Check SMS Manager.' => 'O estado do bloqueio não está disponível aqui. Verifique o SMS Manager.',
    'Affected submissions will not send automatically later. Reload this page to refresh the status.' => 'As submissões afetadas não serão enviadas automaticamente mais tarde. Recarregue esta página para atualizar o estado.',
    'Any Language' => 'Qualquer idioma',
    'Language Filter' => 'Filtro de idioma',
    'Message' => 'Mensagem',
    'Only send SMS when the form is submitted from a specific language site.' => 'Enviar SMS apenas quando o formulário for submetido a partir de um site num idioma específico.',
    'Recipient(s)' => 'Destinatário(s)',
    'Sender ID' => 'ID de remetente',
    'The SMS message content. Use form field variables to personalize.' => 'O conteúdo da mensagem SMS. Utilize variáveis de campos do formulário para personalizar.',
    'Use a comma-separated list for multiple recipients.' => 'Utilize uma lista separada por vírgulas para múltiplos destinatários.',
];
