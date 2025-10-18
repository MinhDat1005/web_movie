<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Episode;
use App\Models\Country;
use App\Models\Category;
use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function home()
    {
        $country = Country::orderBy('id', 'DESC')->where('status', 0)->get(); //lấy quốc gia
        $category = Category::orderBy('id', 'ASC')->where('status', 0)->get(); //lấy danh mục
        $genre = Genre::orderBy('id', 'DESC')->where('status', 0)->get(); //lấy thể loại

        $category_home = Category::with('movies')->orderBy('id', 'ASC')->where('status', 0)->get(); //lấy phim thuộc danh mục(VD: Phim Bộ, Phim Lẻ,...)
        //--------------------------------------------------------Phim hot
        $phimhot = Movie::where('phim_hot', 0)->where('status', 0)->orderBy('updated_at', 'DESC')->get();

        return view('client.page.home', compact('country', 'category', 'genre', 'category_home', 'phimhot'));
    }

    public function category($slug)
    {
        $country = Country::orderBy('id', 'DESC')->where('status', 0)->get();
        $category = Category::orderBy('id', 'DESC')->where('status', 0)->get();
        $genre = Genre::orderBy('id', 'DESC')->where('status', 0)->get();
        //--------------------------------------------------------slug danh mục
        $cate_slug = Category::where('slug', $slug)->first();
        //lấy phim thuộc danh mục qua slug
        $movies_cate = Movie::where('category_id', $cate_slug->id)->orderBy('updated_at', 'DESC')->paginate(12);

        return view('client.page.category', compact('country', 'category', 'genre', 'cate_slug', 'movies_cate'));
    }

    public function genre($slug)
    {
        $country = Country::orderBy('id', 'DESC')->where('status', 0)->get();
        $category = Category::orderBy('id', 'DESC')->where('status', 0)->get();
        $genre = Genre::orderBy('id', 'DESC')->where('status', 0)->get();
        //--------------------------------------------------------slug thể loại
        $genre_slug = Genre::where('slug', $slug)->first();
        //lấy phim thuộc thể loại qua slug
        $movies_genre = Movie::where('genre_id', $genre_slug->id)->orderBy('updated_at', 'DESC')->paginate(12);

        return view('client.page.genre', compact('country', 'category', 'genre', 'genre_slug', 'movies_genre'));
    }



    public function country($slug)
    {
        $country = Country::orderBy('id', 'DESC')->get();
        $category = Category::orderBy('id', 'DESC')->get();
        $genre = Genre::orderBy('id', 'DESC')->get();
        //--------------------------------------------------------slug quốc gia
        $country_slug = Country::where('slug', $slug)->first();
        //lấy phim thuộc quốc gia qua slug
        $movies_country = Movie::where('country_id', $country_slug->id)->orderBy('updated_at', 'DESC')->paginate(12);

        return view('client.page.country', compact('country', 'category', 'genre', 'country_slug', 'movies_country'));
    }



    public function movie($slug)
    {
        $country = Country::orderBy('id', 'DESC')->where('status', 0)->get();
        $category = Category::orderBy('id', 'DESC')->where('status', 0)->get();
        $genre = Genre::orderBy('id', 'DESC')->where('status', 0)->get();
        //--------------------------------------------------------lấy phim
        $movie = Movie::with('category', 'genre', 'country')->where('slug', $slug)->where('status', 0)->first();
        //lấy phim liên quan
        $related_movies = Movie::with('category', 'genre', 'country') // Eager load các quan hệ để tránh truy vấn N+1
            ->where('category_id', $movie->category->id) // Lọc các phim có cùng danh mục (category) với phim hiện tại
            // ->where('country_id', $movie->country->id)   // Lọc tiếp các phim cùng quốc gia với phim hiện tại
            // ->whereHas('genre', function ($query) use ($movie) {
            //     // Lọc các phim có ít nhất 1 thể loại (genre) giống với phim hiện tại
            //     $query->whereIn('id', $movie->genre->pluck('id'));
            // })
            ->whereNotIn('slug', [$slug]) // Loại trừ phim hiện tại khỏi danh sách (dựa vào slug)
            ->inRandomOrder() // Random kết quả (sắp xếp ngẫu nhiên, tương đương với orderBy(DB::raw('RAND()')))
            ->take(8) // Giới hạn số lượng kết quả trả về, ví dụ: lấy 8 phim liên quan
            ->get(); // Thực thi truy vấn và lấy kết quả
        $episode_tapdau = Episode::with('movie')->where('movie_id', $movie->id)->orderBy('episode', 'ASC')->first(); //lấy tập đầu tiên của phim

        $episode_list = Episode::with('movie')->where('movie_id', $movie->id)->get();
        $episode_count = $episode_list->count();

        return view('client.page.movie', compact('country', 'category', 'genre', 'movie', 'related_movies', 'episode_tapdau', 'episode_count'));
    }

    public function watch($slug)
    {
        if (isset($_GET['episode'])) {
            $tapphim = $_GET['episode'];
        } else {
            $tapphim = 1;
        }
        $tapphim = substr($tapphim, 0, 8); //cắt chuỗi tập phim để lấy số tập phim


        $country = Country::orderBy('id', 'DESC')->where('status', 0)->get();
        $category = Category::orderBy('id', 'DESC')->where('status', 0)->get();
        $genre = Genre::orderBy('id', 'DESC')->where('status', 0)->get();
        //--------------------------------------------------------lấy phim
        $movie = Movie::with('category', 'genre', 'country', 'episode')->where('slug', $slug)->where('status', 0)->first();

        $episode = Episode::where('movie_id', $movie->id)->where('episode', $tapphim)->first();


        //return response()->json($movie);
        return view('client.page.watch', compact('country', 'category', 'genre', 'movie', 'episode', 'tapphim'));
    }

    public function episode()
    {

        return view('client.page.episode');
    }


    public function search(Request $request)
    {
        $search = $request->query('s'); // Lấy giá trị từ input name="s"

        if ($search) {
            $country = Country::orderBy('id', 'DESC')->where('status', 0)->get();
            $category = Category::orderBy('id', 'DESC')->where('status', 0)->get();
            $genre = Genre::orderBy('id', 'DESC')->where('status', 0)->get();

            $movies_cate = Movie::where('title', 'LIKE', '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->paginate(12);

            return view('client.page.search', compact('search', 'country', 'category', 'genre', 'movies_cate'));
        }

        return redirect()->to('/'); // Trường hợp không có từ khóa thì redirect về trang chủ
    }
}
