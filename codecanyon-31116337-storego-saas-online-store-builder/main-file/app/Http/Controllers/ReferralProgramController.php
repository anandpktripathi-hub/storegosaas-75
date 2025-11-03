<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReferralSetting;
use App\Models\ReferralTransaction;
use App\Models\User;
use App\Models\ReferralTransactionOrder;
use App\Models\Utility;
use Illuminate\Pagination\LengthAwarePaginator;

class ReferralProgramController extends Controller
{
    public function index(Request $request)
    {
        if(\Auth::user()->type == 'super admin'){
            $setting = ReferralSetting::where('created_by',\Auth::user()->id)->first();
            $payRequests = ReferralTransactionOrder::where('status' , 1)->get();

            $settings = Utility::getAdminPaymentSetting();
            $currency = isset($settings['currency_symbol']) ? $settings['currency_symbol'] : '$';
            
            $transactions = ReferralTransaction::get();

            // Paginate the data for normal view
            $perPage = $request->get('per_page', 10);
            $currentPage = $request->get('page', 1);
            $offset = ($currentPage - 1) * $perPage;

            $searchTerm = $request->get('search_all');
            if ($request->ajax() && $searchTerm) {
                $filteredData = $transactions->filter(function ($item) use ($searchTerm) {
                    $owner = \App\Models\User::where('type', 'Owner')->where('referral_code', $item->referral_code)->first();
                    return stripos(optional($owner)->name, $searchTerm) !== false ||
                        stripos(optional($item->getUser)->name, $searchTerm) !== false ||
                        stripos(optional($item->getPlan)->name, $searchTerm) !== false ||
                        stripos((string) $item->plan_price, $searchTerm) !== false ||
                        stripos((string) $item->commission, $searchTerm) !== false ||
                        stripos((string) $item->id, $searchTerm) !== false;
                });
                
                // Define columns
                $columns = [
                    'id' => [
                        'label' => '#',
                        'render' => function($row) use (&$counter, $offset) {
                            return $offset + ++$counter;
                        },
                    ],
                    'owner_name' => [
                        'label' => __('Owner Name'),
                        'render' => function($row) {
                            $owner = \App\Models\User::where('type', 'Owner')->where('referral_code', $row->referral_code)->first();
                            return $owner->name ?? '-';
                        },
                    ],
                    'referral_owner' => [
                        'label' => __('Referral Owner'),
                        'render' => fn($row) => $row->getUser->name ?? '-',
                    ],
                    'plan_name' => [
                        'label' => __('Plan Name'),
                        'render' => fn($row) => $row->getPlan->name ?? '-',
                    ],
                    'plan_price' => [
                        'label' => __('Plan Price'),
                        'render' => fn($row) => $currency . $row->plan_price,
                    ],
                    'commission' => [
                        'label' => __('Commission (%)'),
                        'render' => fn($row) => $row->commission ?? '',
                    ],
                    'commission_amount' => [
                        'label' => __('Commission Amount'),
                        'render' => fn($row) => $currency . (($row->plan_price * $row->commission) / 100),
                    ],
                ];
                
                return view('components.table')
                    ->with('data', $filteredData)
                    ->with('columns', $columns)
                    ->with('pagination', null)
                    ->render();
            }
            
            $transactions = new LengthAwarePaginator(
                $transactions->slice($offset, $perPage),
                $transactions->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            
            // Define columns
            $columns = [
                'id' => [
                    'label' => '#',
                    'render' => function($row) use (&$counter, $offset) {
                        return $offset + ++$counter;
                    },
                ],
                'owner_name' => [
                    'label' => __('Owner Name'),
                    'render' => function($row) {
                        $owner = \App\Models\User::where('type', 'Owner')->where('referral_code', $row->referral_code)->first();
                        return $owner->name ?? '-';
                    },
                ],
                'referral_owner' => [
                    'label' => __('Referral Owner'),
                    'render' => fn($row) => $row->getUser->name ?? '-',
                ],
                'plan_name' => [
                    'label' => __('Plan Name'),
                    'render' => fn($row) => $row->getPlan->name ?? '-',
                ],
                'plan_price' => [
                    'label' => __('Plan Price'),
                    'render' => fn($row) => $currency . $row->plan_price,
                ],
                'commission' => [
                    'label' => __('Commission (%)'),
                    'render' => fn($row) => $row->commission ?? '',
                ],
                'commission_amount' => [
                    'label' => __('Commission Amount'),
                    'render' => fn($row) => $currency . (($row->plan_price * $row->commission) / 100),
                ],
            ];

            return view('referral-program.index' , compact('setting' , 'payRequests' , 'transactions', 'columns', 'settings', 'currency'));
        }else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {

        $validator = \Validator::make(
            $request->all(), [

                               'percentage' => 'required|numeric|min:0',
                               'minimum_threshold_amount' => 'required|numeric|min:0',
                               'guideline' => 'required|string',
                           ]
        );

        if($validator->fails())
        {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        if($request->has('is_enable') && $request->is_enable == 'on')
        {
            $is_enable = 1;
        }
        else
        {
            $is_enable = 0;
        }
        
        $setting = ReferralSetting::where('created_by' , \Auth::user()->id)->first();

        if($setting == null)
        {
            $setting = new ReferralSetting();
        }
        $setting->percentage = $request->percentage;
        $setting->minimum_threshold_amount = $request->minimum_threshold_amount;
        $setting->is_enable  = $is_enable;
        $setting->guideline = $request->guideline;
        $setting->created_by = \Auth::user()->creatOrId();
        $setting->save();

        return redirect()->route('referral-program.index')->with('success', __('Referral Program Setting successfully Updated.'));

    }

    public function companyIndex(Request $request)
    {
        if(\Auth::user()->type == 'Owner'){
            $setting = ReferralSetting::where('created_by',1)->first();

            $objUser = \Auth::user();

            $transactions = ReferralTransaction::where('referral_code' , $objUser->referral_code)->get();

            $transactionsOrder = ReferralTransactionOrder::where('req_user_id',$objUser->id)->get();
            $paidAmount = $transactionsOrder->where('status' , 2)->sum('req_amount');

            $paymentRequest = ReferralTransactionOrder::where('status' , 1)->where('req_user_id',$objUser->id)->first();

            $settings = Utility::getAdminPaymentSetting();
            $currency = isset($settings['currency_symbol']) ? $settings['currency_symbol'] : '$';

            // Paginate the data for normal view
            $perPage = $request->get('per_page', 10);
            $currentPage = $request->get('page', 1);
            $offset = ($currentPage - 1) * $perPage;

            $searchTerm = $request->get('search_all');
            if ($request->ajax() && $searchTerm) {
                $filteredData = $transactions->filter(function ($item) use ($searchTerm) {
                    $owner = \App\Models\User::where('type', 'Owner')->where('referral_code', $item->referral_code)->first();
                    return stripos(optional($item->getUser)->name, $searchTerm) !== false ||
                        stripos(optional($item->getPlan)->name, $searchTerm) !== false ||
                        stripos((string) $item->plan_price, $searchTerm) !== false ||
                        stripos((string) $item->commission, $searchTerm) !== false ||
                        stripos((string) $item->id, $searchTerm) !== false;
                });
                
                // Define columns
                $columns = [
                    'id' => [
                        'label' => '#',
                        'render' => function($row) use (&$counter, $offset) {
                            return $offset + ++$counter;
                        },
                    ],
                    'referral_owner' => [
                        'label' => __('Referral Owner'),
                        'render' => fn($row) => $row->getUser->name ?? '-',
                    ],
                    'plan_name' => [
                        'label' => __('Plan Name'),
                        'render' => fn($row) => $row->getPlan->name ?? '-',
                    ],
                    'plan_price' => [
                        'label' => __('Plan Price'),
                        'render' => fn($row) => $currency . $row->plan_price,
                    ],
                    'commission' => [
                        'label' => __('Commission (%)'),
                        'render' => fn($row) => $row->commission ?? '',
                    ],
                    'commission_amount' => [
                        'label' => __('Commission Amount'),
                        'render' => fn($row) => $currency . (($row->plan_price * $row->commission) / 100),
                    ],
                ];
                
                return view('components.table')
                    ->with('data', $filteredData)
                    ->with('columns', $columns)
                    ->with('pagination', null)
                    ->render();
            }
            
            $transactions = new LengthAwarePaginator(
                $transactions->slice($offset, $perPage),
                $transactions->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            
            // Define columns
            $columns = [
                'id' => [
                    'label' => '#',
                    'render' => function($row) use (&$counter, $offset) {
                        return $offset + ++$counter;
                    },
                ],
                'referral_owner' => [
                    'label' => __('Referral Owner'),
                    'render' => fn($row) => $row->getUser->name ?? '-',
                ],
                'plan_name' => [
                    'label' => __('Plan Name'),
                    'render' => fn($row) => $row->getPlan->name ?? '-',
                ],
                'plan_price' => [
                    'label' => __('Plan Price'),
                    'render' => fn($row) => $currency . $row->plan_price,
                ],
                'commission' => [
                    'label' => __('Commission (%)'),
                    'render' => fn($row) => $row->commission ?? '',
                ],
                'commission_amount' => [
                    'label' => __('Commission Amount'),
                    'render' => fn($row) => $currency . (($row->plan_price * $row->commission) / 100),
                ],
            ];

            return view('referral-program.company' , compact('setting' , 'transactions' , 'paidAmount' , 'transactionsOrder' , 'paymentRequest', 'columns', 'settings', 'currency', 'objUser'));
        }else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function requestedAmountSent($paidAmount)
    {
        $owner = \Auth::user();
        // $id  = \Illuminate\Support\Facades\Crypt::decrypt($id);
        
        return view('referral-program.request_amount' , compact('owner','paidAmount'));
    }

    public function requestCancel($id)
    {
        $transaction = ReferralTransactionOrder::where('req_user_id',$id)->orderBy('id','desc')->first();
        $transaction->delete();
        // $transaction->status = 0;
        // $transaction->req_user_id = \Auth::user()->id;
        // $transaction->save();

        return redirect()->route('referral-program.company')->with('success', __('Request Cancel Successfully.'));
    }

    public function requestedAmountStore(Request $request , $id)
    {
        $order = new ReferralTransactionOrder();
        $order->req_amount =  $request->request_amount;
        $order->req_user_id = \Auth::user()->id;
        $order->status = 1;
        $order->date = date('Y-m-d');
        $order->save();

        return redirect()->route('referral-program.company')->with('success', __('Request Send Successfully.'));
    }

    public function requestedAmount($id , $status)
    {
        $setting = ReferralSetting::where('created_by',1)->first();

        $transaction = ReferralTransactionOrder::find($id);

        $paidAmount = ReferralTransactionOrder::where('req_user_id',$transaction->req_user_id)->where('status' , 2)->sum('req_amount');
        $user = User::find($transaction->req_user_id);

        $netAmount = $user->commission_amount - $paidAmount;

        if($transaction->req_amount > $netAmount && $status == 1)
        {
            $transaction->status = 0;

            $transaction->save();

            return redirect()->route('referral-program.index')->with('error', __('This request cannot be accepted because it exceeds the commission amount.'));
        }
        elseif($transaction->req_amount <= $setting->minimum_threshold_amount && $status == 1)
        {
            $transaction->status = 0;

            $transaction->save();
            return redirect()->route('referral-program.index')->with('error', __('This request cannot be accepted because it less than the threshold amount.'));
        }
        elseif($status == 0)
        {
            $transaction->status = 0;

            $transaction->save();

            return redirect()->route('referral-program.index')->with('error', __('Request Rejected Successfully.'));
        }
        else
        {
            $transaction->status = 2;

            $transaction->save();
            return redirect()->route('referral-program.index')->with('success', __('Request Aceepted Successfully.'));
        }        
    }

    public function show($id)
    {
        return redirect()->back()->with('error', __('Permission denied.'));
    }
}
