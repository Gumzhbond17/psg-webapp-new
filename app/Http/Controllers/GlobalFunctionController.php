<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Str;

class GlobalFunctionController extends Controller
{
    public function fetchTable(Request $request){
        $table = $request->table;
        $data = DB::select("
            SELECT *
            FROM $table
        ");
        return response()->json($data);
    }

    public function deleteRecord(Request $request){
        $table = $request->table;
        DB::table($table)
            ->where("id", $request->id)
            ->delete();
    }
}
