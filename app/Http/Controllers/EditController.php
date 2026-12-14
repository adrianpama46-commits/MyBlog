<?php

namespace App\Http\Controllers;

class EditController extends Controller
{
    public function index($id)
    {
        return view('user.edit', [
            'name' => $id,
            'id' => $id,
        ]);
    }

    public function edit($id)
    {
        return $this->index($id);
    }
}
