<?php

namespace App\Http\Controllers;

use App\Http\Filters\UserFilter;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Category\Category;
use App\Models\Contact;
use App\Models\Country\Country;
use App\Models\Creator;
use App\Models\Gallery\Gallery;
use App\Models\Page;
use App\Models\Service\Service;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;


class FrontController extends Controller
{

    public function index(Request $request)
    {

        $creators = Creator::whereHas('user', function ($query) use ($request) {
            if (!empty($request->q)) {
                $query->where('name', 'LIKE', '%' . $request->q . '%');
            }else{
                $query->where('blocked',false)->where('type','creator');
            }
        })->where('step','3')->get();

        $services=Service::with('translations')->where('is_active',true)->get();

        $galleries=Gallery::where('is_active',true)->get();
        $categories=Category::with('translations')->where('status',true)->get();
        $countries=Country::with('translations')->wherehas('cities')->get();
        return view('front.index',compact('services','creators','galleries','categories','countries'));
    }


    public function static_page($slug)
    {
        $page=Page::where('slug',$slug)->where('home',true)->first();
        return view('front.privacy_policy',compact('page'));
    }



    public function searchCreator(Request $request)
    {

        $creators=User::filter()->get();

        dd($creators);
        return view('creators.index', compact('creators'));
    }




    public function fetchCategoryData(Request $request)
    {
        $categoryId = $request->get('category_id');

        // Fetch items that belong to the selected category
        if ($categoryId) {
            $galleries = Gallery::whereJsonContains('categories', $categoryId)->where('is_active',true)->get();
        }else{
            $galleries = Gallery::where('is_active',true)->get();

        }
        return response()->json($galleries->map(function ($gallery) {
            return [
                'mediaUrl' => $gallery->getFirstMediaUrl('galleries'),
            ];
        }));
    }










    public function comment_post(Request $request)
    {
        if(auth()->check()){
            $request->validate([
                "content"=>"required|min:3|max:10000",
            ]);
            ArticleComment::create([
                'user_id'=>auth()->user()->id,
                'article_id'=>$request->article_id,
//                'content'=>$request->content,
            ]);
        }else{
            $request->validate([
                'adder_name'=>"nullable|min:3|max:190",
                'adder_email'=>"nullable|email",
                "content"=>"required|min:3|max:10000",
            ]);
            ArticleComment::create([
                'article_id'=>$request->article_id,
                'adder_name'=>$request->adder_name,
                'adder_email'=>$request->adder_email,
//                'content'=>$request->content,
            ]);
        }
        toastr()->success("تم اضافة تعليقك بنجاح وسيظهر للعامة بعد المراجعة");
        return redirect()->back();
    }

    public function contact_post(Request $request)
    {
        $request->validate([
            'name'=>"required|min:3|max:190",
            'email'=>"nullable|email",
            "phone"=>"required|numeric",
            "message"=>"required|min:3|max:10000",
        ]);
        //if(\MainHelper::recaptcha($request->recaptcha)<0.8)abort(401);
        Contact::create([
            'user_id'=>auth()->check()?auth()->id():NULL,
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'message'=>/*"قادم من : ".urldecode(url()->previous())."\n\nالرسالة : ".*/$request->message
        ]);

        toastr()->success('تم استلام رسالتك بنجاح وسنتواصل معك في أقرب وقت');
        return redirect()->back();
    }
    public function category(Request $request,Category $category){
        $articles = Article::where(function($q)use($request,$category){
            if($request->user_id!=null)
                $q->where('user_id',$request->user_id);

            $q->whereHas('categories',function($q)use($request,$category){
                $q->where('category_id',$category->id);
            });
        })->with(['categories','tags'])->withCount(['comments'=>function($q){$q->where('reviewed',1);}])->orderBy('id','DESC')->paginate();
        return view('front.pages.blog',compact('articles','category'));
    }
    public function tag(Request $request,Tag $tag){

        $articles = Article::where(function($q)use($request,$tag){
            if($request->user_id!=null)
                $q->where('user_id',$request->user_id);

            $q->whereHas('tags',function($q)use($request,$tag){
                $q->where('tag_id',$tag->id);
            });
        })->with(['categories','tags'])->withCount(['comments'=>function($q){$q->where('reviewed',1);}])->orderBy('id','DESC')->paginate();

        return view('front.pages.blog',compact('articles','tag'));
    }
    public function article(Request $request,Article $article)
    {
        $article->load(['categories','comments'=>function($q){$q->where('reviewed',1);},'tags'])->loadCount(['comments'=>function($q){$q->where('reviewed',1);}]);
        $this->views_increase_article($article);
        return view('front.pages.article',compact('article'));
    }
    public function page(Request $request,Page $page)
    {

        $customView = 'front.pages.custom-pages.' . $page->slug;

        if(view()->exists($customView)) {
            // If the file exists, return custom page
            return view($customView,compact('page'));
        }

        return view('front.pages.page',compact('page'));
    }
    public function blog(Request $request)
    {
        $articles = Article::where(function($q)use($request){
            if($request->category_id!=null)
                $q->where('category_id',$request->category_id);
            if($request->user_id!=null)
                $q->where('user_id',$request->user_id);
        })->with(['categories','tags'])->withCount(['comments'=>function($q){$q->where('reviewed',1);}])->orderBy('id','DESC')->paginate();
        return view('front.pages.blog',compact('articles'));
    }
    public function views_increase_article(Article $article)
    {
        $data= [
            'ip'=>\UserSystemInfoHelper::get_ip(),
            'prev_link'=>\UserSystemInfoHelper::prev_url(),
            'agent_name'=>request()->header('User-Agent'),
            'browser'=>\UserSystemInfoHelper::get_browsers(),
            'device'=>\UserSystemInfoHelper::get_device(),
            'operating_system'=>\UserSystemInfoHelper::get_os()
        ];
        \App\Jobs\ItemSeenInsertJob::dispatch("\App\Models\Article",$article->id,$data);
    }
    public function builder(Request $request){
        return view('front.pages.builder');
    }

}

