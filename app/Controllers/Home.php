<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index() {
        $db = \Config\Database::connect();
    
        // This will error out if 'employees' doesn't exist in the current DB
        $list = $db->listTables();
    
        echo "<h3>System is looking at Database: " . $db->getDatabase() . "</h3>";
        echo "<h4>Tables found in this DB:</h4>";
        echo "<ul><li>" . implode("</li><li>", $list) . "</li></ul>";
    
        $count = $db->table('employees')->countAllResults();
        die("<hr><b>Total Employees found: " . $count . "</b>");
    }
}