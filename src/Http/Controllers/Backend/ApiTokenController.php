<?php

namespace WncmsApi\Http\Controllers\Backend;

use Wncms\Http\Controllers\Backend\BackendController;
use Illuminate\Http\Request;
use WncmsApi\Models\ApiToken;

class ApiTokenController extends BackendController
{
    /**
     * List models
     */
    public function index(Request $request)
    {
        $q = $this->modelClass::query();
        $q->orderBy('id', 'desc');
        $models = $q->paginate($request->input('page_size', 20));

        return $this->view('wncms-api::backend.' . $this->plural . '.index', [
            'page_title' => __('wncms::word.model_management', [
                'model_name' => __('wncms::word.' . $this->singular)
            ]),
            'models' => $models,
        ]);
    }

    /**
     * Create or edit page
     */
    public function create(int|string|null $id = null)
    {
        if ($id) {
            $model = $this->modelClass::find($id);
            if (!$model) {
                return back()->withMessage(__('wncms::word.model_not_found', [
                    'model_name' => __('wncms::word.' . $this->singular)
                ]));
            }
        } else {
            $model = new $this->modelClass;
        }

        $users = wncms()->user()->getList([
            'sort' => 'id',
            'cache' => false
        ]);

        $statuses = ApiToken::STATUSES;

        return $this->view('wncms-api::backend.' . $this->plural . '.create', [
            'page_title' => __('wncms::word.model_management', [
                'model_name' => __('wncms::word.' . $this->singular)
            ]),
            'model' => $model,
            'users' => $users,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Store new record
     */
    public function store(Request $request)
    {
        // Convert textarea → array
        $ips = [];
        if (!empty($request->allowed_ips)) {
            $ips = preg_split('/\r\n|\r|\n/', $request->allowed_ips);
            $ips = array_filter(array_map('trim', $ips));
        }

        $data = $request->all();
        $data['allowed_ips'] = $ips;

        $model = $this->modelClass::create($data);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => __('wncms::word.successfully_created'),
                'redirect' => route($this->plural . '.edit', ['id' => $model->id]),
            ]);
        }

        return redirect()->route($this->plural . '.edit', ['id' => $model->id])
            ->withMessage(__('wncms::word.successfully_created'));
    }

    /**
     * Edit form
     */
    public function edit(int|string $id)
    {
        $model = $this->modelClass::find($id);
        if (!$model) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular)
            ]));
        }

        $users = wncms()->user()->getList([
            'sort' => 'id',
            'cache' => false
        ]);

        $statuses = ApiToken::STATUSES;

        return $this->view('wncms-api::backend.' . $this->plural . '.edit', [
            'page_title' => __('wncms::word.model_management', [
                'model_name' => __('wncms::word.' . $this->singular)
            ]),
            'model' => $model,
            'users' => $users,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Update record
     */
    public function update(Request $request, $id)
    {
        $model = $this->modelClass::find($id);
        if (!$model) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular)
            ]));
        }

        // Convert textarea → array
        $ips = [];
        if (!empty($request->allowed_ips)) {
            $ips = preg_split('/\r\n|\r|\n/', $request->allowed_ips);
            $ips = array_filter(array_map('trim', $ips));
        }

        $data = $request->all();
        $data['allowed_ips'] = $ips;

        $model->update($data);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => __('wncms::word.successfully_updated'),
                'redirect' => route($this->plural . '.edit', ['id' => $model->id]),
            ]);
        }

        return redirect()->route($this->plural . '.edit', ['id' => $model->id])
            ->withMessage(__('wncms::word.successfully_updated'));
    }

    /**
     * Delete record
     */
    public function destroy($id)
    {
        $model = $this->modelClass::find($id);

        if (!$model) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular)
            ]));
        }

        $model->delete();
        $this->flush();

        return redirect()->route($this->plural . '.index')
            ->withMessage(__('wncms::word.successfully_deleted'));
    }

    /**
     * Bulk delete
     */
    public function bulk_delete(Request $request)
    {
        if (!is_array($request->model_ids)) {
            $modelIds = explode(",", $request->model_ids);
        } else {
            $modelIds = $request->model_ids;
        }

        $count = $this->modelClass::whereIn('id', $modelIds)->delete();

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => __('wncms::word.successfully_deleted_count', [
                    'count' => $count
                ]),
            ]);
        }

        return back()->withMessage(__('wncms::word.successfully_deleted_count', [
            'count' => $count
        ]));
    }

    /**
     * Test API token page
     */
    public function test(Request $request)
    {
        return view('wncms-api::backend.api_tokens.test', [
            'page_title' => __('wncms-api::word.api_test_title'),
        ]);
    }
}
