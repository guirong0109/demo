<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AjaxModel;

class Ajax extends BaseController
{
    protected $ajax;

    public function __construct() {
        $this->ajax = new AjaxModel();
    }

    public function index() {
        return view('ajax/index', ['title' => 'CRUD Ajax jQuery']);
    }

    public function get_data() {
        if ($this->request->isAJAX()) {
            $data = ['data_products' => $this->ajax->findAll()];
            return $this->response->setJSON(['output' => view('ajax/view_data', $data)]);
        }
    }

    public function get_modal() {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['output' => view('ajax/view_modal')]);
        }
    }

    public function save_data() {
        if ($this->request->isAJAX()) {
            $validation = \Config\Services::validation();
            $rules = $this->validate([
                'name' => 'required|min_length[3]',
                'description' => 'required',
                'price' => 'required|numeric',
                'date' => 'required'
            ]);

            if (!$rules) {
                return $this->response->setJSON(['error' => $validation->getErrors()]);
            }

            $this->ajax->insert([
                'name' => strip_tags($this->request->getPost('name')),
                'description' => strip_tags($this->request->getPost('description')),
                'price' => strip_tags($this->request->getPost('price')),
                'date' => strip_tags($this->request->getPost('date'))
            ]);

            return $this->response->setJSON(['success' => 'Data added successfully']);
        }
    }

    public function get_modal_edit() {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            $data = $this->ajax->find($id);
            return $this->response->setJSON(['output' => view('ajax/view_modal_edit', $data)]);
        }
    }

    public function update_data() {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            $this->ajax->update($id, [
                'name' => strip_tags($this->request->getPost('name')),
                'description' => strip_tags($this->request->getPost('description')),
                'price' => strip_tags($this->request->getPost('price')),
                'date' => strip_tags($this->request->getPost('date'))
            ]);
            return $this->response->setJSON(['success' => 'Data updated successfully']);
        }
    }

    public function delete_data()
	{
    	// 1. Check if the request is actually an Ajax request
    	if ($this->request->isAJAX()) {
        
        	// 2. Get the ID sent from the 'data' part of the Ajax call
        	$id = $this->request->getPost('id'); 

        	// 3. Perform the delete using your Model
        	if ($this->ajax->delete($id)) {
            	$result = [
                	'output' => "Data has been deleted from database"
            	];
        	} else {
            	$result = [
                	'output' => "Error: Database could not delete this item"
            	];
        	}

        	// 4. IMPORTANT: Return JSON so the JavaScript 'success' function triggers
        	return $this->response->setJSON($result); 
    	}
    
    	// If not Ajax, show 404
    	return exit('404 Not Found');
	}
}