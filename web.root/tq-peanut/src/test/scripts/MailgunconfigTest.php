<?php
/**
 * Created by PhpStorm.
 * User: Terry
 * Date: 9/12/2017
 * Time: 10:01 AM
 */

namespace PeanutTest\scripts;


use Tops\mail\TMailgunConfiguration;

class MailgunconfigTest extends TestScript
{

    public function execute()
    {
        $mailgunSettings = TMailgunConfiguration::GetSettings();
        $this->assert(!empty($mailgunSettings),'No mailgun settings found.');
        $siteDomain = \Tops\sys\TWebSite::GetDomain();
        print "\nVerifing configuration security for $siteDomain\n";
        assert(empty($mailgunSettings->error),'ERROR: '.$mailgunSettings->error);
        foreach ($mailgunSettings->warnings as $warning) {
            print 'WARNING: '.$warning."\n";
        }
    }
}
