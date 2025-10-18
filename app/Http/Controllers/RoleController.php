<?php

namespace App\Http\Controllers;

use App\Models\Access;
use App\Models\GrantAccess;
use App\Models\Menu;
use App\Models\Role;
use App\Models\RoleAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{

    public function index()
    {
        $data = [
            'title'   => 'Digitrans - Role',
            'menu'    => Menu::where('parent_id', 0)->get(),
            'access'  => Access::all(),
            'content' => 'setting.role'
        ];

        return view('layouts.index', ['data' => $data]);
    }

    public function datatable(Request $request)
    {
        $column = [
            'id',
            'name'
        ];

        $start  = $request->start;
        $length = $request->length;
        $order  = $column[$request->input('order.0.column')];
        $dir    = $request->input('order.0.dir');
        $search = $request->input('search.value');

        $total_data = Role::count();

        $query_data = Role::where(function ($query) use ($search) {
            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
            }
        })
            ->offset($start)
            ->limit($length)
            ->orderBy($order, $dir)
            ->get();

        $total_filtered = Role::where(function ($query) use ($search) {
            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
            }
        })
            ->count();

        $response['data'] = [];
        if ($query_data <> FALSE) {
            $nomor = $start + 1;
            foreach ($query_data as $val) {
                $response['data'][] = [
                    $nomor,
                    $val->name,
                    '
                        <button type="button" class="btn btn-warning btn-sm" onclick="show(' . $val->id . ')"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Edit</button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="showAccess(' . $val->id . ')"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-key" viewBox="0 0 16 16">
                        <path d="M0 8a4 4 0 0 1 7.465-2H14a.5.5 0 0 1 .354.146l1.5 1.5a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0L13 9.207l-.646.647a.5.5 0 0 1-.708 0L11 9.207l-.646.647a.5.5 0 0 1-.708 0L9 9.207l-.646.647A.5.5 0 0 1 8 10h-.535A4 4 0 0 1 0 8zm4-3a3 3 0 1 0 2.712 4.285A.5.5 0 0 1 7.163 9h.63l.853-.854a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.793-.793-1-1h-6.63a.5.5 0 0 1-.451-.285A3 3 0 0 0 4 5z"/>
                        <path d="M4 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                       </svg> Access</button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="destroy(' . $val->id . ')"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg> Hapus</button>
                    '
                ];
                $nomor++;
            }
        }

        $response['recordsTotal'] = 0;
        if ($total_data <> FALSE) {
            $response['recordsTotal'] = $total_data;
        }

        $response['recordsFiltered'] = 0;
        if ($total_filtered <> FALSE) {
            $response['recordsFiltered'] = $total_filtered;
        }

        return response()->json($response);
    }

    public function create(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'name' => 'required'
        ], [
            'name.required' => 'Mohon mengisi nama.'
        ]);

        if ($validation->fails()) {
            $response = [
                'status' => 422,
                'error'  => $validation->errors()
            ];
        } else {
            $query = Role::create([
                'name' => $request->name
            ]);

            if ($query) {
                if ($request->has('menu_id')) {
                    foreach ($request->menu_id as $mi) {
                        RoleAccess::create([
                            'role_id' => $query->id,
                            'menu_id' => $mi
                        ]);
                    }
                }

                activity()
                    ->performedOn(new Role())
                    ->causedBy(session('id'))
                    ->withProperties($query)
                    ->log('Menambah data role ' . $query->name);

                $response = [
                    'status'  => 200,
                    'message' => 'Data telah diproses.'
                ];
            } else {
                $response = [
                    'status'  => 500,
                    'message' => 'Data gagal diproses.'
                ];
            }
        }

        return response()->json($response);
    }

    public function show(Request $request)
    {
        $data = Role::find($request->id);
        return response()->json([
            'role'        => $data,
            'role_access' => $data->roleAccess
        ]);
    }

    public function showAccess(Request $request)
    {
        $data = Role::find($request->id);
        return response()->json([
            'access'        => $data,
            'grant_access'  => $data->grantAccess
        ]);
    }

    public function update(Request $request, $id)
    {
        $validation = Validator::make($request->all(), [
            'name' => 'required'
        ], [
            'name.required' => 'Mohon mengisi nama.'
        ]);

        if ($validation->fails()) {
            $response = [
                'status' => 422,
                'error'  => $validation->errors()
            ];
        } else {
            $query = Role::where('id', $id)->update([
                'name' => $request->name
            ]);

            if ($query) {
                if ($request->has('menu_id')) {
                    RoleAccess::where('role_id', $id)->delete();
                    foreach ($request->menu_id as $mi) {
                        RoleAccess::create([
                            'role_id' => $id,
                            'menu_id' => $mi
                        ]);
                    }
                }

                activity()
                    ->performedOn(new Role())
                    ->causedBy(session('id'))
                    ->log('Mengubah data role');

                $response = [
                    'status'  => 200,
                    'message' => 'Data telah diproses.'
                ];
            } else {
                $response = [
                    'status'  => 500,
                    'message' => 'Data gagal diproses.'
                ];
            }
        }

        return response()->json($response);
    }

    public function updateAccess(Request $request, $id)
    {
        GrantAccess::where('role_id', $id)->delete();
        if ($request->has('access_id')) {
            foreach ($request->access_id as $ai) {
                GrantAccess::create([
                    'role_id'   => $id,
                    'access_id' => $ai,
                    'status' => 1
                ]);
            }
        }
        $response = [
            'status'  => 200,
            'message' => 'Data telah diproses.'
        ];
        activity()
            ->performedOn(new GrantAccess())
            ->causedBy(session('id'))
            ->log('Mengubah data role');



        return response()->json($response);
    }

    public function destroy(Request $request)
    {
        $query = Role::where('id', $request->id)->delete();
        if ($query) {
            activity()
                ->performedOn(new Role())
                ->causedBy(session('id'))
                ->log('Menghapus data role');

            $response = [
                'status'  => 200,
                'message' => 'Data telah dihapus.'
            ];
        } else {
            $response = [
                'status'  => 500,
                'message' => 'Data gagal dihapus.'
            ];
        }

        return response()->json($response);
    }
}
