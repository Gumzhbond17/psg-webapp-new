<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class download_controller extends Controller
{
    public function affected_file($file){
        return response()->download('assets/images/affected_file/'.$file);
    }

    public function land_file($file){
        return response()->download('assets/images/land_file/'.$file);
    }

    public function building_file($file){
        return response()->download('assets/images/building_file/'.$file);
    }

    public function cemetery_file($file){
        return response()->download('assets/images/cemetery_file/'.$file);
    }

    public function paradise_file($file){
        return response()->download('assets/images/paradise_file/'.$file);
    }
}
