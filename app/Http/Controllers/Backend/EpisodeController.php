<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Episode;
use App\Models\Movie;
use Carbon\Carbon;

class EpisodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $episodes = Episode::with('movie')->orderBy('id', 'DESC')->get();
        //return response()->json($episodes);
        return view('admin.episode.index', compact('episodes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $listMovie = Movie::orderBy('id', 'DESC')->pluck('title', 'id', 'type');
        return view('admin.episode.create', compact('listMovie'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $episode = new Episode();
        $episode->movie_id = $request->movie_id;
        $episode->link_phim = $request->link_phim;
        $episode->episode = $request->episode;
        $episode->created_at = Carbon::now('Asia/Ho_Chi_Minh');
        $episode->updated_at = Carbon::now('Asia/Ho_Chi_Minh');
        $episode->save();
        return redirect()->route('episode.index')->with('success', 'Thêm tập phim thành công !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $episode = Episode::findOrFail($id);
        $listMovie = Movie::orderBy('id', 'DESC')->pluck('title', 'id');
        return view('admin.episode.update', compact('episode', 'listMovie'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $episode =  Episode::findOrFail($id);
        $episode->movie_id = $request->movie_id;
        $episode->link_phim = $request->link_phim;
        $episode->episode = $request->episode;
        $episode->updated_at = Carbon::now('Asia/Ho_Chi_Minh');
        $episode->save();
        return redirect()->route('episode.index')->with('success', 'Cập nhật tập phim thành công !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $episode = Episode::findOrFail($id);
        $episode->delete();
        return redirect()->back()->with('success', 'Xóa thành công!');
    }

    //Lấy tập phim
    public function select_movie()
    {
        $id = $_GET['id'];
        $movie_by_id = Movie::find($id);
        $output = '<option value="">---Chọn tập phim---</option>';
        if ($movie_by_id->type == 'phimbo') {

            for ($i = 1; $i <= $movie_by_id->total_episode; $i++) {
                $output .= '<option value="' . $i . '">' . $i . '</option>';
            }
        } else {
            $output .= '<option value="HD">HD</option>
            <option value="FullHD">FullHD</option>';
        }
        echo $output;
    }
}
