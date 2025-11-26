<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class affected_controller2 extends Controller
{
    public function affected_detail(Request $request)
    {
        // $search = '%' . $request->search . '%';
        // $affected_data = DB::table('es_affected_list')
        //     ->orWhere('affected_name1', 'like', $search)
        //     ->orWhere('affected_name2', 'like', $search)
        //     ->orWhere('data_id', 'like', $search)
        //     ->orWhere('province', 'like', $search)
        //     ->orWhere('district', 'like', $search)
        //     ->orWhere('village', 'like', $search)
        //     ->orderBy('affected_name1', 'asc')
        //     ->select('*')
        //     ->paginate(10);

        $affected_data = DB::select("
            SELECT *
            FROM es_affected_list
            ORDER BY affected_id DESC, affected_name1
        ");
        return response()->json($affected_data);
    }

    public function affected_file_detail()
    {
        $affected_file_data = DB::select("
            SELECT *
            FROM es_affected_list_file
            ORDER BY affected_id, file_name
        ");
        return response()->json($affected_file_data);
    }

    public function add_affected(Request $request)
    {
        $check = DB::table('es_affected_list')
            ->where('data_id', $request->data_id);

        $check2 = DB::table('es_affected_list')
            ->where('province', $request->province)
            ->where('district', $request->district)
            ->where('census_no', $request->census_no);

        if ($check->count()) {
            $success = false;
            $message = 'ລະຫັດຂໍ້ມູນນີ້ມີແລ້ວໃນຖານຂໍ້ມູນ';

        } else if ($check2->count()) {
            $success = false;
            $message = 'ເລກທີ່ສຳມະໂນຄົວນີ້ມີແລ້ວໃນຖານຂໍ້ມູນ';

        } else {

            $datetime = now('Asia/Bangkok')->toDateTimeString();
            $username = Str::lower(auth()->user()->username);

            $max = DB::table('es_affected_list')->max('affected_id');
            $newId = $max + 1;

            // Upload photo
            if ($request->hasFile('photo_path')) {
                $filename = $newId . '-' . time() . '.' . $request->photo_path->getClientOriginalExtension();
                $request->photo_path->move('assets/images/affected_people/', $filename);
            } else {
                $filename = null;
            }

            // Add data
            DB::table('es_affected_list')
                ->insert([
                    "affected_id" => $newId,
                    "data_id" => Str::upper($request->data_id),
                    "project" => $request->project,
                    "affected_name1" => $request->affected_name1,
                    "affected_name2" => $request->affected_name2,
                    "interviewee1" => $request->interviewee1,
                    "relationship1" => $request->relationship1,
                    "interviewee2" => $request->interviewee2,
                    "relationship2" => $request->relationship2,
                    "census_no" => $request->census_no,
                    "house_no" => $request->house_no,
                    "house_unit" => $request->house_unit,
                    "province" => $request->province,
                    "district" => $request->district,
                    "village" => $request->village,
                    "phone_no" => $request->phone_no,
                    "photo_path" => $filename,
                    "remarks" => $request->remarks,
                    "interviewer" => $request->interviewer,
                    "interview_date" => $request->interview_date,
                    'created_at' => $datetime,
                    'created_by' => $username
                ]);

            // Add attachments
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = $newId . '-' . $file->getClientOriginalName();
                    $file->move('assets/images/affected_file/', $fileName);
                    $fileSize = (round(filesize('assets/images/affected_file/' . $fileName) / 1024, 0)) . ' KB';

                    DB::table('es_affected_list_file')
                        ->insert([
                            'affected_id' => $newId,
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

    public function update_affected(Request $request)
    {
        $datetime = now('Asia/Bangkok')->toDateTimeString();
        $username = Str::lower(auth()->user()->username);

        if ($request->hasFile('photo_path')) {
            $check = DB::table('es_affected_list')
                ->where('affected_id', $request->affected_id)
                ->first();

            // Delete old photo
            if ($check->photo_path != "" && $check->photo_path != null) {
                if (file_exists('assets/images/affected_people/' . $check->photo_path)) {
                    unlink('assets/images/affected_people/' . $check->photo_path);
                }
            }

            $filename = $request->affected_id . '-' . time() . '.' . $request->photo_path->getClientOriginalExtension();
            $request->photo_path->move('assets/images/affected_people/', $filename);

            DB::table('es_affected_list')
                ->where('affected_id', $request->affected_id)
                ->update([
                    "photo_path" => $filename,
                ]);
        }

        DB::table('es_affected_list')
            ->where('affected_id', $request->affected_id)
            ->update([
                "data_id" => Str::upper($request->data_id),
                "project" => $request->project,
                "affected_name1" => $request->affected_name1,
                "affected_name2" => $request->affected_name2,
                "interviewee1" => $request->interviewee1,
                "relationship1" => $request->relationship1,
                "interviewee2" => $request->interviewee2,
                "relationship2" => $request->relationship2,
                "census_no" => $request->census_no,
                "house_no" => $request->house_no,
                "house_unit" => $request->house_unit,
                "province" => $request->province,
                "district" => $request->district,
                "village" => $request->village,
                "phone_no" => $request->phone_no,
                "remarks" => $request->remarks,
                "interviewer" => $request->interviewer,
                "interview_date" => $request->interview_date,
                'updated_at' => $datetime,
                'updated_by' => $username
            ]);

        // Add attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileName = $request->affected_id . '-' . $file->getClientOriginalName();
                $file->move('assets/images/affected_file/', $fileName);
                $fileSize = (round(filesize('assets/images/affected_file/' . $fileName) / 1024, 0)) . ' KB';

                DB::table('es_affected_list_file')
                    ->insert([
                        'affected_id' => $request->affected_id,
                        'file_name' => $file->getClientOriginalName(),
                        'path_name' => $fileName,
                        'file_type' => strtolower($file->getClientOriginalExtension()),
                        'size' => $fileSize
                    ]);
            }
        }
    }

    public function delete_affected(Request $request)
    {
        $check = DB::table('es_affected_list')
            ->where('affected_id', $request->affected_id)
            ->first();

        // Delete old photo
        if ($check->photo_path != "" && $check->photo_path != null) {
            if (file_exists('assets/images/affected_people/' . $check->photo_path)) {
                unlink('assets/images/affected_people/' . $check->photo_path);
            }
        }

        DB::table('es_affected_list_file')
            ->where('affected_id', $request->affected_id)
            ->delete();

        DB::table('es_affected_list')
            ->where('affected_id', $request->affected_id)
            ->delete();

        foreach ($request->fileList as $list) {
            if (file_exists('assets/images/affected_file/' . $list['path_name'])) {
                unlink('assets/images/affected_file/' . $list['path_name']);
            };
        };
    }

    public function delete_affected_file(Request $request)
    {
        DB::table('es_affected_list_file')
            ->where('id', $request->id)
            ->delete();

        if (file_exists('assets/images/affected_file/' . $request->path_name)) {
            unlink('assets/images/affected_file/' . $request->path_name);
        }
    }

    public function add_land(Request $request)
    {
        $check = DB::table('es_lands')
            ->where('affected_id', $request->affected_id)
            ->where('land_code', $request->land_code);

        if ($check->count()) {
            $success = false;
            $message = 'ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ!';
        } else {

            $datetime = now('Asia/Bangkok')->toDateTimeString();
            $username = Str::lower(auth()->user()->username);
            $newId = DB::table('es_lands')->max('land_id') + 1;

            // Add data
            DB::table('es_lands')
                ->insert([
                    "land_id" => $newId,
                    "affected_id" => $request->affected_id,
                    "land_code" => Str::upper($request->land_code),
                    "land_category" => $request->land_category,
                    "land_type" => $request->land_type,
                    "location" => $request->location,
                    "docs" => $request->docs,
                    "docs_area" => $request->docs_area,
                    "actual_area" => $request->actual_area,
                    "diff_area" => $request->diff_area,
                    "unit_price" => $request->unit_price,
                    "amount" => $request->amount,
                    "remarks" => $request->remarks,
                    'created_at' => $datetime,
                    'created_by' => $username
                ]);

            // Add attachments
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = $newId . '-' . $file->getClientOriginalName();
                    $file->move('assets/images/land_file/', $fileName);
                    $fileSize = (round(filesize('assets/images/land_file/' . $fileName) / 1024, 0)) . ' KB';

                    DB::table('es_lands_file')
                        ->insert([
                            'land_id' => $newId,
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

    public function update_land(Request $request)
    {
        $datetime = now('Asia/Bangkok')->toDateTimeString();
        $username = Str::lower(auth()->user()->username);

        DB::table('es_lands')
            ->where('land_id', $request->land_id)
            ->update([
                "land_code" => Str::upper($request->land_code),
                "land_category" => $request->land_category,
                "land_type" => $request->land_type,
                "location" => $request->location,
                "docs" => $request->docs,
                "docs_area" => $request->docs_area,
                "actual_area" => $request->actual_area,
                "diff_area" => $request->diff_area,
                "unit_price" => $request->unit_price,
                "amount" => $request->amount,
                "remarks" => $request->remarks,
                'updated_at' => $datetime,
                'updated_by' => $username
            ]);

        // Add attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileName = $request->land_id . '-' . $file->getClientOriginalName();
                $file->move('assets/images/land_file/', $fileName);
                $fileSize = (round(filesize('assets/images/land_file/' . $fileName) / 1024, 0)) . ' KB';

                DB::table('es_lands_file')
                    ->insert([
                        'land_id' => $request->land_id,
                        'file_name' => $file->getClientOriginalName(),
                        'path_name' => $fileName,
                        'file_type' => strtolower($file->getClientOriginalExtension()),
                        'size' => $fileSize
                    ]);
            }
        }
    }

    public function delete_land(Request $request)
    {
        DB::table('es_lands_file')
            ->where('land_id', $request->land_id)
            ->delete();

        DB::table('es_lands')
            ->where('land_id', $request->land_id)
            ->delete();

        foreach ($request->fileList as $list) {
            if (file_exists('assets/images/land_file/' . $list['path_name'])) {
                unlink('assets/images/land_file/' . $list['path_name']);
            };
        };
    }

    public function delete_land_file(Request $request)
    {
        DB::table('es_lands_file')
            ->where('id', $request->id)
            ->delete();

        if (file_exists('assets/images/land_file/' . $request->path_name)) {
            unlink('assets/images/land_file/' . $request->path_name);
        }
    }



    public function building_data()
    {
        $building = DB::select("
            SELECT *
            FROM es_building
            ORDER BY affected_id, building_id
        ");
        return response()->json($building);
    }

    public function add_building(Request $request)
    {
        $building = $request->building;
        $datetime = now('Asia/Bangkok')->toDateTimeString();
        $username = Str::lower(auth()->user()->username);
        $newId = DB::table('es_building')->max('building_id') + 1;

        // Add building
        DB::table('es_building')
        ->insert([
            "building_id" => $newId,
            "affected_id" => $request->affectedId,
            "building_type" => $building["building_type"],
            "built_year" => $building["built_year"],
            "width" => $building["width"],
            "length" => $building["length"],
            "height" => $building["height"],
            "floors" => $building["floors"],
            "materials" => implode(', ', $building['materials']),
            "condition" => $building["condition"],
            "amount" => $building["amount"],
            "remarks" => $building["remarks"],
            'created_at' => $datetime,
            'created_by' => $username
        ]);

        // Add building detail
        foreach($request->buildingDetail as $item) {
            DB::table('es_building_detail')
            ->insert([
                "building_id" => $newId,
                "floor_name" => $item["floor_name"],
                "item" => $item["item"],
                "detail" => $item["detail"],
                "unit" => $item["unit"],
                "unit_price" => $item["unit_price"],
                "amount" => $item["amount"],
                "remarks" => $item["remarks"],
                'created_at' => $datetime,
                'created_by' => $username
            ]);

        }

        $success = true;
        $message = 'Insert completed!';

        $response = [
            'success' => $success,
            'message' => $message
        ];
        return response()->json($response);
    }

    public function update_building(Request $request)
    {
        DB::table('es_building')
        ->where('building_id', $request->building_id)
        ->update([
            "building_type" => $request->building_type,
            "built_year" => $request->built_year,
            "width" => $request->width,
            "length" => $request->length,
            "height" => $request->height,
            "floors" => $request->floors,
            "materials" => implode(', ', $request->materials),
            "condition" => $request->condition,
            "amount" => $request->amount,
            "remarks" => $request->remarks,
            'updated_at' => now('Asia/Bangkok')->toDateTimeString(),
            'updated_by' => Str::lower(auth()->user()->username)
        ]);
    }

    public function delete_building(Request $request)
    {
        DB::table('es_building')
            ->where('building_id', $request->building_id)
            ->delete();
    }

    public function building_detail_data()
    {
        $building_detail = DB::select("
            SELECT 
                a.building_type, b.*
            FROM 
                es_building a, 
                es_building_detail b
            WHERE 
                a.building_id = b.building_id
            ORDER BY 
                a.building_id, b.floor_name
        ");
        return response()->json($building_detail);
    }
    
    public function add_building_detail(Request $request)
    {
        foreach($request->buildingDetail as $item) {
            DB::table('es_building_detail')
            ->insert([
                "building_id" => $item["building_id"],
                "floor_name" => $item["floor_name"],
                "item" => $item["item"],
                "detail" => $item["detail"],
                "unit" => $item["unit"],
                "unit_price" => $item["unit_price"],
                "amount" => $item["amount"],
                "remarks" => $item["remarks"],
                'created_at' => now('Asia/Bangkok')->toDateTimeString(),
                'created_by' => Str::lower(auth()->user()->username)
            ]);

            $success = true;
            $message = 'Insert completed!';
        }
        $response = [
            'success' => $success,
            'message' => $message
        ];
        return response()->json($response);
    }

    public function update_building_detail(Request $request)
    {
        DB::table('es_building_detail')
        ->where('id', $request->id)
        ->update([
            "floor_name" => $request->floor_name,
            "item" => $request->item,
            "detail" => $request->detail,
            "unit" => $request->unit,
            "unit_price" => $request->unit_price,
            "amount" => $request->amount,
            "remarks" => $request->remarks,
            'updated_at' => now('Asia/Bangkok')->toDateTimeString(),
            'updated_by' => Str::lower(auth()->user()->username)
        ]);
    }

    public function delete_building_detail(Request $request)
    {
        DB::table('es_building_detail')
            ->where('id', $request->id)
            ->delete();
    }

    // CRUD Tree
    public function tree_detail()
    {
        $tree = DB::select("
            SELECT *
            FROM es_trees
            ORDER BY affected_id
        ");
        return response()->json($tree);
    }

    public function add_tree(Request $request)
    {
        foreach ($request->treeList as $item) {
            DB::table('es_trees')
                ->insert([
                    "affected_id" => $request->affectedId,
                    "tree_category" => $item["tree_category"],
                    "tree_item" => $item["tree_item"],
                    "unit" => $item["unit"],
                    "qty" => $item["qty"],
                    "unit_price" => $item["unit_price"],
                    "amount" => $item["amount"],
                    "remarks" => $item["remarks"],
                    'created_at' => now('Asia/Bangkok')->toDateTimeString(),
                    'created_by' => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = 'Insert completed!';
        }
        $response = [
            'success' => $success,
            'message' => $message
        ];
        return response()->json($response);
    }

    public function update_tree(Request $request)
    {
        $datetime = now('Asia/Bangkok')->toDateTimeString();
        $username = Str::lower(auth()->user()->username);

        DB::table('es_trees')
            ->where('id', $request->id)
            ->update([
                "tree_category" => $request->tree_category,
                "tree_item" => $request->tree_item,
                "unit" => $request->unit,
                "qty" => $request->qty,
                "unit_price" => $request->unit_price,
                "amount" => $request->amount,
                "remarks" => $request->remarks,
                'updated_at' => $datetime,
                'updated_by' => $username
            ]);
    }

    public function delete_tree(Request $request)
    {
        DB::table('es_trees')
            ->where('id', $request->id)
            ->delete();
    }

    // CRUD Plant
    public function plant_detail()
    {
        $plant = DB::select("
            SELECT *
            FROM es_plants
            ORDER BY affected_id
        ");
        return response()->json($plant);
    }

    public function add_plant(Request $request)
    {
        foreach ($request->plantList as $item) {
            DB::table('es_plants')
                ->insert([
                    "affected_id" => $request->affectedId,
                    "plant_category" => $item["plant_category"],
                    "plant_item" => $item["plant_item"],
                    "unit" => $item["unit"],
                    "qty" => $item["qty"],
                    "unit_price" => $item["unit_price"],
                    "amount" => $item["amount"],
                    "remarks" => $item["remarks"],
                    'created_at' => now('Asia/Bangkok')->toDateTimeString(),
                    'created_by' => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = 'Insert completed!';
        }
        $response = [
            'success' => $success,
            'message' => $message
        ];
        return response()->json($response);
    }

    public function update_plant(Request $request)
    {
        $datetime = now('Asia/Bangkok')->toDateTimeString();
        $username = Str::lower(auth()->user()->username);

        DB::table('es_plants')
            ->where('id', $request->id)
            ->update([
                "plant_category" => $request->plant_category,
                "plant_item" => $request->plant_item,
                "unit" => $request->unit,
                "qty" => $request->qty,
                "unit_price" => $request->unit_price,
                "amount" => $request->amount,
                "remarks" => $request->remarks,
                'updated_at' => $datetime,
                'updated_by' => $username
            ]);
    }

    public function delete_plant(Request $request)
    {
        DB::table('es_plants')
            ->where('id', $request->id)
            ->delete();
    }

    public function rice_field_product_detail()
    {
        $rice_field_product_data = DB::select("
            SELECT *
            FROM es_rice_field_product
            ORDER BY affected_id, rice_field
        ");
        return response()->json($rice_field_product_data);
    }

    public function add_rice_field_product(Request $request)
    {
        $check = DB::table('es_rice_field_product')
            ->where('affected_id', $request->affected_id)
            ->where('rice_field', $request->rice_field);

        if ($check->count()) {
            $success = false;
            $message = 'ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ!';
        } else {

            DB::table('es_rice_field_product')
                ->insert([
                    "affected_id" => $request->affected_id,
                    "rice_field" => $request->rice_field,
                    "actual_area_ha" => $request->actual_area_ha,
                    "actual_area_m2" => $request->actual_area_m2,
                    "product_t_ha_y" => $request->product_t_ha_y,
                    "unit_price_t" => $request->unit_price_t,
                    "recovery_period_y" => $request->recovery_period_y,
                    "amount" => $request->amount,
                    "remarks" => $request->remarks,
                    'created_at' => now('Asia/Bangkok')->toDateTimeString(),
                    'created_by' => Str::lower(auth()->user()->username)
                ]);


            $success = true;
            $message = 'Insert completed!';
        }
        $response = [
            'success' => $success,
            'message' => $message
        ];
        return response()->json($response);
    }

    public function update_rice_field_product(Request $request)
    {
        DB::table('es_rice_field_product')
        ->where('id', $request->id)
        ->update([
            "rice_field" => $request->rice_field,
            "actual_area_ha" => $request->actual_area_ha,
            "actual_area_m2" => $request->actual_area_m2,
            "product_t_ha_y" => $request->product_t_ha_y,
            "unit_price_t" => $request->unit_price_t,
            "recovery_period_y" => $request->recovery_period_y,
            "amount" => $request->amount,
            "remarks" => $request->remarks,
            'updated_at' => now('Asia/Bangkok')->toDateTimeString(),
            'updated_by' => Str::lower(auth()->user()->username)
        ]);
    }

    public function delete_rice_field_product(Request $request)
    {
        DB::table('es_rice_field_product')
            ->where('id', $request->id)
            ->delete();
    }

}
