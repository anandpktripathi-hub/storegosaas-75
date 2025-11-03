<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(\Auth::user() && \Auth::user()->can('Manage Role'))
        {
            $roles = Role::where('store_id', '=', \Auth::user()->current_store)->where('created_by', '=', \Auth::user()->creatorId())->get();

            $user = \Auth::user();
            if($user->type == 'super admin')
            {
                $permissions = Permission::all()->pluck('name', 'id')->toArray();
               
            }
            else
            {
                $permissions = new Collection();
                foreach($user->roles as $role)
                {
                    $permissions = $permissions->merge($role->permissions);
                }
                $permissions = $permissions->pluck('name', 'id')->toArray();

            }

            $perPage = $request->get('per_page', 10);
            $currentPage = $request->get('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $search = $request->get('search_all');

            if ($request->ajax() && $search) {
                $filtered = $roles->filter(function ($role) use ($search) {
                    return str_contains(strtolower($role->name), strtolower($search)) ||
                        str_contains(strtolower($role->permissions()->pluck('name')), strtolower($search));
                });

                $columns = $this->getRoleColumns($permissions);
                return view('components.table', [
                    'data' => $filtered,
                    'columns' => $columns,
                    'pagination' => null,
                ])->render();
            }

            $roles = new \Illuminate\Pagination\LengthAwarePaginator(
                $roles->slice($offset, $perPage),
                $roles->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            $columns = $this->getRoleColumns($permissions);
            
            return view('roles.index', compact('roles', 'columns', 'user', 'permissions'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    private function getRoleColumns($permissions): array
    {
        return [
            'name' => [
                'label' => __('Name'),
                'render' => fn($role) => $role->name,
            ],
            'permissions' => [
                'label' => __('Permissions'),
                'render' => function ($role) {
                    $badges = $role->permissions()->pluck('name')->map(function ($permission) {
                        return \Illuminate\Support\Facades\Blade::render('<x-badge variant="default" class="py-1">{{ $label }}</x-badge>', [
                            'label' => $permission,
                        ]);
                    })->implode('');
        
                    return '<div class="flex flex-wrap gap-2">' . $badges . '</div>';
                },
            ],
            'action' => [
                'label' => __('Action'),
                'render' => function ($role) use ($permissions) {
                    return view('roles.action', compact('role', 'permissions'))->render();
                },
            ],
        ];
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $permissions = Permission::get();
        if(\Auth::user()->can('Create Role'))
        {
            $user = \Auth::user();
            if($user->type == 'super admin')
            {
                $permissions = Permission::all()->pluck('name', 'id')->toArray();
               
            }
            else
            {
                $permissions = new Collection();
                foreach($user->roles as $role)
                {
                    $permissions = $permissions->merge($role->permissions);
                }
                $permissions = $permissions->pluck('name', 'id')->toArray();

            }
            return view('roles.create', ['permissions' => $permissions]);
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        if(\Auth::user()->can('Create Role'))
        {
            // $role = Role::where('name', '=', $request->name)->where('created_by',\Auth::user()->creatorId())->first();
            // if(isset($role))
            // {
            //     return redirect()->back()->with('error', __('The Role has Already Been Taken.'));
            // }
            // else
            // {

                $validator = \Validator::make(
                    $request->all(),
                    [
                        'name' => [
                            'required',
                            Rule::unique('roles')->where(function ($query) {
                            return $query->where('created_by', \Auth::user()->id)->where('store_id',\Auth::user()->current_store);
                            })
                        ],
                        'permissions' => 'required',
                    ]
                );
    
                if($validator->fails())
                {
                    $messages = $validator->getMessageBag();
    
                    return redirect()->back()->with('error', $messages->first());
                }
    

                $name             = $request['name'];
                $role             = new Role();
                $role->name       = $name;
                $role->store_id = \Auth::user()->current_store;
                $role->created_by = \Auth::user()->creatorId();
                $permissions      = $request['permissions'];
                $role->save();

                foreach($permissions as $permission)
                {
                    $p    = Permission::where('id', '=', $permission)->firstOrFail();
                    $role->givePermissionTo($p);
                }

                return redirect()->route('roles.index')->with('success', __('Role successfully created.'));
            // }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Role $role)
    {
        if(\Auth::user()->can('Edit Role'))
        {

            $user = \Auth::user();
            if($user->type == 'super admin')
            {
                $permissions = Permission::all()->pluck('name', 'id')->toArray();

            }
            else
            {
                $permissions = new Collection();
                foreach($user->roles as $role1)
                {
                    $permissions = $permissions->merge($role1->permissions);
                }
                $permissions = $permissions->pluck('name', 'id')->toArray();
            }


            return view('roles.edit', compact('role', 'permissions'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Role $role)
    {
        if(\Auth::user()->can('Edit Role'))
        {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required|max:100|unique:roles,name,' . $role['id'] . ',id,created_by,' . \Auth::user()->creatorId(),
                    'permissions' => 'required',
                ]
            );
            if($validator->fails())
            {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $input       = $request->except(['permissions']);
            $permissions = $request['permissions'];
            $role->fill($input)->save();

            $p_all = Permission::all();

            foreach($p_all as $p)
            {
                $role->revokePermissionTo($p);
            }

            foreach($permissions as $permission)
            {
                $p = Permission::where('id', '=', $permission)->firstOrFail();
                $role->givePermissionTo($p);
            }

            return redirect()->route('roles.index')->with('success', __('Role successfully updated.'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Role $role)
    {
        if(\Auth::user()->can('Delete Role'))
        {
            $role->delete();

            return redirect()->route('roles.index')->with(
                'success', __('Role successfully deleted.')
            );
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
