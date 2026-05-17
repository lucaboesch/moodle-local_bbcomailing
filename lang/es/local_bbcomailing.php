<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Spanish language pack for BbCo mailing.
 *
 * @package    local_bbcomailing
 * @category   string
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Acciones';
$string['allowrawhtml'] = 'Permitir HTML sin restricciones en plantillas';
$string['allowrawhtml_desc'] = 'Si se activa, el contenido de la plantilla no será limpiado y se permitirá cualquier HTML. Si se desactiva, el HTML será limpiado para permitir solo etiquetas y estilos seguros.';
$string['back'] = 'Volver';
$string['batch'] = 'Lote';
$string['batchcancelled'] = 'Correos pendientes cancelados correctamente';
$string['batchdetails'] = 'Detalles del lote';
$string['batches'] = 'Lotes';
$string['batchsize'] = 'Tamaño de lote';
$string['batchsize_desc'] = 'Número máximo de correos electrónicos a enviar por ejecución del cron.';
$string['bbcomailing:manage'] = 'Gestionar BbCo mailing';
$string['bouncethreshold'] = 'Umbral de rebotes';
$string['bouncethreshold_desc'] = 'Número de fallos de envío consecutivos antes de que una dirección de correo sea suprimida automáticamente. Establezca 0 para desactivar la supresión por rebotes.';
$string['cancelbatch'] = 'Cancelar pendientes';
$string['cancelbatch_confirm'] = '¿Está seguro de que desea cancelar todos los correos pendientes de este lote?';
$string['confirmsend'] = 'Confirmar envío';
$string['confirmsend_message'] = 'Está a punto de enviar {$a} correos electrónicos. Los correos comenzarán a enviarse después del tiempo de espera configurado. ¿Desea continuar?';
$string['copytemplate'] = 'Copiar plantilla';
$string['deletetemplate_confirm'] = '¿Está seguro de que desea eliminar esta plantilla?';
$string['edittemplate'] = 'Editar plantilla';
$string['email'] = 'Correo electrónico';
$string['emailthrottle'] = 'Pausa entre correos (segundos)';
$string['emailthrottle_desc'] = 'Pausa en segundos entre cada envío individual de correo para evitar límites de velocidad del servidor SMTP. Establezca 0 para desactivar.';
$string['error_columncount'] = 'Línea {$a->line}: se esperaban {$a->expected} columnas pero se encontraron {$a->got}.';
$string['error_invalidemail'] = 'Correo no válido en la línea {$a->line}: {$a->email}';
$string['error_noemailcolumn'] = 'No se encontró una columna "email" en la fila de encabezado.';
$string['error_norecipients'] = 'No se proporcionaron destinatarios.';
$string['error_rowtoolong'] = 'La fila {$a} supera la longitud máxima de 1024 caracteres.';
$string['error_toomanyrecipients'] = 'El número de destinatarios supera el máximo permitido ({$a}).';
$string['eventbatch_cancelled'] = 'Lote cancelado';
$string['eventemails_sent'] = 'Correos enviados';
$string['eventtemplate_created'] = 'Plantilla creada';
$string['eventtemplate_deleted'] = 'Plantilla eliminada';
$string['eventtemplate_updated'] = 'Plantilla actualizada';
$string['fields'] = 'Campos';
$string['htmlcontent'] = 'Contenido HTML';
$string['manage'] = 'Gestionar envíos';
$string['maxrecipients'] = 'Máximo de destinatarios por envío';
$string['maxrecipients_desc'] = 'Número máximo de destinatarios permitido por operación de envío. Establezca 0 para sin límite.';
$string['name'] = 'Nombre';
$string['newtemplate'] = 'Nueva plantilla';
$string['nodata'] = 'No hay datos disponibles';
$string['notemplates'] = 'Aún no se han creado plantillas';
$string['notsent'] = 'Aún no enviado';
$string['notviewed'] = 'Aún no visto';
$string['pluginname'] = 'BbCo mailing';
$string['preview'] = 'Vista previa';
$string['previewfor'] = 'Vista previa para: {$a}';
$string['recipients'] = 'Destinatarios';
$string['recipients_help'] = 'Ingrese un destinatario por línea. Si se selecciona un separador de columnas, la primera fila debe contener los encabezados de columna (incluyendo "email") y las siguientes filas deben contener los datos separados por el separador elegido.';
$string['send_emailstask'] = 'Enviar correos en cola';
$string['senddelay'] = 'Tiempo de espera (minutos)';
$string['senddelay_desc'] = 'Tiempo mínimo en minutos después de encolar antes de enviar los correos. Esto permite tiempo para cancelar si se encuentran errores.';
$string['sendername'] = 'Nombre del remitente';
$string['sendername_desc'] = 'Nombre a usar como remitente para los correos salientes. Si está vacío, se usará el nombre de usuario noreply predeterminado.';
$string['sendmails'] = 'Enviar correos';
$string['sendqueued'] = '{$a} correos electrónicos han sido puestos en cola para su envío';
$string['sendtime'] = 'Enviado el';
$string['separator'] = 'Separador de columnas';
$string['separator_comma'] = 'Coma (,)';
$string['separator_none'] = 'Sin separador (solo correo)';
$string['separator_pipe'] = 'Barra vertical (|)';
$string['separator_semicolon'] = 'Punto y coma (;)';
$string['separator_tab'] = 'Tabulación';
$string['status'] = 'Estado';
$string['status_cancelled'] = 'Cancelado';
$string['status_failed'] = 'Fallido';
$string['status_pending'] = 'Pendiente';
$string['status_sent'] = 'Enviado';
$string['status_suppressed'] = 'Suprimido (rebotes)';
$string['status_unsubscribed'] = 'Desuscrito';
$string['subject'] = 'Asunto';
$string['suppressedskipped'] = '{$a} destinatario(s) suprimido(s) fueron omitidos por historial de rebotes.';
$string['template'] = 'Plantilla';
$string['templatecopied'] = 'Plantilla copiada correctamente';
$string['templatedeleted'] = 'Plantilla eliminada correctamente';
$string['templates'] = 'Plantillas';
$string['templatesaved'] = 'Plantilla guardada correctamente';
$string['templateused'] = 'Plantilla utilizada';
$string['timecreated'] = 'Creado';
$string['totalcancelled'] = 'Cancelados';
$string['totalfailed'] = 'Fallidos';
$string['totalpending'] = 'Pendientes';
$string['totalrecords'] = 'Total de registros';
$string['totalsent'] = 'Enviados';
$string['totalsuppressed'] = 'Suprimidos';
$string['totalunsubscribed'] = 'Desuscritos';
$string['totalviewed'] = 'Vistos';
$string['unsubscribe'] = 'Cancelar suscripción';
$string['unsubscribe_confirm'] = 'Confirmar cancelación de suscripción';
$string['unsubscribe_confirm_message'] = '¿Está seguro de que desea cancelar su suscripción? Ya no recibirá correos electrónicos de esta lista de envío.';
$string['unsubscribe_invalid'] = 'Enlace de cancelación de suscripción no válido o expirado.';
$string['unsubscribe_success'] = 'Se ha cancelado su suscripción correctamente.';
$string['unsubscribedskipped'] = '{$a} destinatario(s) desuscrito(s) fueron omitidos.';
$string['usehtmleditor'] = 'Usar editor HTML';
$string['usetemplate'] = 'Enviar usando esta plantilla';
$string['view'] = 'Ver';
$string['viewtime'] = 'Visto el';
