<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class paradise_controller extends Controller
{
    public function paradise_detail(Request $request)
    {
        $paradise_data = DB::select("
            SELECT *
            FROM es_paradise_forest_area
            ORDER BY id, province, district
        ");
        return response()->json($paradise_data);
    }

    public function paradise_file_detail(Request $request)
    {
        $paradise_file_data = DB::select("
            SELECT *
            FROM es_paradise_forest_area_file
            ORDER BY id, paradise_id, file_name
        ");
        return response()->json($paradise_file_data);
    }

    public function add_paradise(Request $request)
    {
        $check = DB::table('es_paradise_forest_area')
            ->where('forest_type', $request->forest_type)
            ->where('province', $request->province)
            ->where('district', $request->district)
            ->where('startdate', $request->startdate);

        if ($check->count()) {
            $success = false;
            $message = 'ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ!';
        } else {

            $newId = DB::table('es_paradise_forest_area')
                ->insertGetId([
                    "ft_code" => $request->ft_code,
                    "forest_type" => $request->forest_type,
                    "province" => $request->province,
                    "district" => $request->district,
                    "startdate" => $request->startdate,
                    "enddate" => $request->enddate,
                    "qty_poles" => $request->qty_poles,
                    "square" => $request->square,
                    "qty_3050cm" => $request->qty_3050cm,
                    "qty_greater_50cm" => $request->qty_greater_50cm,
                    "remark" => $request->remark,
                    'created_at' => now('Asia/Bangkok')->toDateTimeString(),
                    'created_by' => Str::lower(auth()->user()->username)
                ]);

            // Add attachments
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = $newId . '-' . $file->getClientOriginalName();
                    $file->move('assets/images/paradise_file/', $fileName);
                    $fileSize = (round(filesize('assets/images/paradise_file/' . $fileName) / 1024, 0)) . ' KB';

                    DB::table('es_paradise_forest_area_file')
                        ->insert([
                            'paradise_id' => $newId,
                            'file_name' => $file->getClientOriginalName(),
                            'path_name' => $fileName,
                            'file_type' => strtolower($file->getClientOriginalExtension()),
                            'size' => $fileSize
                        ]);
                }
            }

            $success = true;
            $message = 'Insert completed!';
        }
        $response = [
            'success' => $success,
            'message' => $message
        ];
        return response()->json($response);
    }

    public function update_paradise(Request $request)
    {
        DB::table('es_paradise_forest_area')
            ->where('id', $request->id)
            ->update([
                "ft_code" => $request->ft_code,
                "forest_type" => $request->forest_type,
                "province" => $request->province,
                "district" => $request->district,
                "startdate" => $request->startdate,
                "enddate" => $request->enddate,
                "qty_poles" => $request->qty_poles,
                "square" => $request->square,
                "qty_3050cm" => $request->qty_3050cm,
                "qty_greater_50cm" => $request->qty_greater_50cm,
                "remark" => $request->remark,
                'updated_at' => now('Asia/Bangkok')->toDateTimeString(),
                'updated_by' => Str::lower(auth()->user()->username)
            ]);

        // Add attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileName = $request->id . '-' . $file->getClientOriginalName();
                $file->move('assets/images/paradise_file/', $fileName);
                $fileSize = (round(filesize('assets/images/paradise_file/' . $fileName) / 1024, 0)) . ' KB';

                DB::table('es_paradise_forest_area_file')
                    ->insert([
                        'paradise_id' => $request->id,
                        'file_name' => $file->getClientOriginalName(),
                        'path_name' => $fileName,
                        'file_type' => strtolower($file->getClientOriginalExtension()),
                        'size' => $fileSize
                    ]);
            }
        }
    }

    public function delete_paradise(Request $request)
    {
        // DB::table('es_paradise_forest_area_file')
        //     ->where('ceme_id', $request->id)
        //     ->delete();

        DB::table('es_paradise_forest_area')
            ->where('id', $request->id)
            ->delete();

        foreach ($request->fileList as $list) {
            if (file_exists('assets/images/paradise_file/' . $list['path_name'])) {
                unlink('assets/images/paradise_file/' . $list['path_name']);
            };
        };
    }

    public function delete_paradise_file(Request $request)
    {
        DB::table('es_paradise_forest_area_file')
            ->where('id', $request->id)
            ->delete();

        if (file_exists('assets/images/paradise_file/' . $request->path_name)) {
            unlink('assets/images/paradise_file/' . $request->path_name);
        }
    }
}
