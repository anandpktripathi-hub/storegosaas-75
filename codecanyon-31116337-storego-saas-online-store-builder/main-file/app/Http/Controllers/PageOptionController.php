<?php

namespace App\Http\Controllers;

use App\Models\PageOption;
use App\Models\Store;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\Template;
use Illuminate\Support\Facades\Auth;

class PageOptionController extends Controller
{
    public function __construct()
    {
        // if(\Auth::check())
        // {
        //      \App::setLocale(\Auth::user()->lang);
        // }
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(\Auth::user() && \Auth::user()->can('Manage Custom Page')){
            $plan = Plan::find(\Auth::user()->plan);
            if($plan->additional_page == 'on'){
                $store_id    = Auth::user();
                $store_settings = Store::where('id', $store_id->current_store)->first();
                $pageoptions = PageOption::where('store_id', $store_settings->id)->where('created_by', \Auth::user()->creatorId())->get();
        
                $templateName = Template::where('module', 'custom page')->get();
                $currantLang = \Auth::user()->lang;

                // Get the remote domain
                $store = Store::where('id',$store_settings->id)->where('enable_domain' , 'on')->first();
        
                // If the subdomain exists
                $sub_store = \App\Models\Store::where('id', $store_settings->id)->where('enable_subdomain' , 'on')->first();

                $perPage = $request->get('per_page', 10);
                $currentPage = $request->get('page', 1);
                $offset = ($currentPage - 1) * $perPage;
                $search = $request->get('search_all');

                if ($request->ajax() && $search) {
                    $filtered = $pageoptions->filter(function ($pageoption) use ($search) {
                        return str_contains(strtolower($pageoption->name), strtolower($search)) ||
                            str_contains(strtolower($pageoption->enable_page_header == 'on' ? __('on') : __('off')), strtolower($search));
                    });

                    $columns = $this->getCustomPageColumns($store, $sub_store, $plan, $templateName, $currantLang);
                    return view('components.table', [
                        'data' => $filtered,
                        'columns' => $columns,
                        'pagination' => null,
                    ])->render();
                }

                $pageoptions = new \Illuminate\Pagination\LengthAwarePaginator(
                    $pageoptions->slice($offset, $perPage),
                    $pageoptions->count(),
                    $perPage,
                    $currentPage,
                    ['path' => $request->url(), 'query' => $request->query()]
                );
                $columns = $this->getCustomPageColumns($store, $sub_store, $plan, $templateName, $currantLang);
        
                return view('pageoption.index', compact('pageoptions','store_id','store_settings','store','sub_store', 'columns', 'plan', 'templateName', 'currantLang'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    private function getCustomPageColumns($store, $sub_store, $plan, $templateName, $currantLang): array
    {
        return [
            'name' => [
                'label' => __('Name'),
                'render' => fn($pageoption) => $pageoption->name,
            ],
            'page_slug' => [
                'label' => __('Page Slug'),
                'render' => function($pageoption) use ($store, $sub_store) {
                    if ($store && $store->enable_domain == 'on'){
                        return $store->domains . '/page/' . $pageoption->slug;
                    }elseif($sub_store && $sub_store->enable_subdomain == 'on'){
                        return $sub_store->subdomain . '/page/' . $pageoption->slug;
                    }else{
                        return env('APP_URL') . '/page/' . $pageoption->slug;
                    }
                },
            ],
            'header' => [
                'label' => __('Header'),
                'render' => fn($pageoption) => ucfirst($pageoption->enable_page_header == 'on' ? __('on') : __('off')),
            ],
            'action' => [
                'label' => __('Action'),
                'render' => function ($pageoption) use ($plan, $templateName, $currantLang) {
                    return view('pageoption.action', compact('pageoption', 'plan', 'templateName', 'currantLang'))->render();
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
        if(\Auth::user()->can('Create Custom Page')){
            return view('pageoption.create');
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
       
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(\Auth::user()->can('Create Custom Page')){
            $validator = \Validator::make(
                $request->all(), [
                                'name' => 'required|max:120',
                            ]
            );
            if($validator->fails())
            {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }


            $data     = [
                'name' => $request->name,
                'contents' => $request->contents,
                'store_id' => \Auth::user()->current_store,
                'enable_page_header' => !empty($request->enable_page_header) ? $request->enable_page_header : 'off',
                'enable_page_footer' => !empty($request->enable_page_footer) ? $request->enable_page_footer : 'off',
                'created_by' => \Auth::user()->creatorId(),
            ];
            $pageslug = PageOption::create($data);

            return redirect()->back()->with('success', __('Page Successfully added!'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\PageOption $pageOption
     *
     * @return \Illuminate\Http\Response
     */
    public function show(PageOption $pageOption)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\PageOption $pageOption
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if(\Auth::user()->can('Edit Custom Page')){
            $pageOption = PageOption::find($id);
            return view('pageoption.edit', compact('pageOption'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\PageOption $pageOption
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        if(\Auth::user()->can('Edit Custom Page')){
            $pageOption = PageOption::find($id);
            $validator = \Validator::make(
                $request->all(), [
                                'name' => 'required|max:120',
                            ]
            );
            if($validator->fails())
            {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $pageOption->name     = $request->name;
            $pageOption->contents = $request->contents;
            $pageOption->enable_page_header = $request->enable_page_header;
            $pageOption->enable_page_footer = $request->enable_page_footer;
            $pageOption->update();

            return redirect()->back()->with('success', __('Page Successfully Updated!'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\PageOption $pageOption
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(\Auth::user()->can('Delete Custom Page')){
            $pageOption = PageOption::find($id);

            $pageOption->delete();

            return redirect()->back()->with('success', __('Page Deleted!'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
