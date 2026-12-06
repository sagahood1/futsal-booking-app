<?php

namespace App\Http\Controllers;

use App\Models\Field;

class FieldController extends Controller
{
    public function index()
    {
        $fields = Field::where('status', true)->get();

        return view('fields.index', compact('fields'));
    }
}