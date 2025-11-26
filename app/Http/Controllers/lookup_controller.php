<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class lookup_controller extends Controller
{
    public function lookup_detail(Request $request)
    {
        $table_name = "es_lkp_".$request->table_name;
        $sort_by = match ($request->table_name) {
            'code' => 'category, code',
            'roster_code' => 'a_code',
            default => $request->table_name.'_en',
        };

        $lookup_data = DB::select("
            SELECT *
            FROM
                $table_name
        ");
        return response()->json($lookup_data);
    }

    public function price_detail(Request $request)
    {
        $table_name = "es_price_".$request->table_name;
        $srt2 = "item, CASE WHEN type = N'ປູກໃໝ່' THEN 0 WHEN type = N'ໃຫ້ຜົນຜະລິດ' THEN 6 WHEN type = N'>20 ຊມ' THEN 7 ELSE 1 END";

        $sort_by = match ($request->table_name) {
            'land' => 'category',
            'rice_product' => 'province',
            'building' => 'id',
            default => $srt2,
        };

        $price_data = DB::select("
            SELECT *
            FROM
                $table_name
            ORDER BY $sort_by
        ");
        return response()->json($price_data);
    }

    public function forest_type_detail()
    {
        $forest_type_data = DB::select("
            SELECT *
            FROM es_lkp_forest_type
            ORDER BY id
        ");
        return response()->json($forest_type_data);
    }

    public function province_detail()
    {
        $province_data = DB::select("
            SELECT *
            FROM es_lkp_province
            ORDER BY province_la
        ");
        return response()->json($province_data);
    }

    public function district_detail()
    {
        $district_data = DB::select("
            SELECT
                a.province_en,
                a.province_la,
                b.*
            FROM
                es_lkp_province a,
                es_lkp_district b
            WHERE
                a.id = b.province_id
            ORDER BY
                a.id, b.district_la
        ");
        return response()->json($district_data);
    }

    public function village_detail()
    {
        $village_data = DB::select("
            SELECT
                a.province_en,
                a.province_la,
                b.district_en,
                b.district_la,
                c.*
            FROM
                es_lkp_province a,
                es_lkp_district b,
                es_lkp_village c
            WHERE
                a.id = b.province_id
                AND b.id = c.district_id
            ORDER BY
                a.id, b.district_la, c.village_la
        ");
        return response()->json($village_data);
    }

    public function code_detail()
    {
        $lookup_data = DB::select("
            SELECT *
            FROM es_lkp_code
            ORDER BY category, code
        ");
        return response()->json($lookup_data);
    }

    public function land_unit_price_detail()
    {
        $land_unit_price_data = DB::select("
            SELECT *
            FROM es_price_land
            ORDER BY province
        ");
        return response()->json($land_unit_price_data);
    }

    public function agricultural_tree_unit_price_detail()
    {
        $agricultural_tree = DB::select("
            SELECT *
            FROM es_price_agricultural_tree
            ORDER BY province
        ");
        return response()->json($agricultural_tree);
    }

    public function industry_tree_unit_price_detail()
    {
        $industry_tree = DB::select("
            SELECT *
            FROM es_price_industrial_tree
            ORDER BY province
        ");
        return response()->json($industry_tree);
    }

    public function plant_unit_price_detail()
    {
        $industry_tree = DB::select("
            SELECT *
            FROM es_price_starch_plant
            ORDER BY province, category, item
        ");
        return response()->json($industry_tree);
    }

    public function unit_price_detail()
    {
        $unit_price = DB::select("
            SELECT *
            FROM es_lkp_unit_price
            ORDER BY province
        ");
        return response()->json($unit_price);
    }

    public function rice_product_unit_price_detail()
    {
        $rice_product_unit_price = DB::select("
            SELECT *
            FROM es_price_rice_product
            ORDER BY province, district
        ");
        return response()->json($rice_product_unit_price);
    }

    public function add_code(Request $request)
    {
        $check = DB::table("es_lkp_code")
            ->where("category", $request->category)
            ->where("code", $request->code);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_lkp_code")
                ->insert([
                    "category" => $request->category,
                    "code" => $request->code,
                    "descr" => $request->descr,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_code(Request $request)
    {
        DB::table("es_lkp_code")
        ->where("id", $request->id)
        ->update([
            "category" => $request->category,
            "code" => $request->code,
            "descr" => $request->descr,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function add_province(Request $request)
    {
        $check = DB::table("es_lkp_province")
            ->where("province", $request->province);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_lkp_province")
                ->insert([
                    "province" => $request->province,
                    "province_code" => $request->province_code,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_province(Request $request)
    {
        DB::table("es_lkp_province")
        ->where("id", $request->id)
        ->update([
            "province" => $request->province,
            "province_code" => $request->province_code,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function add_district(Request $request)
    {
        $check = DB::table("es_lkp_district")
            ->where("province", $request->province)
            ->where("district", $request->district);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_lkp_district")
                ->insert([
                    "province" => $request->province,
                    "district" => $request->district,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_district(Request $request)
    {
        DB::table("es_lkp_district")
        ->where("id", $request->id)
        ->update([
            "province" => $request->province,
            "district" => $request->district,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function add_village(Request $request)
    {
        $check = DB::table("es_lkp_village")
            ->where("province", $request->province)
            ->where("district", $request->district)
            ->where("village", $request->village);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_lkp_village")
                ->insert([
                    "province" => $request->province,
                    "district" => $request->district,
                    "village" => $request->village,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_village(Request $request)
    {
        DB::table("es_lkp_village")
        ->where("id", $request->id)
        ->update([
            "province" => $request->province,
            "district" => $request->district,
            "village" => $request->village,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function add_land_unit_price(Request $request)
    {
        $check = DB::table("es_price_land")
            ->where("province", $request->province)
            ->where("category", $request->category)
            ->where("land_type", $request->land_type)
            ->where("location", $request->location)
            ->where("docs_type", $request->docs_type);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_price_land")
                ->insert([
                    "province" => $request->province,
                    "category" => $request->category,
                    "land_type" => $request->land_type,
                    "location" => $request->location,
                    "docs_type" => $request->docs_type,
                    "unit" => $request->unit,
                    "unit_price" => $request->unit_price,
                    "remark" => $request->remark,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_land_unit_price(Request $request)
    {
        DB::table("es_price_land")
        ->where("id", $request->id)
        ->update([
            "province" => $request->province,
            "category" => $request->category,
            "land_type" => $request->land_type,
            "location" => $request->location,
            "docs_type" => $request->docs_type,
            "unit" => $request->unit,
            "unit_price" => $request->unit_price,
            "remark" => $request->remark,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function add_agricultural_tree_unit_price(Request $request)
    {
        $check = DB::table("es_lkp_agricultural_tree_unit_price")
            ->where("province", $request->province)
            ->where("category", $request->category)
            ->where("item", $request->item);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_lkp_agricultural_tree_unit_price")
                ->insert([
                    "province" => $request->province,
                    "category" => $request->category,
                    "item" => $request->item,
                    "hole_cost" => $request->hole_cost,
                    "seedling_cost" => $request->seedling_cost,
                    "maintain_cost" => $request->maintain_cost,
                    "maintain_y" => $request->maintain_y,
                    "compensation_y" => $request->compensation_y,
                    "product_kg_y" => $request->product_kg_y,
                    "price_kg" => $request->price_kg,
                    "unit" => $request->unit,
                    "unit_price" => $request->unit_price,
                    "remarks" => $request->remarks,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_agricultural_tree_unit_price(Request $request)
    {
        DB::table("es_lkp_agricultural_tree_unit_price")
        ->where("id", $request->id)
        ->update([
            "province" => $request->province,
            "category" => $request->category,
            "item" => $request->item,
            "hole_cost" => $request->hole_cost,
            "seedling_cost" => $request->seedling_cost,
            "maintain_cost" => $request->maintain_cost,
            "maintain_y" => $request->maintain_y,
            "compensation_y" => $request->compensation_y,
            "product_kg_y" => $request->product_kg_y,
            "price_kg" => $request->price_kg,
            "unit" => $request->unit,
            "unit_price" => $request->unit_price,
            "remarks" => $request->remarks,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function add_industry_tree_unit_price(Request $request)
    {
        $check = DB::table("es_lkp_industry_tree_unit_price")
            ->where("province", $request->province)
            ->where("category", $request->category)
            ->where("item", $request->item)
            ->where("age", $request->age);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_lkp_industry_tree_unit_price")
                ->insert([
                    "province" => $request->province,
                    "category" => $request->category,
                    "item" => $request->item,
                    "hole_cost" => $request->hole_cost,
                    "seedling_cost" => $request->seedling_cost,
                    "maintain_cost" => $request->maintain_cost,
                    "unit" => $request->unit,
                    "unit_price" => $request->unit_price,
                    "remarks" => $request->remarks,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_industry_tree_unit_price(Request $request)
    {
        DB::table("es_lkp_industry_tree_unit_price")
        ->where("id", $request->id)
        ->update([
            "province" => $request->province,
            "category" => $request->category,
            "item" => $request->item,
            "hole_cost" => $request->hole_cost,
            "seedling_cost" => $request->seedling_cost,
            "maintain_cost" => $request->maintain_cost,
            "unit" => $request->unit,
            "unit_price" => $request->unit_price,
            "remarks" => $request->remarks,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function add_unit_price(Request $request)
    {
        $check = DB::table("es_lkp_unit_price")
            ->where("province", $request->province)
            ->where("category", $request->category)
            ->where("item", $request->item);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_lkp_unit_price")
                ->insert([
                    "province" => $request->province,
                    "category" => $request->category,
                    "item" => $request->item,
                    "unit" => $request->unit,
                    "unit_price" => $request->unit_price,
                    "remarks" => $request->remarks,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_unit_price(Request $request)
    {
        DB::table("es_lkp_unit_price")
        ->where("id", $request->id)
        ->update([
            "province" => $request->province,
            "category" => $request->category,
            "item" => $request->item,
            "unit" => $request->unit,
            "unit_price" => $request->unit_price,
            "remarks" => $request->remarks,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function add_plant_unit_price(Request $request)
    {
        $check = DB::table("es_lkp_plant_unit_price")
            ->where("province", $request->province)
            ->where("category", $request->category)
            ->where("item", $request->item);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_lkp_plant_unit_price")
                ->insert([
                    "province" => $request->province,
                    "category" => $request->category,
                    "item" => $request->item,
                    "unit" => $request->unit,
                    "unit_price" => $request->unit_price,
                    "remarks" => $request->remarks,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_plant_unit_price(Request $request)
    {
        DB::table("es_lkp_plant_unit_price")
        ->where("id", $request->id)
        ->update([
            "province" => $request->province,
            "category" => $request->category,
            "item" => $request->item,
            "unit" => $request->unit,
            "unit_price" => $request->unit_price,
            "remarks" => $request->remarks,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function add_rice_product_unit_price(Request $request)
    {
        $check = DB::table("es_lkp_rice_product_unit_price")
            ->where("province", $request->province)
            ->where("district", $request->district)
            ->where("rice_field", $request->rice_field);

        if ($check->count()) {
            $success = false;
            $message = "ເພີ່ມຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)";
        } else {

            DB::table("es_lkp_rice_product_unit_price")
                ->insert([
                    "province" => $request->province,
                    "district" => $request->district,
                    "rice_field" => $request->rice_field,
                    "product_t_ha_y" => $request->product_t_ha_y,
                    "unit_price_t" => $request->unit_price_t,
                    "recovery_period_y" => $request->recovery_period_y,
                    "remarks" => $request->remarks,
                    "active" => $request->active,
                    "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);

            $success = true;
            $message = "Insert completed!";
        }
        $response = [
            "success" => $success,
            "message" => $message
        ];
        return response()->json($response);
    }

    public function update_rice_product_unit_price(Request $request)
    {
        DB::table("es_lkp_rice_product_unit_price")
        ->where("id", $request->id)
        ->update([
            "province" => $request->province,
            "district" => $request->district,
            "rice_field" => $request->rice_field,
            "product_t_ha_y" => $request->product_t_ha_y,
            "unit_price_t" => $request->unit_price_t,
            "recovery_period_y" => $request->recovery_period_y,
            "remarks" => $request->remarks,
            "active" => $request->active,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function delete_record(Request $request)
    {
        $table = "es_lkp_".$request->table;
        DB::table($table)
            ->where("id", $request->id)
            ->delete();
    }
}
