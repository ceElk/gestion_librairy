<?php

namespace App\Models;

use App\Core\DbConnect;

class ContactModel extends DbConnect
{
    public function findAll()
    {
        $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
        return $this->fetchAll($sql);
    }
}
