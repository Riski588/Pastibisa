<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CampaignExport;
use Barryvdh\DomPDF\Facade\Pdf;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campaigns = Campaign::all();
        return view('admin.campaign.index', compact('campaigns'));
    }

    public function actived($id)
    {
        $campaign = Campaign::find($id);
        $campaign->actived = !$campaign->actived;
        $campaign->save();
        return redirect()->route('admin.campaigns.index')->with('success', 'Data Berhasil Nonaktif!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.campaign.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'target' => 'required',
            'major' => 'required',
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul campaign harus diisi',
            'target.required' => 'Target campaign harus diisi',
            'major.required' => 'Major campaign harus diisi',
            'poster.required' => 'Poster harus diisi',
            'poster.mimes' => 'Poster harus berbentuk JPG/JEPG/PNG/SVG/WEBP',
            'description.required' => 'Deskripsi campaign harus diisi',
            'description.min' => 'Deskripsi campaign diisi minimal 10 karakter'
        ]);
        $poster = $request->file('poster');
        $namaFile = rand(1, 10) . "-poster." . $poster->getClientOriginalExtension();
        $path = $poster->storeAs("poster", $namaFile, "public");

        $createData = Campaign::create([
            'title' => $request->title,
            'target' => $request->target,
            'major' => $request->major,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('admin.campaigns.index')->with('success', 'Berhasil, tambah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data campaign, coba lagi!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Campaign $campaign)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $campaign = Campaign::find($id);
        return view('admin.campaign.edit', compact('campaign'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'target' => 'required',
            'major' => 'required',
            'poster' => 'mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul campaign harus diisi',
            'target.required' => 'Target campaign harus diisi',
            'major.required' => 'Major campaign harus diisi',
            'poster.required' => 'Poster harus diisi',
            'poster.mimes' => 'Poster harus berbentuk JPG/JEPG/PNG/SVG/WEBP',
            'description.required' => 'Deskripsi harus diisi',
            'description.min' => 'Deskripsi diisi minimal 10 karakter'
        ]);
        $campaign = Campaign::find($id);
        if ($request->file('poster')) {
            $posterSebelumnya = storage_path('app/public/' . $campaign['poster']);
            if (file_exists($posterSebelumnya)) {
                unlink($posterSebelumnya);
            }
            $poster = $request->file('poster');
            $namaFile = rand(1, 10) . "-poster." . $poster->getClientOriginalExtension();
            $path = $poster->storeAs("poster", $namaFile, "public");
        }

        $createData = Campaign::where('id', $id)->update([
            'title' => $request->title,
            'target' => $request->target,
            'major' => $request->major,
            'poster' => $path ?? $campaign['poster'],
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('admin.campaigns.index')->with('success', 'Berhasil, mengubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data campaign, coba lagi!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $campaign = Campaign::find($id);

        if ($campaign->poster && storage::disk('public')->exists($campaign->poster)) {
            storage::disk('public')->delete($campaign->poster);
        }
        $campaign->delete();
        return redirect()->route('admin.campaigns.index')->with('success', 'Data Berhasil Dihapus!');
    }

    public function exportExcel()
    {
        $fileName = 'data-campaign.xlsx';
        return Excel::download(new CampaignExport, $fileName);
    }

    public function exportPdf()
    {
        $campaigns = Campaign::all()->toArray();
        view()->share('campaigns', $campaigns);
        $pdf = Pdf::loadView('admin.campaign.export-pdf', ['campaigns' => $campaigns]);
        return $pdf->download('ALL-CAMPAIGNS.pdf');
    }

    public function chart()
    {
        $campaignActive = Campaign::where('actived', 1)->count();
        $campaignNonActive = Campaign::where('actived', 0)->count();
        $data = [$campaignActive, $campaignNonActive];
        return response()->json([
            'data' => $data
        ]);
    }

    public function trash()
    {
        $campaignTrash = Campaign::onlyTrashed()->get();
        return view('admin.campaign.trash', compact('campaignTrash'));
    }

    public function restore($id)
    {
        $campaign = Campaign::onlyTrashed()->find($id);
        $campaign->restore();
        return redirect()->route('admin.campaigns.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $campaign = Campaign::onlyTrashed()->find($id);
        $campaign->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya!');
    }

    public function campaignList()
    {
        $campaigns = Campaign::where('actived', 1)->get();
        return view('donation.campaign', compact('campaigns'));
    }
}
