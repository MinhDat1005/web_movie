<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Category;
use App\Models\Country;
use App\Models\Genre;
use Carbon\Carbon; //Thư viện Carbon để lấy thời gian hiện tại
use Illuminate\Support\Facades\File;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list_Movie = Movie::with('category', 'country', 'genre', 'movie_genre')->orderBy('id', 'DESC')->get(); //lấy danh sách phim

        $path = public_path() . "/json";
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }
        File::put($path . '/movie.json', json_encode($list_Movie));
        //with() sẽ lấy các quan quan hệ của bảng khác để hiển thị.Được liên kết ở Model Movie
        $category = Category::pluck('title', 'id'); //lấy danh sách danh mục phim
        $country = Country::pluck('title', 'id'); //lấy danh sách quốc gia
        $genre = Genre::pluck('title', 'id'); //lấy danh sách thể loại phim
        $genre_list = Genre::all();


        //----------------------------Phim hot-----------------------------

        return view('admin.movie.index', compact('list_Movie', 'category', 'country', 'genre', 'genre_list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = Category::pluck('title', 'id');
        $country = Country::pluck('title', 'id');
        $genre = Genre::pluck('title', 'id');
        $genre_list = Genre::all();
        return view('admin.movie.create', compact('category', 'country', 'genre', 'genre_list'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $movie = new Movie();
        $movie->title = $request->title;
        $movie->name_english = $request->name_english;
        $movie->actor = $request->actor;
        $movie->duration = $request->duration;
        $movie->type = $request->type;
        $movie->topview = $request->topview;
        $movie->trailer = $request->trailer;
        $movie->slug = $request->slug;
        $movie->description = $request->description;
        $movie->category_id = $request->category_id;
        // $movie->genre_id = $request->genre_id;
        $movie->country_id = $request->country_id;
        $movie->status = $request->status;
        $movie->phim_hot = $request->phim_hot;
        $movie->resolution = $request->resolution;
        $movie->version = $request->version;
        $movie->created_at = Carbon::now('Asia/Ho_Chi_Minh');
        $movie->updated_at = Carbon::now('Asia/Ho_Chi_Minh');
        foreach ($request->genre as $genre) {
            $movie->genre_id = $genre[0];
        }



        //Hình ảnh
        $get_Image = $request->file(('image'));
        if ($get_Image) {
            $get_name_image = $get_Image->getClientOriginalName(); //Lấy hình ảnh
            $name_image = current(explode('.', $get_name_image)); //tách hình ảnh thành mảng ([0]=>hinh1, [1]=>đuôi mở rộng) -> và nó sẽ lấy tên hình; 
            //current() sẽ lấy phần tử đầu tiên;
            //end() lấy phần cuối; explode() sẽ tách chuỗi thành mảng 
            $new_image = $name_image . rand(0, 99) . '.' . $get_Image->getClientOriginalExtension();
            //rand(0,99) sẽ lấy ngẫu nhiên số để thêm vào tên ảnh trách trùng tên hình và đuôi phía sau là đuôi mở rộng
            //[0]=>hinh12445, [1]=>đuôi mở rộng
            $get_Image->move('uploads/movie/', $new_image);
            // File::copy($path . $new_image . $path_gallery . $new_image);
            $movie->image = $new_image; //lưu tên hình CSDL
        }
        $movie->save();

        $movie->movie_genre()->attach($request->genre);
        return redirect()->route('movie.index')->with('success', 'Thêm phim thành công !');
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
        $movie = Movie::findOrFail($id); //lấy id của phim cần sửa
        $category = Category::pluck('title', 'id');
        $country = Country::pluck('title', 'id');
        $genre = Genre::pluck('title', 'id');
        return view('admin.movie.update', compact('movie', 'category', 'country', 'genre'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $movie =  Movie::findOrFail($id);
        $movie->title = $request->title;
        $movie->name_english = $request->name_english;
        $movie->actor = $request->actor;
        $movie->duration = $request->duration;
        $movie->slug = $request->slug;
        $movie->description = $request->description;
        $movie->category_id = $request->category_id;
        // $movie->topview = $request->topview;

        $movie->genre_id = $request->genre_id;
        $movie->country_id = $request->country_id;
        $movie->status = $request->status;
        $movie->phim_hot = $request->phim_hot;
        $movie->resolution = $request->resolution;
        $movie->version = $request->version;
        $movie->type = $request->type;
        $movie->trailer = $request->trailer;


        $movie->updated_at = Carbon::now('Asia/Ho_Chi_Minh');

        //Hình ảnh
        $get_Image = $request->file(('image'));
        if ($get_Image) {
            if (file_exists('uploads/movie/' . $movie->image)) {
                unlink('uploads/movie/' . $movie->image); //Xóa hình ảnh

            } else {
                $get_name_image = $get_Image->getClientOriginalName(); //Lấy hình ảnh
                $name_image = current(explode('.', $get_name_image)); //tách hình ảnh thành mảng ([0]=>hinh1, [1]=>đuôi mở rộng) -> và nó sẽ lấy tên hình; 
                //current() sẽ lấy phần tử đầu tiên;
                //end() lấy phần cuối; explode() sẽ tách chuỗi thành mảng 
                $new_image = $name_image . rand(0, 99) . '.' . $get_Image->getClientOriginalExtension();
                //rand(0,99) sẽ lấy ngẫu nhiên số để thêm vào tên ảnh trách trùng tên hình và đuôi phía sau là đuôi mở rộng
                //[0]=>hinh12445, [1]=>đuôi mở rộng
                $get_Image->move('uploads/movie/', $new_image);
                // File::copy($path . $new_image . $path_gallery . $new_image);
                $movie->image = $new_image; //lưu tên hình CSDL}

            }
        }
        $movie->save();
        return redirect()->route('movie.index')->with('success', 'Cập nhật phim thành công !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Tìm phim, nếu không có sẽ báo lỗi 404
        $movie = Movie::findOrFail($id);

        // Nếu ảnh tồn tại thì xóa
        $imagePath = public_path('uploads/movie/' . $movie->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        // Không cần xóa thêm bằng whereIn, vì $movie->delete() đã đủ
        $movie->delete();

        return redirect()->back()->with('success', 'Xóa phim thành công!');
    }


    public function update_topview(Request $request)
    {
        $data = $request->all();
        $movie = Movie::find($data['id']); // ✅ tìm phim theo id

        if ($movie) {
            $movie->topview = $data['topview'];
            $movie->save();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy phim'], 404);
        }
    }

    public function filter_topview(Request $request)
    {
        $data = $request->all();
        $movies = Movie::where('topview', $data['value'])->orderBy('updated_at', 'DESC')->take(10)->get();
        $output = '';

        foreach ($movies as $item) {
            $text = match ($item->resolution) {
                0 => 'HD',
                1 => 'SD',
                2 => 'HDCam',
                3 => 'Cam',
                4 => 'FullHD',
            };

            $output .= '<div role="tabpanel" class="tab-pane halim-ajax-popular-post">
                        <div class="halim-ajax-popular-post-loading hidden"></div>
                        <div id="halim-ajax-popular-post" class="popular-post">
                            <div class="item post-37176">
                                <a href="' . url('phim/' . $item->slug) . '" title="' . $item->title . '">
                                    <div class="item-link">
                                        <img src="' . url('uploads/movie/' . $item->image) . '"
                                            class="lazy post-thumb" alt="' . $item->title . '"
                                            title="' . $item->title . '" />
                                        <span class="is_trailer">' . $text . '</span>
                                    </div>
                                    <p class="title">' . $item->title . '</p>
                                </a>
                                <div class="viewsCount" style="color: #9d9d9d;">3.2K lượt xem</div>
                                <div style="float: left;">
                                    <span class="user-rate-image post-large-rate stars-large-vang"
                                        style="display: block;">
                                        <span style="width: 0%"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>';
        }

        echo $output;
    }

    public function filter_topview_default(Request $request)
    {
        $data = $request->all();
        $movies = Movie::where('topview', 0)->orderBy('updated_at', 'DESC')->take(10)->get();
        $output = '';

        foreach ($movies as $item) {
            $text = match ($item->resolution) {
                0 => 'HD',
                1 => 'SD',
                2 => 'HDCam',
                3 => 'Cam',
                4 => 'FullHD',
            };

            $output .= '<div role="tabpanel" class="tab-pane halim-ajax-popular-post">
                        <div class="halim-ajax-popular-post-loading hidden"></div>
                        <div id="halim-ajax-popular-post" class="popular-post">
                            <div class="item post-37176">
                                <a href="' . url('phim/' . $item->slug) . '" title="' . $item->title . '">
                                    <div class="item-link">
                                        <img src="' . url('uploads/movie/' . $item->image) . '"
                                            class="lazy post-thumb" alt="' . $item->title . '"
                                            title="' . $item->title . '" />
                                        <span class="is_trailer">' . $text . '</span>
                                    </div>
                                    <p class="title">' . $item->title . '</p>
                                </a>
                                <div class="viewsCount" style="color: #9d9d9d;">3.2K lượt xem</div>
                                <div style="float: left;">
                                    <span class="user-rate-image post-large-rate stars-large-vang"
                                        style="display: block;">
                                        <span style="width: 0%"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>';
        }

        echo $output;
    }
}
