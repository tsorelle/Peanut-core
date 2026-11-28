<?php

namespace Peanut\PeanutMailings\services;

use stdClass;
use Tops\db\TEntityRepository;
use Tops\mail\TMailgunLogs;
use Tops\services\TServiceCommand;
use Tops\sys\TWebSite;

class DownloadMailgunLogsCommand extends TServiceCommand
{

    protected function run()
    {
        $emailManager = new EmailManager();
        $response = TMailgunLogs::Download('-5 weeks');
        if ((!is_array($response->events)) || (!$response->success)) {
            $this->addErrorMessage('Download mailgun logs command has failed');
            return;
        }
        if (count($response->events) == 0) {
            $this->addInfoMessage("No events in mailgun logs.");
            return;
        }
        $counts = [];
        $problems = 0;
        $count = 0;
        foreach ($response->events as $event) {
            $entry = TMailgunLogs::MailgunEventToLogEntry($event);
            $processed = $emailManager->processMailgunEvent($entry);
            if ($processed) {
                $count++;
                if ($entry->errorlevel == 1) {
                    $cat = $entry->category ?? 'unknown';
                    $counts[$cat] = (empty($counts[$cat]) ? 1 : $counts[$cat] + 1);
                    $problems++;
                }
            }
        }
        if ($count == 0) {
            $this->addInfoMessage("No events processed.");
            return;
        }
        $this->addInfoMessage("Download mailgun logs processed $count events.");
        if ($problems > 0) {
            $message = "Process found $problems permanent delivery failures.";
            $this->addInfoMessage($message);
            $message .= "Categories:\n";
            foreach ($counts as $category => $count) {
                $message .= "\n    $category: $count";
            }
        }

        \mail('webadmin@austinquakers.org',
            'Problems found in Mailgun logs',
            $message . "\n\nPlease check email failures log.\n\n".
                'https://austinquakers.org/content/email-management/mailgun-error-logs');


// for local test
/*        if (TWebSite::IsLocalHost()) {
            print "\n$message\n";
        } else {
            \mail('webadmin@austinquakers.org',
                'Problems found in Mailgun logs',
                $message . "\n\nPlease check email failures log.");

        }*/
    }
}
