<?php
/**
 * Controller Input Model
 * File: app/controllers/InputModelController.php
 */

class InputModelController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Input Model - Plant A',
            'user' => $_SESSION['user'] ?? null
        ];

        $this->view('input_model/index', $data);
    }
}

