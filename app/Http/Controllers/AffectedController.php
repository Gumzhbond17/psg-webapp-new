<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AffectedController extends Controller
{
    // 1. Define private properties to store the processed SQL lists
    private string $affectedTypeList;
    private string $provinceList;
    private string $districtList;

    /**
     * Constructor: Runs before any controller method.
     */
    public function __construct(Request $request)
    {
        // 2. Process the incoming request data and store it in properties.
        // We ensure the request parameters exist before processing them.

        $this->affectedTypeList = toSqlInList($request->input('affectedType', ''));
        $this->provinceList = toSqlInList($request->input('province', ''));
        $this->districtList = toSqlInList($request->input('district', ''));

        // Optional: If you want to require the data, you can add middleware here
        // using $this->middleware(...) but constructor is fine for setting properties.
    }

    public function districtLookup()
    {
        $district = DB::select("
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
        return response()->json($district);
    }

    public function villageLookup()
    {
        $village = DB::select("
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
        return response()->json($village);
    }

    public function affectedData()
    {
        // $affectedType = toSqlInList($request->affectedType);
        // $province = toSqlInList($request->province);
        // $district = toSqlInList($request->district);
        // echo $province;

        $affected = DB::select("
            SELECT
                *
            FROM
                es_affected_name
            WHERE
                residence_note IN({$this->affectedTypeList})
                AND affected_province IN({$this->provinceList})
                AND affected_district IN({$this->districtList})
            ORDER BY
                affected_id DESC
        ");
        return response()->json($affected);
    }

    public function affectedFileData()
    {
        $affectedFile = DB::select("
            SELECT
                b.*
            FROM
                es_affected_name a
                INNER JOIN es_affected_name_file b ON b.affected_id = a.affected_id
            WHERE
                a.residence_note IN({$this->affectedTypeList})
                AND a.affected_province IN({$this->provinceList})
                AND a.affected_district IN({$this->districtList})
            ORDER BY
                a.affected_id,
                b.file_name
        ");
        return response()->json($affectedFile);
    }

    public function addAffected(Request $request)
    {
        $check = DB::table('es_affected_name')
            ->where('data_id', $request->data_id);

        $check2 = DB::table('es_affected_name')
            ->where('affected_province', $request->affected_province)
            ->where('affected_district', $request->affected_district)
            ->where('affected_village', $request->affected_village)
            ->where('affected_fullname_1st', $request->affected_fullname_1st);

        if ($check->count()) {
            $success = false;
            $message = 'ລະຫັດຂໍ້ມູນນີ້ມີແລ້ວໃນຖານຂໍ້ມູນ';

         } else if ($check2->count()) {
            $success = false;
            $message = 'ຊື່ຜູ້ຖືກຜົນກະທົບນີ້ມີແລ້ວໃນຖານຂໍ້ມູນ';

        } else {

            $newId = DB::table('es_affected_name')->max('affected_id') + 1;

            // Upload photo
            if ($request->hasFile('photo')) {
                $filename = $newId . '-' . time() . '.' . $request->photo->getClientOriginalExtension();
                $request->photo->move('assets/images/affected_people/', $filename);
            } else {
                $filename = null;
            }

            // Add data
            DB::table('es_affected_name')
            ->insert([
                "affected_id" => $newId,
                "data_id" => Str::upper($request->data_id),
                "affected_project" => $request->affected_project,
                "affected_village" => $request->affected_village,
                "affected_district" => $request->affected_district,
                "affected_province" => $request->affected_province,
                "affected_fullname_1st" => $request->affected_fullname_1st,
                "affected_fullname_2nd" => $request->affected_fullname_2nd,
                "interviewee_1st" => $request->interviewee_1st,
                "relationship_1st" => $request->relationship_1st,
                "interviewee_2nd" => $request->interviewee_2nd,
                "relationship_2nd" => $request->relationship_2nd,
                "residence_note" => $request->residence_note,
                "residence_village" => $request->residence_village,
                "residence_district" => $request->residence_district,
                "residence_province" => $request->residence_province,
                "residence_house_unit" => $request->residence_house_unit,
                "residence_house_no" => $request->residence_house_no,
                "residence_census_no" => Str::upper($request->residence_census_no),
                "phone_no" => $request->phone_no,
                "photo" => $filename,
                "interviewer" => $request->interviewer,
                "interview_date" => $request->interview_date,
                "remark" => $request->remark,
                "bank_name" => $request->bank_name,
                "account_name" => $request->account_name,
                "account_no" => $request->account_no,
                "created_at" => now('Asia/Bangkok')->toDateTimeString(),
                "created_by" => Str::lower(auth()->user()->username)
            ]);

            // Add attachments
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = $newId . '-' . $file->getClientOriginalName();
                    $file->move('assets/images/affected_file/', $fileName);
                    $fileSize = (round(filesize('assets/images/affected_file/' . $fileName) / 1024, 0)) . ' KB';

                    DB::table('es_affected_name_file')
                        ->insert([
                            'affected_id' => $newId,
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $fileName,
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

    public function updateAffected(Request $request)
    {
        if ($request->hasFile('photo')) {
            $check = DB::table('es_affected_name')
                ->where('affected_id', $request->affected_id)
                ->first();

            // Delete old photo
            if ($check->photo != "" && $check->photo != null) {
                if (file_exists('assets/images/affected_people/' . $check->photo)) {
                    unlink('assets/images/affected_people/' . $check->photo);
                }
            }

            $filename = $request->affected_id . '-' . time() . '.' . $request->photo->getClientOriginalExtension();
            $request->photo->move('assets/images/affected_people/', $filename);

            DB::table('es_affected_name')
                ->where('affected_id', $request->affected_id)
                ->update([
                    "photo" => $filename,
                ]);
        }

        DB::table('es_affected_name')
        ->where('affected_id', $request->affected_id)
        ->update([
            "data_id" => Str::upper($request->data_id),
            "affected_project" => $request->affected_project,
            "affected_village" => $request->affected_village,
            "affected_district" => $request->affected_district,
            "affected_province" => $request->affected_province,
            "affected_fullname_1st" => $request->affected_fullname_1st,
            "affected_fullname_2nd" => $request->affected_fullname_2nd,
            "interviewee_1st" => $request->interviewee_1st,
            "relationship_1st" => $request->relationship_1st,
            "interviewee_2nd" => $request->interviewee_2nd,
            "relationship_2nd" => $request->relationship_2nd,
            "residence_note" => $request->residence_note,
            "residence_village" => $request->residence_village,
            "residence_district" => $request->residence_district,
            "residence_province" => $request->residence_province,
            "residence_house_unit" => $request->residence_house_unit,
            "residence_house_no" => $request->residence_house_no,
            "residence_census_no" => Str::upper($request->residence_census_no),
            "phone_no" => $request->phone_no,
            "interviewer" => $request->interviewer,
            "interview_date" => $request->interview_date,
            "remark" => $request->remark,
            "bank_name" => $request->bank_name,
            "account_name" => $request->account_name,
            "account_no" => $request->account_no,
            "updated_at" => now('Asia/Bangkok')->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);

        // Add attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileName = $request->affected_id . '-' . $file->getClientOriginalName();
                $file->move('assets/images/affected_file/', $fileName);
                $fileSize = (round(filesize('assets/images/affected_file/' . $fileName) / 1024, 0)) . ' KB';

                DB::table('es_affected_name_file')
                ->insert([
                    'affected_id' => $request->affected_id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $fileName,
                    'file_type' => strtolower($file->getClientOriginalExtension()),
                    'size' => $fileSize
                ]);
            }
        }
    }

    public function deleteAffected(Request $request)
    {
        $check = DB::table('es_affected_name')
            ->where('affected_id', $request->affected_id)
            ->first();

        // Delete old photo
        if ($check->photo != "" && $check->photo != null) {
            if (file_exists('assets/images/affected_people/' . $check->photo)) {
                unlink('assets/images/affected_people/' . $check->photo);
            }
        }

        DB::table('es_affected_name_file')
            ->where('affected_id', $request->affected_id)
            ->delete();

        DB::table('es_affected_name')
            ->where('affected_id', $request->affected_id)
            ->delete();

        foreach ($request->fileList as $list) {
            if (file_exists('assets/images/affected_file/' . $list['file_path'])) {
                unlink('assets/images/affected_file/' . $list['file_path']);
            };
        };
    }

    public function deleteAffectedFile(Request $request)
    {
        DB::table('es_affected_name_file')
            ->where('id', $request->id)
            ->delete();

        if (file_exists('assets/images/affected_file/' . $request->file_path)) {
            unlink('assets/images/affected_file/' . $request->file_path);
        }
    }

    public function landData()
    {
        $land = DB::select("
            SELECT
                b.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
            WHERE
                a.residence_note IN({$this->affectedTypeList})
                AND a.affected_province IN({$this->provinceList})
                AND a.affected_district IN({$this->districtList})
            ORDER BY
                a.affected_id,
                b.land_id
        ");
        return response()->json($land);
    }

    public function landFileData()
    {
        $landFile = DB::select("
            SELECT
                c.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
                INNER JOIN dbo.es_land_file c ON c.land_id = b.land_id
            WHERE
                a.residence_note IN({$this->affectedTypeList})
                AND a.affected_province IN({$this->provinceList})
                AND a.affected_district IN({$this->districtList})
            ORDER BY
                a.affected_id,
                b.land_id,
                c.file_name
        ");
        return response()->json($landFile);
    }

    public function addLand(Request $request)
    {
        $check = DB::table('es_land')
            ->where('affected_id', $request->affected_id)
            ->where('land_code', $request->land_code);

        if ($check->count()) {
            $success = false;
            $message = 'ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ!';
        } else {

            // Add land
            $newId = DB::table('es_land')->max('land_id') + 1;
            DB::table('es_land')
            ->insert([
                "land_id" => $newId,
                "affected_id" => $request->affected_id,
                "land_code" => Str::upper($request->land_code),
                "docs_type" => $request->docs_type,
                "docs_area" => $request->docs_area,
                "landowner" => $request->landowner,
                "total_affected_area" => $request->total_affected_area,
                "collected_by" => $request->collected_by,
                "location" => $request->location,
                "remark" => $request->remark,
                "created_at" => now('Asia/Bangkok')->toDateTimeString(),
                "created_by" => Str::lower(auth()->user()->username)
            ]);

            // Add land detail
            if ($request->landDetail){
                foreach($request->landDetail as $item) {
                    $new_dt_id = DB::table("es_land_detail")->max('land_dt_id') + 1;
                    DB::table("es_land_detail")
                    ->insert([
                        "land_dt_id" => $new_dt_id,
                        "land_id" => $newId,
                        "land_dt_code" => Str::upper($item["land_dt_code"]),
                        "com_type" => $item["com_type"],
                        "tower_no" => $item["tower_no"],
                        "land_type" => $item["land_type"],
                        "land_category" => $item["land_category"],
                        "pay_type" => $item["pay_type"],
                        "affected_area" => $item["affected_area"],
                        "unit_price" => $item["unit_price"],
                        "amount" => $item["amount"],
                        "coordinate" => $item["coordinate"] == "null" ? null : $item["coordinate"],
                        "remark" => $item["remark"] == "null" ? null : $item["remark"],
                        "created_at" => now('Asia/Bangkok')->toDateTimeString(),
                        "created_by" => Str::lower(auth()->user()->username)
                    ]);
                }
            }

            // Add attachments
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = $newId . '-' . $file->getClientOriginalName();
                    $file->move('assets/images/land_file/', $fileName);
                    $fileSize = (round(filesize('assets/images/land_file/' . $fileName) / 1024, 0)) . ' KB';

                    DB::table('es_land_file')
                        ->insert([
                            'land_id' => $newId,
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $fileName,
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

    public function updateLand(Request $request)
    {
        DB::table('es_land')
        ->where('land_id', $request->land_id)
        ->update([
            "land_code" => Str::upper($request->land_code),
            "docs_type" => $request->docs_type,
            "docs_area" => $request->docs_area,
            "landowner" => $request->landowner,
            "total_affected_area" => $request->total_affected_area,
            "location" => $request->location,
            "collected_by" => $request->collected_by,
            "remark" => $request->remark,
            "updated_at" => now('Asia/Bangkok')->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);

        // Add attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileName = $request->land_id . '-' . $file->getClientOriginalName();
                $file->move('assets/images/land_file/', $fileName);
                $fileSize = (round(filesize('assets/images/land_file/' . $fileName) / 1024, 0)) . ' KB';

                DB::table('es_land_file')
                ->insert([
                    'land_id' => $request->land_id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $fileName,
                    'file_type' => strtolower($file->getClientOriginalExtension()),
                    'size' => $fileSize
                ]);
            }
        }
    }

    public function deleteLand(Request $request)
    {
        DB::table('es_land_file')
            ->where('land_id', $request->land_id)
            ->delete();

        DB::table('es_land')
            ->where('land_id', $request->land_id)
            ->delete();

        foreach ($request->fileList as $list) {
            if (file_exists('assets/images/land_file/' . $list['file_path'])) {
                unlink('assets/images/land_file/' . $list['file_path']);
            };
        };
    }

    public function deleteLandFile(Request $request)
    {
        DB::table('es_land_file')
            ->where('id', $request->id)
            ->delete();

        if (file_exists('assets/images/land_file/' . $request->file_path)) {
            unlink('assets/images/land_file/' . $request->file_path);
        }
    }

    public function landDetailData()
    {
        $landDetail = DB::select("
            SELECT
                a.affected_id,
                b.land_code,
                b.docs_type,
                b.docs_area,
                b.location,
                c.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
                INNER JOIN dbo.es_land_detail c ON c.land_id = b.land_id
            WHERE
                a.residence_note IN({$this->affectedTypeList})
                AND a.affected_province IN({$this->provinceList})
                AND a.affected_district IN({$this->districtList})
            ORDER BY
                a.affected_id,
                b.land_id,
                c.land_dt_id
        ");
        return response()->json($landDetail);
    }

    public function addLandDetail(Request $request)
    {
        foreach ($request->dataList as $item) {
            $newId = DB::table("es_land_detail")->max('land_dt_id') + 1;

            DB::table("es_land_detail")
            ->insert([
                "land_dt_id" => $newId,
                "land_id" => (int)$item["land_id"],
                "land_dt_code" => Str::upper($item["land_dt_code"]),
                "com_type" => $item["com_type"],
                "tower_no" => $item["tower_no"],
                "land_type" => $item["land_type"],
                "land_category" => $item["land_category"],
                "pay_type" => $item["pay_type"],
                "affected_area" => (float)$item["affected_area"],
                "unit_price" => (float)$item["unit_price"],
                "amount" => (float)$item["amount"],
                "coordinate" => $item["coordinate"],
                "remark" => $item["remark"],
                "created_at" => now('Asia/Bangkok')->toDateTimeString(),
                "created_by" => Str::lower(auth()->user()->username)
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

    public function updateLandDetail(Request $request)
    {
        DB::table('es_land_detail')
        ->where('land_dt_id', $request->land_dt_id)
        ->update([
            "land_dt_code" => Str::upper($request->land_dt_code),
            "com_type" => $request->com_type,
            "tower_no" => $request->tower_no,
            "land_type" => $request->land_type,
            "land_category" => $request->land_category,
            "pay_type" => $request->pay_type,
            "affected_area" => (float)$request->affected_area,
            "unit_price" => (float)$request->unit_price,
            "amount" => (float)$request->amount,
            "coordinate" => $request->coordinate,
            "remark" => $request->remark,
            "updated_at" => now('Asia/Bangkok')->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function deleteLandDetail(Request $request)
    {
        DB::table('es_land_detail')
        ->where('land_dt_id', $request->id)
        ->delete();
    }

    public function treePlantData()
    {
        $treePlant = DB::select("
            SELECT
                a.affected_id,
                b.land_id,
                b.land_code,
                c.land_dt_code,
                c.com_type,
                d.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
                INNER JOIN dbo.es_land_detail c ON c.land_id = b.land_id
                INNER JOIN dbo.es_tree_plant d ON d.land_dt_id = c.land_dt_id
            WHERE
                a.residence_note IN({$this->affectedTypeList})
                AND a.affected_province IN({$this->provinceList})
                AND a.affected_district IN({$this->districtList})
            ORDER BY
                a.affected_id,
                c.land_dt_code,
                d.category,
                d.item
        ");
        return response()->json($treePlant);
    }

    public function addTreePlant(Request $request)
    {
        foreach ($request->dataList as $item) {
            DB::table("es_tree_plant")
            ->insert([
                "land_dt_id" => $item["land_dt_id"],
                "category" => $item["category"],
                "item" => $item["item"],
                "type" => $item["type"],
                "area_m2" => $item["area_m2"],
                "qty" => $item["qty"],
                "unit" => $item["unit"],
                "unit_price" => $item["unit_price"],
                "amount" => $item["amount"],
                "remark" => $item["remark"],
                "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                "created_by" => Str::lower(auth()->user()->username)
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

    public function updateTreePlant(Request $request)
    {
        DB::table("es_tree_plant")
            ->where("id", $request->id)
            ->update([
                "land_dt_id" => $request->land_dt_id,
                "category" => $request->category,
                "item" => $request->item,
                "type" => $request->type,
                "area_m2" => $request->area_m2,
                "qty" => $request->qty,
                "unit" => $request->unit,
                "unit_price" => $request->unit_price,
                "amount" => $request->amount,
                "remark" => $request->remark,
                "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
                "updated_by" => Str::lower(auth()->user()->username)
            ]);
    }

    public function deleteTreePlant(Request $request)
    {
        DB::table("es_tree_plant")
            ->where("id", $request->id)
            ->delete();
    }

    public function riceProductData()
    {
        $riceProduct = DB::select("
            SELECT
                a.affected_id,
                b.land_id,
                b.land_code,
                c.land_dt_code,
                c.com_type,
                d.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
                INNER JOIN dbo.es_land_detail c ON c.land_id = b.land_id
                INNER JOIN dbo.es_rice_product d ON d.land_dt_id = c.land_dt_id
            WHERE
                a.residence_note IN({$this->affectedTypeList})
                AND a.affected_province IN({$this->provinceList})
                AND a.affected_district IN({$this->districtList})
            ORDER BY
                a.affected_id,
                c.land_dt_code,
                d.rice_field
        ");
        return response()->json($riceProduct);
    }

    public function addRiceProduct(Request $request)
    {
        foreach ($request->dataList as $item) {
            DB::table("es_rice_product")
            ->insert([
                "land_dt_id" => $item["land_dt_id"],
                "rice_field" => $item["rice_field"],
                "docs_area_ha" => $item["docs_area_ha"],
                "actual_area_m2" => $item["actual_area_m2"],
                "actual_area_ha" => $item["actual_area_ha"],
                "yield_ton_ha_year" => $item["yield_ton_ha_year"],
                "yield_ton_year" => $item["yield_ton_year"],
                "rice_price_ton" => $item["rice_price_ton"],
                "recovery_period_year" => $item["recovery_period_year"],
                "amount" => $item["amount"],
                "remark" => $item["remark"],
                "created_at" => now("Asia/Bangkok")->toDateTimeString(),
                "created_by" => Str::lower(auth()->user()->username)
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

    public function updateRiceProduct(Request $request)
    {
        DB::table("es_rice_product")
            ->where("id", $request->id)
            ->update([
                "land_dt_id" => $request->land_dt_id,
                "rice_field" => $request->rice_field,
                "docs_area_ha" => $request->docs_area_ha,
                "actual_area_m2" => $request->actual_area_m2,
                "actual_area_ha" => $request->actual_area_ha,
                "yield_ton_ha_year" => $request->yield_ton_ha_year,
                "yield_ton_year" => $request->yield_ton_year,
                "rice_price_ton" => $request->rice_price_ton,
                "recovery_period_year" => $request->recovery_period_year,
                "amount" => $request->amount,
                "remark" => $request->remark,
                "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
                "updated_by" => Str::lower(auth()->user()->username)
            ]);
    }

    public function deleteRiceProduct(Request $request)
    {
        DB::table("es_rice_product")
            ->where("id", $request->id)
            ->delete();
    }

    public function buildingData()
    {
        $building = DB::select("
            SELECT
                a.affected_id,
                b.land_id,
                c.land_dt_code,
                c.com_type,
                d.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
                INNER JOIN dbo.es_land_detail c ON c.land_id = b.land_id
                INNER JOIN dbo.es_building d ON d.land_dt_id = c.land_dt_id
            WHERE
                a.residence_note IN({$this->affectedTypeList})
                AND a.affected_province IN({$this->provinceList})
                AND a.affected_district IN({$this->districtList})
            ORDER BY
                a.affected_id,
                c.land_dt_code,
                d.building_code,
                d.building_type
        ");
        return response()->json($building);
    }

    public function addBuilding(Request $request)
    {
        $check = DB::table("es_building")
            ->where("land_dt_id", $request->land_dt_id)
            ->where("building_code", $request->building_code);

        if ($check->count()) {
            $success = false;
            $message = 'ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ!';
        } else {

            // Add building
            $newId = DB::table("es_building")->max("building_id") + 1;
            DB::table("es_building")
            ->insert([
                "building_id" => $newId,
                "land_dt_id" => $request->land_dt_id,
                "building_code" => Str::upper($request->building_code),
                "building_type" => $request->building_type,
                "easting" => $request->easting,
                "northing" => $request->northing,
                "remark" => $request->remark,
                "created_at" => now('Asia/Bangkok')->toDateTimeString(),
                "created_by" => Str::lower(auth()->user()->username)
            ]);

            // Add building detail
            if ($request->buildingDetail){
                foreach($request->buildingDetail as $item) {
                    DB::table("es_building_detail")
                    ->insert([
                        "building_id" => $newId,
                        "building_type" => $item["building_type"],
                        "item" => $item["item"],
                        "unit" => $item["unit"],
                        "width_m" => $item["width_m"] == "null" ? null : $item["width_m"],
                        "length_m" => $item["length_m"],
                        "height_m" => $item["height_m"] == "null" ? null : $item["height_m"],
                        "area_m2" => $item["area_m2"] == "null" ? null : $item["area_m2"],
                        "volume_m3" => $item["volume_m3"] == "null" ? null : $item["volume_m3"],
                        "rate" => $item["rate"] == "null" ? null : $item["rate"],
                        "unit_price" => $item["unit_price"],
                        "amount" => $item["amount"],
                        "remark" => $item["remark"] == "null" ? null : $item["remark"],
                        "created_at" => now('Asia/Bangkok')->toDateTimeString(),
                        "created_by" => Str::lower(auth()->user()->username)
                    ]);
                }
            }

            // Add attachments
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = $newId . '-' . $file->getClientOriginalName();
                    $file->move('assets/images/building_file/', $fileName);
                    $fileSize = (round(filesize('assets/images/building_file/' . $fileName) / 1024, 0)) . ' KB';

                    DB::table("es_building_file")
                        ->insert([
                            'building_id' => $newId,
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $fileName,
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

    public function updateBuilding(Request $request)
    {
        DB::table("es_building")
        ->where('building_id', $request->building_id)
        ->update([
            "land_dt_id" => $request->land_dt_id,
            "building_code" => Str::upper($request->building_code),
            "building_type" => $request->building_type,
            "easting" => $request->easting,
            "northing" => $request->northing,
            "remark" => $request->remark,
            "updated_at" => now('Asia/Bangkok')->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);

        // Add attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileName = $request->building_id . '-' . $file->getClientOriginalName();
                $file->move('assets/images/building_file/', $fileName);
                $fileSize = (round(filesize('assets/images/building_file/' . $fileName) / 1024, 0)) . ' KB';

                DB::table("es_building_file")
                ->insert([
                    'building_id' => $request->building_id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $fileName,
                    'file_type' => strtolower($file->getClientOriginalExtension()),
                    'size' => $fileSize
                ]);
            }
        }
    }

    public function deleteBuilding(Request $request)
    {
        DB::table("es_building_file")
            ->where("building_id", $request->building_id)
            ->delete();

        DB::table("es_building")
            ->where("building_id", $request->building_id)
            ->delete();

        foreach ($request->fileList as $list) {
            if (file_exists('assets/images/building_file/' . $list['file_path'])) {
                unlink('assets/images/building_file/' . $list['file_path']);
            };
        };
    }

    public function buildingFileData()
    {
        $buildingFile = DB::select("
            SELECT
                e.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
                INNER JOIN dbo.es_land_detail c ON c.land_id = b.land_id
                INNER JOIN dbo.es_building d ON d.land_dt_id = c.land_dt_id
				INNER JOIN dbo.es_building_file e ON e.building_id = d.building_id
            WHERE
                a.residence_note IN({$this->affectedTypeList})
                AND a.affected_province IN({$this->provinceList})
                AND a.affected_district IN({$this->districtList})
            ORDER BY
                a.affected_id,
                e.building_id,
                e.file_name
        ");
        return response()->json($buildingFile);
    }

    public function deleteBuildingFile(Request $request)
    {
        DB::table("es_building_file")
            ->where("id", $request->id)
            ->delete();

        if (file_exists('assets/images/building_file/' . $request->file_path)) {
            unlink('assets/images/building_file/' . $request->file_path);
        }
    }

    public function buildingDetailData()
    {
        $buildingDetail = DB::select("
            SELECT
                a.affected_id,
                d.building_code,
				d.building_type,
				e.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
                INNER JOIN dbo.es_land_detail c ON c.land_id = b.land_id
                INNER JOIN dbo.es_building d ON d.land_dt_id = c.land_dt_id
				INNER JOIN dbo.es_building_detail e ON e.building_id = d.building_id
            WHERE
                a.residence_note IN({$this->affectedTypeList})
                AND a.affected_province IN({$this->provinceList})
                AND a.affected_district IN({$this->districtList})
            ORDER BY
                a.affected_id,
                c.land_dt_code,
                d.building_code,
                d.building_type,
                e.item
        ");
        return response()->json($buildingDetail);
    }

    public function addBuildingDetail(Request $request)
    {
        if ($request->dataList){
            foreach($request->dataList as $item) {
                DB::table("es_building_detail")
                ->insert([
                    "building_id" => $item["building_id"],
                    "building_type" => $item["building_type"],
                    "item" => $item["item"],
                    "unit" => $item["unit"],
                    "width_m" => $item["width_m"] == "null" ? null : $item["width_m"],
                    "length_m" => $item["length_m"],
                    "height_m" => $item["height_m"] == "null" ? null : $item["height_m"],
                    "area_m2" => $item["area_m2"] == "null" ? null : $item["area_m2"],
                    "volume_m3" => $item["volume_m3"] == "null" ? null : $item["volume_m3"],
                    "rate" => $item["rate"] == "null" ? null : $item["rate"],
                    "unit_price" => $item["unit_price"],
                    "amount" => $item["amount"],
                    "remark" => $item["remark"] == "null" ? null : $item["remark"],
                    "created_at" => now('Asia/Bangkok')->toDateTimeString(),
                    "created_by" => Str::lower(auth()->user()->username)
                ]);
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

    public function updateBuildingDetail(Request $request)
    {
        DB::table("es_building_detail")
        ->where("id", $request->id)
        ->update([
            "building_type" => $request->building_type,
            "item" => $request->item,
            "unit" => $request->unit,
            "width_m" => $request->width_m,
            "length_m" => $request->length_m,
            "height_m" => $request->height_m,
            "area_m2" => $request->area_m2,
            "volume_m3" => $request->volume_m3,
            "rate" => $request->rate,
            "unit_price" => $request->unit_price,
            "amount" => $request->amount,
            "remark" => $request->remark,
            "updated_at" => now("Asia/Bangkok")->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function deleteBuildingDetail(Request $request)
    {
        DB::table("es_building_detail")
            ->where("id", $request->id)
            ->delete();
    }


}
