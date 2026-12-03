<?php

namespace PeanutTest\scripts;

use PeanutTest\scripts\TestScript;
use Tops\db\TDatabase;

class DatabaseTest extends TestScript
{

    public function execute()
    {
        $actual = TDatabase::getConnectionParams();
        $this->assertNotEmpty($actual,'params');
        $connection = TDatabase::getConnection();
        $this->assertNotNull($connection,'Connection');
        $actual = TDatabase::tableExists('tops_mailboxes');
        $this->assert($actual,'table not found');

    }
}
