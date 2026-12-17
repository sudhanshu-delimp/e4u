<?php

namespace App\Http\Controllers\Escort;

use App\Http\Controllers\Controller;
use App\Models\InfluencerUpload;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class InfluencerUploadController extends Controller
{

  public function index(Request $request)
  {
    if ($request->ajax()) {
      $uploads = InfluencerUpload::where('logo', date('Y'));

      return DataTables::of($uploads)
        ->addIndexColumn()
        ->editColumn('description', function ($row) {
          $logo = asset('images/e4u_coin_icons/E4U_Coin_' . $row->logo . '.png');

          return '
        <div class="guide-document">
            <img src="' . $logo . '" alt="" style="width: 100px"><br></br>
            <div>
                <a href="' . $logo . '"
                    target="_blank"
                    class="custom_links_design"
                    download="E4U_Coin_' . $row->logo . '.png">
                    E4U Influencer
                </a>
                <p>' . e($row->description) . '</p>
            </div>
        </div>
    ';
        })
        ->editColumn('year', function ($row) {
          return $row->year ?? '---';
        })
        ->editColumn('platform', function ($row) {
          return $row->platform ?? '---';
        })
        ->editColumn('logo', function ($row) {
          return $row->logo ?? '---';
        })
        ->rawColumns(['description'])
        ->make(true);
    }

    return view('escort.dashboard.influencer.uploads');
  }
}
