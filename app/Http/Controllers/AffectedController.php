<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AffectedController extends Controller
{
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

    public function affectedData(Request $request) 
    {
        $affected = DB::select("
            SELECT 
                *
            FROM 
                es_affected_name
            WHERE
                residence_note IN($request->affectedType)
                AND affected_province IN ($request->province)
                AND affected_district IN ($request->district)
            ORDER BY 
                affected_id DESC
        ");
        return response()->json($affected);
    }

    public function affectedFileData(Request $request)
    {
        $affectedFile = DB::select("
            SELECT
                b.*
            FROM
                es_affected_name a
                INNER JOIN es_affected_name_file b ON b.affected_id = a.affected_id
            WHERE
                a.residence_note IN($request->affectedType)
                AND a.affected_province IN ($request->province)
                AND a.affected_district IN ($request->district)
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

    public function landData(Request $request)
    {
        $land = DB::select("
            SELECT
                b.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
            WHERE
                a.residence_note IN($request->affectedType)
                AND a.affected_province IN ($request->province)
                AND a.affected_district IN ($request->district)
            ORDER BY
                a.affected_id,
                b.land_id
        ");
        return response()->json($land);
    }

    public function landFileData(Request $request) 
    {
        $landFile = DB::select("
            SELECT
                c.*
            FROM
                dbo.es_affected_name a
                INNER JOIN dbo.es_land b ON b.affected_id = a.affected_id
                INNER JOIN dbo.es_land_file c ON c.land_id = b.land_id
            WHERE
                a.residence_note IN($request->affectedType)
                AND a.affected_province IN ($request->province)
                AND a.affected_district IN ($request->district)
            ORDER BY
                a.affected_id,
                b.land_id,
                c.file_name
        ");
        return response()->json($landFile);
    }

    public function landDetailData(Request $request) 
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
                a.residence_note IN($request->affectedType)
                AND a.affected_province IN ($request->province)
                AND a.affected_district IN ($request->district)
            ORDER BY
                a.affected_id,
                b.land_id,
                c.land_dt_id
        ");
        return response()->json($landDetail);
    }

    public function treePlantData(Request $request) 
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
                a.residence_note IN($request->affectedType)
                AND a.affected_province IN ($request->province)
                AND a.affected_district IN ($request->district)
            ORDER BY
                a.affected_id,
                c.land_dt_code,
                d.category, 
                d.item
        ");
        return response()->json($treePlant);
    }

    public function riceProductData(Request $request) 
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
                a.residence_note IN($request->affectedType)
                AND a.affected_province IN ($request->province)
                AND a.affected_district IN ($request->district)
            ORDER BY
                a.affected_id,
                c.land_dt_code,
                d.rice_field
        ");
        return response()->json($riceProduct);
    }

    public function buildingData(Request $request) 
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
                a.residence_note IN($request->affectedType)
                AND a.affected_province IN ($request->province)
                AND a.affected_district IN ($request->district)
            ORDER BY
                a.affected_id, 
                c.land_dt_code, 
                d.building_code, 
                d.building_type
        ");
        return response()->json($building);
    }

    public function buildingFileData(Request $request) 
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
                a.residence_note IN($request->affectedType)
                AND a.affected_province IN ($request->province)
                AND a.affected_district IN ($request->district)
            ORDER BY
                a.affected_id,
                e.building_id, 
                e.file_name
        ");
        return response()->json($buildingFile);
    }

    public function buildingDetailData(Request $request) 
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
                a.residence_note IN($request->affectedType)
                AND a.affected_province IN ($request->province)
                AND a.affected_district IN ($request->district)
            ORDER BY 
                a.affected_id, 
                c.land_dt_code, 
                d.building_code, 
                d.building_type, 
                e.item 
        ");
        return response()->json($buildingDetail);
    }


}
