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
 * English language pack for BbCo mailing.
 *
 * @package    local_bbcomailing
 * @category   string
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Actions';
$string['allowrawhtml'] = 'Allow raw HTML in templates';
$string['allowrawhtml_desc'] = 'If enabled, template content will not be sanitized and any HTML will be allowed. If disabled, HTML will be cleaned to only allow safe tags and styles.';
$string['back'] = 'Back';
$string['batch'] = 'Batch';
$string['batchcancelled'] = 'Pending emails cancelled successfully';
$string['batchdetails'] = 'Batch details';
$string['batches'] = 'Batches';
$string['batchsize'] = 'Batch size';
$string['batchsize_desc'] = 'Maximum number of emails to send per cron run.';
$string['bbcomailing:manage'] = 'Manage BbCo mailing';
$string['bouncethreshold'] = 'Bounce threshold';
$string['bouncethreshold_desc'] = 'Number of consecutive send failures before an email address is automatically suppressed. Set to 0 to disable bounce suppression.';
$string['cancelbatch'] = 'Cancel pending';
$string['cancelbatch_confirm'] = 'Are you sure you want to cancel all pending emails in this batch?';
$string['confirmsend'] = 'Confirm send';
$string['copytemplate'] = 'Copy template';
$string['confirmsend_message'] = 'You are about to send {$a} emails. The emails will start being sent after the configured delay. Do you want to continue?';
$string['deletetemplate_confirm'] = 'Are you sure you want to delete this template?';
$string['edittemplate'] = 'Edit template';
$string['email'] = 'Email';
$string['emailthrottle'] = 'Throttle between emails (seconds)';
$string['emailthrottle_desc'] = 'Pause in seconds between each individual email send to avoid SMTP rate limits. Set to 0 to disable.';
$string['error_columncount'] = 'Line {$a->line}: expected {$a->expected} columns but found {$a->got}.';
$string['error_invalidemail'] = 'Invalid email on line {$a->line}: {$a->email}';
$string['error_noemailcolumn'] = 'No "email" column found in the header row.';
$string['error_norecipients'] = 'No recipients provided.';
$string['error_rowtoolong'] = 'Row {$a} exceeds maximum length of 1024 characters.';
$string['error_toomanyrecipients'] = 'The number of recipients exceeds the maximum allowed ({$a}).';
$string['eventbatch_cancelled'] = 'Batch cancelled';
$string['eventemails_sent'] = 'Emails sent';
$string['eventtemplate_created'] = 'Template created';
$string['eventtemplate_deleted'] = 'Template deleted';
$string['eventtemplate_updated'] = 'Template updated';
$string['fields'] = 'Fields';
$string['htmlcontent'] = 'HTML content';
$string['manage'] = 'Manage mailing';
$string['maxrecipients'] = 'Maximum recipients per send';
$string['maxrecipients_desc'] = 'Maximum number of recipients allowed per send operation. Set to 0 for no limit.';
$string['name'] = 'Name';
$string['newtemplate'] = 'New template';
$string['nodata'] = 'No data available';
$string['notemplates'] = 'No templates created yet';
$string['notsent'] = 'Not sent yet';
$string['notviewed'] = 'Not viewed yet';
$string['pluginname'] = 'BbCo mailing';
$string['preview'] = 'Preview';
$string['previewfor'] = 'Preview for: {$a}';
$string['recipients'] = 'Recipients';
$string['recipients_help'] = 'Enter one email address per line. If a separator is selected, the first line should contain column headers (including "email") and subsequent lines should contain data separated by the chosen separator.';
$string['send_emailstask'] = 'Send queued emails';
$string['senddelay'] = 'Send delay (minutes)';
$string['senddelay_desc'] = 'Minimum time in minutes after queuing before emails are sent. This allows time to cancel if errors are found.';
$string['sendername'] = 'Sender name';
$string['sendername_desc'] = 'Name to use as sender for outgoing emails. If empty, the default noreply user name will be used.';
$string['sendmails'] = 'Send emails';
$string['sendqueued'] = '{$a} emails have been queued for sending';
$string['sendtime'] = 'Sent at';
$string['separator'] = 'Column separator';
$string['separator_comma'] = 'Comma (,)';
$string['separator_none'] = 'No separator (email only)';
$string['separator_pipe'] = 'Pipe (|)';
$string['separator_semicolon'] = 'Semicolon (;)';
$string['separator_tab'] = 'Tab';
$string['status'] = 'Status';
$string['status_cancelled'] = 'Cancelled';
$string['status_failed'] = 'Failed';
$string['status_pending'] = 'Pending';
$string['status_sent'] = 'Sent';
$string['status_suppressed'] = 'Suppressed (bounces)';
$string['status_unsubscribed'] = 'Unsubscribed';
$string['subject'] = 'Subject';
$string['suppressedskipped'] = '{$a} suppressed recipient(s) were skipped due to bounce history.';
$string['template'] = 'Template';
$string['templatecopied'] = 'Template copied successfully';
$string['templatedeleted'] = 'Template deleted successfully';
$string['templates'] = 'Templates';
$string['templatesaved'] = 'Template saved successfully';
$string['templateused'] = 'Template used';
$string['timecreated'] = 'Created';
$string['totalcancelled'] = 'Cancelled';
$string['totalfailed'] = 'Failed';
$string['totalpending'] = 'Pending';
$string['totalrecords'] = 'Total records';
$string['totalsent'] = 'Sent';
$string['totalsuppressed'] = 'Suppressed';
$string['totalunsubscribed'] = 'Unsubscribed';
$string['totalviewed'] = 'Viewed';
$string['unsubscribe'] = 'Unsubscribe';
$string['unsubscribe_confirm'] = 'Confirm unsubscribe';
$string['unsubscribe_confirm_message'] = 'Are you sure you want to unsubscribe? You will no longer receive emails from this mailing list.';
$string['unsubscribe_invalid'] = 'Invalid or expired unsubscribe link.';
$string['unsubscribe_success'] = 'You have been successfully unsubscribed.';
$string['unsubscribedskipped'] = '{$a} unsubscribed recipient(s) were skipped.';
$string['usehtmleditor'] = 'Use HTML editor';
$string['usetemplate'] = 'Send using this template';
$string['view'] = 'View';
$string['viewtime'] = 'Viewed at';
