<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class fa_controller extends Controller
{
    public function fetch_table(Request $request){
        $table = $request->table;
        $data = DB::select("
            SELECT *
            FROM $table
        ");
        return response()->json($data);
    }

    public function authorise_user(){
        $userid = Auth::user()->id;
        $authorise_data = DB::select("
            SELECT
                a.*, b.company_code, b.company_en, b.company_la
            FROM
                dbo.fa_authorise a
                INNER JOIN dbo.fa_lkp_company b ON b.id = a.company_id
            WHERE a.userid = $userid AND b.active = 1
            ORDER BY b.company_code
        ");
        return response()->json($authorise_data);
    }

    public function authorise_name_list() {
        $authorise_user_data = DB::select("
            SELECT
                a.id as userid, a.username, a.name, a.surname
            FROM
                dbo.users a
                INNER JOIN dbo.user_auth_menus b ON b.user_id = a.id
            WHERE b.menu = 'M04' AND b.acc = 1
            ORDER BY a.username
        ");
        return response()->json($authorise_user_data);
    }

    public function authorise_detail() {
        $authorise_detail_data = DB::select("
            SELECT
                a.*, b.company_code, b.company_en, b.company_la, 0 as rec
            FROM
                dbo.fa_authorise a
                INNER JOIN fa_lkp_company b ON b.id = a.company_id
            ORDER BY b.company_code
        ");
        return response()->json($authorise_detail_data);
    }

    public function add_authorise(Request $request) {
        foreach($request->list as $item) {

            $check = DB::table("fa_authorise")
                    ->where("userid", $request->userid)
                    ->where("company_id", $item);

            if (!$check->count()) {
                DB::table("fa_authorise")
                ->insert([
                    "userid" => $request->userid,
                    "company_id" => $item,
                    "acc" => 1,
                    "new" => 0,
                    "edit" => 0,
                    "del" => 0
                ]);
            }
        }
    }

    public function update_authorise(Request $request){
        if ($request->list) {
            foreach($request->list as $item) {
                DB::table("fa_authorise")
                ->where("id", $item["id"])
                ->update([
                    "acc" => $item["acc"],
                    "new" => $item["new"],
                    "edit" => $item["edit"],
                    "del" => $item["del"],
                ]);
            }
        }
    }

    public function delete_authorise(Request $request){
        foreach($request->list as $item) {
            DB::table("fa_authorise")
            ->where("id", $item["id"])
            ->delete();
        }
    }

    public function payment_detail(Request $request) {
        $params = [
            $request->dateFr,
            $request->dateTo,
            $request->company,
            $request->dateCol,
            $request->status
        ];
        $payment_data = DB::select("
            EXEC dbo.usp_fa_payment ?, ?, ?, ?, ?
        ", $params);
        return response()->json($payment_data);
    }

    public function update_exchange(Request $request) {
        foreach ($request->list as $item) {
            DB::table("fa_exchange_rate")
            ->where("currency", $item["currency"])
            ->update([
                "exchange_rate" => $item["exchange_rate"],
                "updated_at" => now('Asia/Bangkok')->toDateTimeString(),
                "updated_by" => Str::lower(auth()->user()->username)
            ]);
        }
    }

    public function add_payment(Request $request) {
        // $check = DB::table("fa_payment")
        //     ->where("request_no", $request->request_no);

        // if ($check->count()) {
        //     $success = false;
        //     $message = 'Duplicate request no';
        // } else {

            DB::table("fa_payment")
            ->insert([
                "request_no" => Str::upper($request->request_no),
                "po_no" => Str::upper($request->po_no),
                "vendor_id" => $request->vendor_id,
                "descr" => $request->descr,
                "company_id" => $request->company_id,
                "currency" => $request->currency,
                "amount" => $request->amount,
                "exchange_rate" => $request->exchange_rate,
                "equivalent_usd" => $request->equivalent_usd,
                "payment_status" => $request->payment_status,
                "requested_by" => $request->requested_by,
                "requested_date" => $request->requested_date,
                "approved_by" => $request->approved_by,
                "approved_date" => $request->approved_date,
                "released_date" => $request->released_date,
                "remark" => $request->remark,
                "created_at" => now('Asia/Bangkok')->toDateTimeString(),
                "created_by" => Str::lower(auth()->user()->username)
            ]);

            $success = true;
            $message = 'Insert completed!';
        // }
        $response = [
            'success' => $success,
            'message' => $message
        ];
        return response()->json($response);
    }

    public function update_payment(Request $request){
        DB::table("fa_payment")
        ->where("id", $request->id)
        ->update([
            "request_no" => Str::upper($request->request_no),
            "po_no" => Str::upper($request->po_no),
            "vendor_id" => $request->vendor_id,
            "descr" => $request->descr,
            "company_id" => $request->company_id,
            "currency" => $request->currency,
            "amount" => $request->amount,
            "exchange_rate" => $request->exchange_rate,
            "equivalent_usd" => $request->equivalent_usd,
            "payment_status" => $request->payment_status,
            "requested_by" => $request->requested_by,
            "requested_date" => $request->requested_date,
            "approved_by" => $request->approved_by,
            "approved_date" => $request->approved_date,
            "released_date" => $request->released_date,
            "remark" => $request->remark,
            "updated_at" => now('Asia/Bangkok')->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function delete_payment(Request $request)
    {
        DB::table("fa_payment")
        ->where("id", $request->id)
        ->delete();
    }

    public function update_payment_status(Request $request){
        DB::table("fa_payment")
        ->where("id", $request->id)
        ->update([
            "payment_status" => $request->payment_status,
            "requested_by" => $request->requested_by,
            "requested_date" => $request->requested_date,
            "approved_by" => $request->approved_by,
            "approved_date" => $request->approved_date,
            "released_date" => $request->released_date,
            "remark" => $request->remark,
            "updated_at" => now('Asia/Bangkok')->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }
}
