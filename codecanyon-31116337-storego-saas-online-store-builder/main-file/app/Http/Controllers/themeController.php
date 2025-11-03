<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utility;
use App\Models\Store;
use Illuminate\Support\Facades\File;

class themeController extends Controller
{
    public function index(){
        if(\Auth::user()->can('Manage Themes')){
            $user = \Auth::user();
            $store_settings = Store::where('id', $user->current_store)->first();
            $theme_json = \App\Models\Utility::themeOne();
            return view('themes.themes',compact('store_settings', 'theme_json'));
        }
        else{
            return redirect()->back()->with('error',__('Permission Denied.'));
        }
    }

    public function loadTheme($slug, $theme)
    {
        if(\Auth::user()->can('Edit Themes')){
            $store = Store::where('slug', $slug)->first();
            if(!empty($store)){
                $getStoreThemeSetting = Utility::getStoreThemeSetting($store->id, $theme);
                $getStoreThemeSetting1 = [];

                if(!empty($getStoreThemeSetting['dashboard'])) {
                    $getStoreThemeSetting = json_decode($getStoreThemeSetting['dashboard'], true);
                    $getStoreThemeSetting1 = Utility::getStoreThemeSetting($store->id, $theme);
                }


                if (empty($getStoreThemeSetting)) {
                    $path = storage_path()."/uploads/" . $theme . "/" . $theme . ".json" ;
                    if (!File::exists($path)) {
                        $path = storage_path()."/uploads/" . $store->theme_dir . "/" . $store->theme_dir . ".json" ;
                    }

                    $getStoreThemeSetting = json_decode(file_get_contents($path), true);
                }
                // dd($getStoreThemeSetting);
                return response()->json([
                    'store' => $store,
                    'theme' => $theme,
                    'data' => array_values($getStoreThemeSetting)
                ]);
            }else{
                return redirect()->back()->with('error', __('Store not found.'));
            }
        }
        else{
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }
}
