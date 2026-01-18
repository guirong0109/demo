<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // 1. Force a direct connection to the database
        // Using 127.0.0.1 is more stable for local XAMPP setups
        $db = \Config\Database::connect();

        // 2. Fetch live counts directly from your tables
        // These names must match your phpMyAdmin lowercase table names
        $empCount = $db->table('employees')->countAllResults();
        $stuCount = $db->table('students')->countAllResults();
        $proCount = $db->table('products')->countAllResults();

        // 3. Package data for the cards and charts
        $data = [
            'total_employees' => $empCount,
            'total_students'  => $stuCount,
            'total_products'  => $proCount,
            'title'           => 'Dashboard',
            // This array provides the numbers for the Bar and Area charts
            'graph_data'      => [$empCount, $stuCount, $proCount]
        ];

        // 4. Return the view that you found in Step 1
        return view('dashboard/index', $data);
    }
    public function logout()
    {
        // 1. Access the session service
        $session = \Config\Services::session();

        // 2. Destroy all session data
        $session->destroy();

        // 3. Redirect to the login page or home page
        return redirect()->to(base_url('login')); 
    }
}