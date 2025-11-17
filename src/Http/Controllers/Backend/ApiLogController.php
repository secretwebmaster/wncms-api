<?php

namespace WncmsApi\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Wncms\Http\Controllers\Controller;

class ApiLogController extends Controller
{
    public function index(Request $request)
    {
        // The api_logs table is NOT handled by ModelManager, so we query manually.
        $logs = DB::table('api_logs')
            ->orderBy('id', 'desc')
            ->limit(200)
            ->get();

        return $this->view('wncms-api::backend.api_logs.index', [
            'page_title' => __('wncms::word.model_management', ['model_name' => 'API Logs']),
            'models' => $logs,
        ]);
    }
}
