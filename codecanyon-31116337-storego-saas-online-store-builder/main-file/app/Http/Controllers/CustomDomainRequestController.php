<?php

namespace App\Http\Controllers;

use App\Models\CustomDomainRequest;
use Illuminate\Http\Request;

class CustomDomainRequestController extends Controller
{
    public function index(Request $request)
    {
        if (\Auth::user()->type == 'super admin')
        {
            $custom_domain_requests = CustomDomainRequest::all();

            $perPage = $request->get('per_page', 10);
            $currentPage = $request->get('page', 1);
            $offset = ($currentPage - 1) * $perPage;

            $search = $request->get('search_all');

            if ($request->ajax() && $search) {
                $filtered = $custom_domain_requests->filter(function ($row) use ($search) {
                    return str_contains(strtolower(optional($row->user)->name ?? '-'), strtolower($search)) ||
                        str_contains(strtolower(optional($row->store)->name ?? '-'), strtolower($search)) ||
                        str_contains(strtolower($row->custom_domain), strtolower($search));
                });

                $columns = $this->getCustomDomainRequestColumns();
                return view('components.table', [
                    'data' => $filtered,
                    'columns' => $columns,
                    'pagination' => null,
                ])->render();
            }

            $custom_domain_requests = new \Illuminate\Pagination\LengthAwarePaginator(
                $custom_domain_requests->slice($offset, $perPage),
                $custom_domain_requests->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            $columns = $this->getCustomDomainRequestColumns();
            
            return view ('custom_domain_request.index',compact('custom_domain_requests', 'columns'));
        } else {
            return redirect()->back()->with('error',__('Permission Denied.'));
        }
    }

    private function getCustomDomainRequestColumns()
    {
        return [
            'owner_name' => [
                'label' => __('Owner Name'),
                'render' => fn($custom_domain_request) => optional($custom_domain_request->user)->name ?? '-',
            ],
            'store_name' => [
                'label' => __('Store'),
                'render' => fn($custom_domain_request) => optional($custom_domain_request->store)->name ?? '-',
            ],
            'custom_domain' => [
                'label' => __('Custom Domain'),
                'render' => fn($custom_domain_request) => $custom_domain_request->custom_domain,
            ],
            'status' => [
                'label' => __('Status'),
                'render' => fn($custom_domain_request) => view('custom_domain_request.status', compact('custom_domain_request'))->render(),
            ],
            'action' => [
                'label' => __('Action'),
                'render' => fn($custom_domain_request) => view('custom_domain_request.action', compact('custom_domain_request'))->render(),
            ],
        ];
    }

    public function updateRequestStatus($id, $response)
    {
        if(\Auth::user()->type == 'super admin')
        {
            $custom_domain_requests = CustomDomainRequest::find($id);

            if(!empty($custom_domain_requests))
            {
                if($response == 1)
                {
                    $custom_domain_requests->status = 1;
                    $custom_domain_requests->update();
                } else {
                    $custom_domain_requests->status = '2';
                    $custom_domain_requests->update();

                    return redirect()->back()->with('success', __('Custom Domain Request Rejected Successfully.'));
                }
                return redirect()->back()->with('success', __('Custom Domain Request Approved Successfully.'));
            } else {
                return redirect()->back()->with('error', __('Something went wrong.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function destroy($id)
    {
        if(\Auth::user()->type == 'super admin')
        {
            $custom_domain_requests = CustomDomainRequest::find($id);
            $custom_domain_requests->delete();

            return redirect()->route('custom_domain_request.index')->with('success', __('Custom Domain Request deleted successfully'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }
}
