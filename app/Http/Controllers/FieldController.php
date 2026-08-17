<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');
        $query = Field::query();

        if ($type) {
            $query->where('type', $type);
        }

        $fields = $query->get();

        return view('home', compact('fields', 'type'));
    }

    public function show(Field $field)
    {
        return view('fields.show', compact('field'));
    }
}
