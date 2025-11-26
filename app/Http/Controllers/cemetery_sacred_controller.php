<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class cemetery_sacred_controller extends Controller
{
    public function cemetery_detail(Request $request)
    {
        $cemetery_data = DB::select("
            SELECT *
            FROM es_cemetery_sacred
            ORDER BY province, district, village
        ");
        return response()->json($cemetery_data);
    }

    public function cemetery_file_detail(Request $request)
    {
        $cemetery_file_data = DB::select("
            SELECT *
            FROM es_cemetery_sacred_file
            ORDER BY cemetery_id, file_name
        ");
        return response()->json($cemetery_file_data);
    }

    public function add_cemetery(Request $request)
    {
        $check = DB::table('es_cemetery_sacred')
            ->where('province', $request->province)
            ->where('district', $request->district)
            ->where('village', $request->village)
            ->where('date', $request->date)
            ->where('item', $request->item);

        if ($check->count()) {
            $success = false;
            $message = 'ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ!';
        } else {

            $newId = DB::table('es_cemetery_sacred')->max('id') + 1;
            DB::table('es_cemetery_sacred')
            ->insert([
                "id" => $newId,
                "province" => $request->province,
                "district" => $request->district,
                "village" => $request->village,
                "date" => $request->date,
                "item" => $request->item,
                "unit" => $request->unit,
                "qty" => $request->qty,
                "unit_price" => $request->unit_price,
                "amount" => $request->amount,
                "remarks" => $request->remarks,
                'created_at' => now('Asia/Bangkok')->toDateTimeString(),
                'created_by' => Str::lower(auth()->user()->username)
            ]);

            // Add attachments
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = $newId . '-' . $file->getClientOriginalName();
                    $file->move('assets/images/cemetery_file/', $fileName);
                    $fileSize = (round(filesize('assets/images/cemetery_file/' . $fileName) / 1024, 0)) . ' KB';

                    DB::table('es_cemetery_sacred_file')
                        ->insert([
                            'cemetery_id' => $newId,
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

    public function update_cemetery(Request $request)
    {
        DB::table('es_cemetery_sacred')
        ->where('id', $request->id)
        ->update([
            "province" => $request->province,
            "district" => $request->district,
            "village" => $request->village,
            "date" => $request->date,
            "item" => $request->item,
            "unit" => $request->unit,
            "qty" => $request->qty,
            "unit_price" => $request->unit_price,
            "amount" => $request->amount,
            "remarks" => $request->remarks,
            'updated_at' => now('Asia/Bangkok')->toDateTimeString(),
            'updated_by' => Str::lower(auth()->user()->username)
        ]);

        // Add attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileName = $request->id . '-' . $file->getClientOriginalName();
                $file->move('assets/images/cemetery_file/', $fileName);
                $fileSize = (round(filesize('assets/images/cemetery_file/' . $fileName) / 1024, 0)) . ' KB';

                DB::table('es_cemetery_sacred_file')
                    ->insert([
                        'cemetery_id' => $request->id,
                        'file_name' => $file->getClientOriginalName(),
                        'path_name' => $fileName,
                        'file_type' => strtolower($file->getClientOriginalExtension()),
                        'size' => $fileSize
                    ]);
            }
        }
    }

    public function delete_cemetery(Request $request)
    {
        // DB::table('es_cemetery_sacred_file')
        //     ->where('ceme_id', $request->id)
        //     ->delete();

        DB::table('es_cemetery_sacred')
            ->where('id', $request->id)
            ->delete();

        foreach ($request->fileList as $list) {
            if (file_exists('assets/images/cemetery_file/' . $list['path_name'])) {
                unlink('assets/images/cemetery_file/' . $list['path_name']);
            };
        };
    }

    public function delete_cemetery_file(Request $request)
    {
        DB::table('es_cemetery_sacred_file')
            ->where('id', $request->id)
            ->delete();

        if (file_exists('assets/images/cemetery_file/' . $request->path_name)) {
            unlink('assets/images/cemetery_file/' . $request->path_name);
        }
    }
}
