<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\PlanOrder;
use App\Models\plan_request;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class PlanRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(\Auth::user()->can('Manage Plan Request')){
            if (\Auth::user()->type == 'super admin') {
                $plan_requests = plan_request::all();

                $perPage = $request->get('per_page', 10);
                $currentPage = $request->get('page', 1);
                $offset = ($currentPage - 1) * $perPage;

                $searchTerm = $request->get('search_all');

                if ($request->ajax() && $searchTerm) {
                    $filteredData = $plan_requests->filter(function ($item) use ($searchTerm) {
                        return stripos(optional($item->user)->name ?? '-', $searchTerm) !== false ||
                            stripos(optional($item->plan)->name ?? '-', $searchTerm) !== false ||
                            stripos(\App\Models\Utility::getDateFormated($item->created_at, false), $searchTerm) !== false ||
                            stripos($item->duration, $searchTerm) !== false;
                    });

                    $columns = $this->getPlanRequestColumns();
                    return view('components.table', [
                        'data' => $filteredData,
                        'columns' => $columns,
                        'pagination' => null
                    ])->render();
                }

                $plan_requests = new \Illuminate\Pagination\LengthAwarePaginator(
                    $plan_requests->slice($offset, $perPage),
                    $plan_requests->count(),
                    $perPage,
                    $currentPage,
                    ['path' => $request->url(), 'query' => $request->query()]
                );

                $columns = $this->getPlanRequestColumns();
                
                return view('plan_request.index', compact('plan_requests', 'columns'));
            } else {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    private function getPlanRequestColumns()
    {
        return [
            'user_name' => [
                'label' => __('Name'),
                'render' => fn($plan_request) => optional($plan_request->user)->name ?? '-',
            ],
            'plan_name' => [
                'label' => __('Plan Name'),
                'render' => fn($plan_request) => optional($plan_request->plan)->name ?? '-',
            ],
            'max_products' => [
                'label' => __('Max Products'),
                'render' => fn($plan_request) => isset($plan_request->plan) && $plan_request->plan->max_products == '-1' ? __('Unlimited') : $plan_request->plan->max_products,
            ],
            'max_stores' => [
                'label' => __('Max Stores'),
                'render' => fn($plan_request) => isset($plan_request->plan) && $plan_request->plan->max_stores == '-1' ? __('Unlimited') : $plan_request->plan->max_stores,
            ],
            'duration' => [
                'label' => __('Duration'),
                'render' => fn($plan_request) => 
                    ($plan_request->duration == 'Lifetime' ? __('Lifetime') : 'One ' . $plan_request->duration),
            ],
            'created_at' => [
                'label' => __('Created at'),
                'render' => fn($plan_request) => \App\Models\Utility::getDateFormated($plan_request->created_at, false),
            ],
            'actions' => [
                'label' => __('Action'),
                'render' => function ($plan_request) {
                    return view('plan_request.action', compact('plan_request'))->render();
                },
            ],
        ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\plan_request  $plan_request
     * @return \Illuminate\Http\Response
     */
    public function show(plan_request $plan_request)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\plan_request  $plan_request
     * @return \Illuminate\Http\Response
     */
    public function edit(plan_request $plan_request)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\plan_request  $plan_request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, plan_request $plan_request)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\plan_request  $plan_request
     * @return \Illuminate\Http\Response
     */
    public function destroy(plan_request $plan_request)
    {
        //
    }

    public function requestView($plan_id)
    {
        if (Auth::user()->type != 'super admin') {
            $planID = \Illuminate\Support\Facades\Crypt::decrypt($plan_id);
            $plan = Plan::find($planID);

            if (!empty($plan)) {
                return view('plan_request.show', compact('plan'));
            } else {
                return redirect()->back()->with('error', __('Something went wrong.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function userRequest($plan_id)
    {
        $objUser = Auth::user();
        if ($objUser->requested_plan == 0) {
            $planID = \Illuminate\Support\Facades\Crypt::decrypt($plan_id);
            $plan = Plan::find($planID);
            if (!empty($planID)) {
                plan_request::create([
                    'user_id' => $objUser->id,
                    'plan_id' => $planID,
                    'duration'=>$plan->duration
                ]);

                // Update User Table
                //$objUser->update(['requested_plan' => $planID]);
                $objUser['requested_plan'] = $planID;
                $objUser->update();

                return redirect()->back()->with('success', __('Request Send Successfully.'));
            } else {
                return redirect()->back()->with('error', __('Something went wrong.'));
            }
        } else {
            return redirect()->back()->with('error', __('You already send request to another plan.'));
        }
    }

    public function acceptRequest($id, $response)
    {
        if (Auth::user()->type == 'super admin') {
            $plan_request = plan_request::find($id);
            if (!empty($plan_request)) {
                $user = User::find($plan_request->user_id);

                if ($response == 1) {
                    $user->requested_plan = $plan_request->plan_id;
                    $user->plan = $plan_request->plan_id;
                    $user->	requested_plan = '0';
                    $user->save();

                    $plan = Plan::find($plan_request->plan_id);
                    $assignPlan = $user->assignPlan($plan_request->plan_id, $plan_request->duration);
                    $price = $plan->{$plan_request->duration . '_price'};

                    if ($assignPlan['is_success'] == true && !empty($plan)) {
                        $admin_payment_setting = Utility::getAdminPaymentSetting();
                        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
                        PlanOrder::create(
                            [
                                'order_id' => $orderID,
                                'name' => null,
                                'email' => null,
                                'card_number' => null,
                                'card_exp_month' => null,
                                'card_exp_year' => null,
                                'plan_name' => $plan->name,
                                'plan_id' => $plan->id,
                                'price' => $plan->price,
                                'coupon' => null,
                                'coupon_json' => null,
                                'discount_price' => null,
                                'store_id' => null,
                                'price_currency' => isset($admin_payment_setting['currency']) ? $admin_payment_setting['currency'] : 'USD',
                                'txn_id' => '',
                                'payment_type' => __('Zero Price'),
                                'payment_status' => 'succeeded',
                                'receipt' => null,
                                'user_id' => $user->id,
                            ]
                        );

                        Utility::referralTransaction($plan,$user);
                        $plan_request->delete();

                        return redirect()->back()->with('success', __('Plan successfully upgraded.'));
                    } else {
                        return redirect()->back()->with('error', __('Plan fail to upgrade.'));
                    }
                } else {
                    $user['requested_plan'] = '0';
                    $user->update();

                    $plan_request->delete();

                    return redirect()->back()->with('success', __('Request Rejected Successfully.'));
                }
            } else {
                return redirect()->back()->with('error', __('Something went wrong.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function cancelRequest($id)
    {

        $user = User::find($id);
        $user['requested_plan'] = '0';
        $user->update();
        plan_request::where('user_id', $id)->delete();

        return redirect()->back()->with('success', __('Request Canceled Successfully.'));
    }

}
