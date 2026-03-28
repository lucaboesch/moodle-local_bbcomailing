# BbCo mailing #

Local plugin for bulk email sending with template support, batch processing and tracking.

Package tested in: Moodle 4.5 and 5.1.

## Current features ##

- Email templates management (create, edit, delete).
- Send bulk emails using customizable HTML templates.
- CSV recipients support with multiple column separators (comma, semicolon, pipe, tab).
- Dynamic field replacement in templates using CSV columns.
- Batch processing with configurable batch size per cron run.
- Configurable send delay to allow cancellation before dispatch.
- Email throttle to avoid SMTP rate limits.
- Bounce suppression based on configurable failure threshold.
- Unsubscribe support.
- Email view tracking (open tracking).
- Batch details and status monitoring (pending, sent, failed, cancelled, suppressed, unsubscribed).
- Scheduled task for queued email delivery.

## Installing via uploaded ZIP file ##

1. Log in to your Moodle site as an admin and go to _Site administration >
   Plugins > Install plugins_.
2. Upload the ZIP file with the plugin code. You should only be prompted to add
   extra details if your plugin type is not automatically detected.
3. Check the plugin validation report and finish the installation.

## Installing manually ##

The plugin can be also installed by putting the contents of this directory to

    {your/moodle/dirroot}/local/bbcomailing

Afterwards, log in to your Moodle site as an admin and go to _Site administration >
Notifications_ to complete the installation.

Alternatively, you can run

    $ php admin/cli/upgrade.php

to complete the installation from the command line.

## ABOUT ##

* **Developed by:** David Herney - davidherney at gmail dot com
* **GIT:** https://github.com/bambuco/moodle-local_bbcomailing
* **Powered by:** [BambuCo](https://bambuco.co/)

## IN VERSION ##

### 2026032702:
* First version.

## License ##

2026 David Herney @ BambuCo

This program is free software: you can redistribute it and/or modify it under
the terms of the GNU General Public License as published by the Free Software
Foundation, either version 3 of the License, or (at your option) any later
version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY
WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A
PARTICULAR PURPOSE.  See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with
this program.  If not, see <https://www.gnu.org/licenses/>.
