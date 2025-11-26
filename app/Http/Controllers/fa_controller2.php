<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class fa_controller extends Controller
{
    public function code_detail()
    {
        $code_data = DB::select("
            SELECT *
            FROM fa_lkp_code
            ORDER BY category, code
        ");
        return response()->json($code_data);
    }

    public function exchange_detail()
    {
        $exchange_data = DB::select("
            SELECT 
                a.*
            FROM 
                fa_exchange_rate a,
                dbo.fa_lkp_code b
            WHERE 
                a.currency = b.code
                AND b.active = '1'
        ");
        return response()->json($exchange_data);
    }

    public function payment_detail()
    {
        // $payment_data = DB::select("
        //     SELECT 
        //         a.*, 
		// 		b.descr_en, 
		// 		CASE WHEN a.status = 'Paid' THEN DATEDIFF(day, invoice_date, a.payment_date) ELSE DATEDIFF(day, invoice_date, GETDATE()) END count_day,
		// 		ROUND(a.amount / c.exchange_rate, 2) AS equivalent_usd,
        //         c.exchange_rate
        //     FROM 
        //         fa_payment_record a
        //         LEFT JOIN fa_lkp_code b ON b.code = a.vendor_code
		// 		LEFT JOIN dbo.fa_exchange_rate c ON c.currency = a.currency
        //     ORDER BY a.id
        // ");

        $payment_data = DB::select("EXEC dbo.usp_fa_payment");
        return response()->json($payment_data);
    }

    public function filter_payment(Request $request)
    {

        $from = $request->from;
        $to = $request->to;
        $date = $request->date;
        $company = $request->company;
        $status = $request->status;

        // Split the company string into an array
        $companyArray = preg_split('/\s*,\s*/', $company);
        $compnayQuotedArray = array_map(function($item) {
            return "'" . $item . "'";
        }, $companyArray);
        $companyValue = implode(', ', $compnayQuotedArray);

        $statusArray = preg_split('/\s*,\s*/', $status);
        $stsatusQuotedArray = array_map(function($item) {
            return "'" . $item . "'";
        }, $statusArray);
        $statusValue = implode(', ', $stsatusQuotedArray);

        $query = "
            SELECT 
                a.*, 
                b.descr_en, 
                CASE WHEN a.status = 'Paid' THEN DATEDIFF(day, invoice_date, a.payment_date) ELSE DATEDIFF(day, invoice_date, GETDATE()) END count_day,
                ROUND(a.amount / c.exchange_rate, 2) AS equivalent_usd,
                c.exchange_rate
            FROM 
                fa_payment_record a
                LEFT JOIN fa_lkp_code b ON b.code = a.vendor_code
                LEFT JOIN dbo.fa_exchange_rate c ON c.currency = a.currency
        ";

        $conditions = [];
        $bindings = [];

        if ($from !== 'null' && $to !== 'null') {
            $conditions[] = "$date >= ? AND $date <= ?";
            array_push($bindings, $from, $to);
        }

        if ($company !== 'null') {
            $conditions[] = "a.company IN ($companyValue)";
        }

        if ($status !== 'null') {
            $conditions[] = "a.status IN ($statusValue)";
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(' AND ', $conditions);
        }

        $query .= " ORDER BY a.id";

        $payment_data = DB::select($query, $bindings);
        return response()->json($payment_data);
    }

    public function add_payment(Request $request)
    {
        $check = DB::table('fa_payment_record')
            ->where('request_no', $request->request_no);

        if ($check->count()) {
            $success = false;
            $message = 'Duplicate request no!';
        } else {

            DB::table('fa_payment_record')
            ->insert([
                "request_no" => Str::upper($request->request_no),
                "pr_no" => Str::upper($request->pr_no),
                "vendor_code" => $request->vendor_code,
                "descr" => $request->descr,
                "company" => $request->company,
                "invoice_date" => $request->invoice_date,
                "currency" => $request->currency,
                "amount" => $request->amount,
                "status" => $request->status,
                "approved_by" => $request->approved_by,
                "approved_date" => $request->approved_date,
                "payment_date" => $request->payment_date,
                "remark" => $request->remark,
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

    public function update_payment(Request $request)
    {
        DB::table('fa_payment_record')
        ->where('id', $request->id)
        ->update([
           "request_no" => Str::upper($request->request_no),
            "pr_no" => Str::upper($request->pr_no),
            "vendor_code" => $request->vendor_code,
            "descr" => $request->descr,
            "company" => $request->company,
            "invoice_date" => $request->invoice_date,
            "currency" => $request->currency,
            "amount" => $request->amount,
            "status" => $request->status,
            "approved_by" => $request->approved_by,
            "approved_date" => $request->approved_date,
            "payment_date" => $request->payment_date,
            "remark" => $request->remark,
            "updated_at" => now('Asia/Bangkok')->toDateTimeString(),
            "updated_by" => Str::lower(auth()->user()->username)
        ]);
    }

    public function delete_payment(Request $request)
    {
        DB::table('fa_payment_record')
        ->where('id', $request->id)
        ->delete();
    }

    public function update_exchange(Request $request) 
    {
        foreach ($request->exchangeList as $item) {
            DB::table('fa_exchange_rate')
            ->where('currency', $item["currency"])
            ->update([
                "exchange_rate" => $item["exchange_rate"],
                "updated_at" => now('Asia/Bangkok')->toDateTimeString(),
                "updated_by" => Str::lower(auth()->user()->username)
            ]);
        }
    }
}
