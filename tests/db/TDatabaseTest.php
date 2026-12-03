<?php

namespace db;

use Tops\db\TDatabase;
use PHPUnit\Framework\TestCase;

class TDatabaseTest extends TestCase
{
    private function getUnitTestConnection( $id = null)
    {
        $actual = TDatabase::getConnectionParams();
        $this->assertNotEmpty($actual);
        $connection = TDatabase::getConnection($id);
        $this->assertNotNull($connection);
        return $connection;
    }

    public function testGetDefaultConnection()
    {
        $connection = $this->getUnitTestConnection(null);
        $actual = TDatabase::tableExists('tops_mailboxes');
        $this->assertTrue($actual);
    }


}
