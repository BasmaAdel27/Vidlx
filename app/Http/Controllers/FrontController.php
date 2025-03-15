<?php

namespace App\Http\Controllers;

use App\Helpers\SettingsHelper;
use App\Http\Filters\UserFilter;
use App\Http\Requests\Site\UserRegisterRequest;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Category\Category;
use App\Models\Contact;
use App\Models\Country\Country;
use App\Models\Creator;
use App\Models\Faq;
use App\Models\Favorite;
use App\Models\Gallery\Gallery;
use App\Models\Page;
use App\Models\Service\Service;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class FrontController extends Controller
{

    public function index(Request $request)
    {

        $creators = Creator::whereHas('user', function ($query) use ($request) {
            $query->where('blocked', false)->where('type', 'creator');
        })->where('step', '3')->inRandomOrder()->limit(10)->get();
        $services = Service::with('translations')->where('is_active', true)->get();
        $galleries = Gallery::where('is_active', true)->get();
        $categories = Category::with('translations')->where('status', true)->get();
        $mainCats = Category::where('status', true)->get();
        $countries = Country::with('translations')->wherehas('cities')->get();
        $staticPages = Page::where('home', true)->get();
        $settings = (new SettingsHelper())->getAllSettings();
        return view('front.index', compact('settings', 'services', 'staticPages', 'creators', 'galleries', 'categories', 'countries', 'mainCats'));
    }


    public function static_page($slug)
    {
        $page = Page::where('slug', $slug)->where('home', true)->first();
        return view('front.privacy_policy', compact('page'));
    }


    public function searchCreator(Request $request)
    {
        $creators = User::where('blocked', false)->where('type', 'creator')
            ->wherehas('roles', function ($q) {
                $q->where('name', 'creator');
            })->wherehas('creator', function ($q) {
                $q->where('step', 3);
            })
            ->filter()->paginate(15);
        $categories = Category::with('translations')->where('status', true)->get();
        $countries = Country::with('translations')->wherehas('cities')->get();

        return view('front.search_result', compact('creators', 'categories', 'countries'));
    }

    public function showProfile($id)
    {
        $user = User::find($id);
        return view('front.edit_profile', compact('user'));
    }

    public function editProfile(Request $request)
    {

        $user = User::find(auth()->id());
        $max_price = Setting::where('key', 'creator_max_price')->first() ?? 0;
        $min_price = Setting::where('key', 'creator_min_price')->first() ?? 0;
        $validator = Validator::make($request->all(), [
            'name' => "required|string|min:2",
            'phone' => "required|unique:users,phone," . $user->id,
            'email' => "required|unique:users,email," . $user->id,
            'avatar' => 'nullable|image|max:10000',
            'gender' => 'required',
            'birth_of_date' => 'required|date',

        ],
            [
                'name.required' => 'حقل الاسم مطلوب.',
                'name.string' => 'يجب أن يكون الاسم نصاً.',
                'name.min' => 'يجب أن يكون الاسم على الأقل 2 حرفاً.',
                'phone.required' => 'رقم الهاتف مطلوب.',
                'phone.unique' => 'رقم الهاتف مسجل مسبقاً.',
                'email.required' => 'عنوان البريد الإلكتروني مطلوب.',
                'email.unique' => 'عنوان البريد الإلكتروني مسجل مسبقاً.',
                'avatar.image' => 'يجب أن تكون الصورة الرمزية ملف صورة.',
                'avatar.max' => 'يجب أن لا يتجاوز حجم الصورة الرمزية 10 ميجابايت.',
                'gender.required' => 'يرجى اختيار الجنس.',
                'birth_of_data.required' => 'تاريخ الميلاد مطلوب.',
                'birth_of_data.date' => 'يجب أن يكون تاريخ الميلاد تاريخًا صالحًا.',
            ]);
        if ($user->hasRole('creator')) {
            $validator = Validator::make($request->all(), [
                'price' => "required|numeric|between:$min_price->value,$max_price->value",
            ],
                [
                    'price.required' => 'حقل السعر مطلوب.',
                    'price.numeric' => 'يجب ان يكون السعر رقما',
                    'price.between' => 'يجب ان يكون السعر بين ' . $min_price->value . ' و ' . $max_price->value
                ]);
        }
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $data = $validator->validated();
        $user->fill(Arr::except($data, ['avatar', 'price']))->save();

        if ($user->hasRole('creator')) {
            $creator = Creator::where('user_id', $user->id)->first();
            $creator->price = $data['price'];
            $creator->save();
        }

        if ($request->has('avatar')) {
            $user->clearMediaCollection('avatar');
            $image = $user->addMedia($request->file('avatar'))->toMediaCollection('avatar');
            $user->update(['avatar' => $image->id . '/' . $image->file_name]);
        }

        return redirect()->back()->with('password_changed', true);

    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => [
                'required',
                'string',
                'min:8', // Minimum length
                'regex:/[A-Z]/', // At least one uppercase letter
                'regex:/[a-z]/', // At least one lowercase letter
                'regex:/[0-9]/', // At least one digit
                'regex:/[@$!%*?&]/', // At least one special character
            ],
            'password_confirmation' => 'required|string|min:8|same:password', // Ensure this matches the password field
        ], [
            'password.required' => 'كلمة المرور مطلوبة',
            'password.string' => 'يجب أن تكون كلمة المرور نصًا',
            'password.min' => 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل',
            'password.regex' => 'يجب أن تحتوي كلمة المرور على حرف كبير، حرف صغير، رقم، ورمز خاص',
            'password_confirmation.required' => 'تأكيد كلمة المرور مطلوب',
            'password_confirmation.same' => 'تأكيد كلمة المرور غير متطابق',
        ]);

        if (!Hash::check($request->old_password, auth()->user()->password)) {
            return back()->withErrors(['old_password' => 'كلمة المرور القديمة غير صحيحة.']);
        }

        // Update password
        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('password_changed', true);
    }

    public function fetchCategoryData(Request $request)
    {
        $categoryId = $request->get('category_id');

        // Fetch items that belong to the selected category
        if ($categoryId) {
            $galleries = Gallery::whereJsonContains('categories', $categoryId)->where('is_active', true)->get();
        } else {
            $galleries = Gallery::where('is_active', true)->get();

        }
        return response()->json($galleries->map(function ($gallery) {
            return [
                'mediaUrl' => $gallery->getFirstMediaUrl('galleries'),
            ];
        }));
    }


    public function getNotifications()
    {
        $user = auth()->user();
        $notifications = $user->notifications()->latest()->paginate('10');
        $user->unreadNotifications->each->markAsRead();
        return view('front.notification', compact('notifications'));
    }

    public function toggleFavorite($creator_id)
    {
        $user = auth()->user();
        $favorite = Favorite::where('user_id', $user->id)->where('creator_id', $creator_id)->first();
        if ($favorite) {
            $favorite->delete();
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'creator_id' => $creator_id
            ]);
        }
        return redirect()->back()->with('success', 'تم التعديل بنجاح');
    }

    public function listFavorites()
    {
        $user = auth()->user();
        $favorites = Favorite::where('user_id', $user->id)->pluck('creator_id')->toArray();
        $creators = User::whereIn('id', $favorites)->paginate(10);
        $categories = Category::with('translations')->where('status', true)->get();
        $countries = Country::with('translations')->wherehas('cities')->get();
        return view('front.favorite', compact('creators', 'categories', 'countries'));
    }

    public function faqs()
    {
        $faqs = Faq::all();
        return view('front.faqs', compact('faqs'));
    }


//    public function comment_post(Request $request)
//    {
//        if(auth()->check()){
//            $request->validate([
//                "content"=>"required|min:3|max:10000",
//            ]);
//            ArticleComment::create([
//                'user_id'=>auth()->user()->id,
//                'article_id'=>$request->article_id,
////                'content'=>$request->content,
//            ]);
//        }else{
//            $request->validate([
//                'adder_name'=>"nullable|min:3|max:190",
//                'adder_email'=>"nullable|email",
//                "content"=>"required|min:3|max:10000",
//            ]);
//            ArticleComment::create([
//                'article_id'=>$request->article_id,
//                'adder_name'=>$request->adder_name,
//                'adder_email'=>$request->adder_email,
////                'content'=>$request->content,
//            ]);
//        }
//        toastr()->success("تم اضافة تعليقك بنجاح وسيظهر للعامة بعد المراجعة");
//        return redirect()->back();
//    }
//
//    public function contact_post(Request $request)
//    {
//        $request->validate([
//            'name'=>"required|min:3|max:190",
//            'email'=>"nullable|email",
//            "phone"=>"required|numeric",
//            "message"=>"required|min:3|max:10000",
//        ]);
//        //if(\MainHelper::recaptcha($request->recaptcha)<0.8)abort(401);
//        Contact::create([
//            'user_id'=>auth()->check()?auth()->id():NULL,
//            'name'=>$request->name,
//            'email'=>$request->email,
//            'phone'=>$request->phone,
//            'message'=>/*"قادم من : ".urldecode(url()->previous())."\n\nالرسالة : ".*/$request->message
//        ]);
//
//        toastr()->success('تم استلام رسالتك بنجاح وسنتواصل معك في أقرب وقت');
//        return redirect()->back();
//    }
//    public function category(Request $request,Category $category){
//        $articles = Article::where(function($q)use($request,$category){
//            if($request->user_id!=null)
//                $q->where('user_id',$request->user_id);
//
//            $q->whereHas('categories',function($q)use($request,$category){
//                $q->where('category_id',$category->id);
//            });
//        })->with(['categories','tags'])->withCount(['comments'=>function($q){$q->where('reviewed',1);}])->orderBy('id','DESC')->paginate();
//        return view('front.pages.blog',compact('articles','category'));
//    }
//    public function tag(Request $request,Tag $tag){
//
//        $articles = Article::where(function($q)use($request,$tag){
//            if($request->user_id!=null)
//                $q->where('user_id',$request->user_id);
//
//            $q->whereHas('tags',function($q)use($request,$tag){
//                $q->where('tag_id',$tag->id);
//            });
//        })->with(['categories','tags'])->withCount(['comments'=>function($q){$q->where('reviewed',1);}])->orderBy('id','DESC')->paginate();
//
//        return view('front.pages.blog',compact('articles','tag'));
//    }
//    public function article(Request $request,Article $article)
//    {
//        $article->load(['categories','comments'=>function($q){$q->where('reviewed',1);},'tags'])->loadCount(['comments'=>function($q){$q->where('reviewed',1);}]);
//        $this->views_increase_article($article);
//        return view('front.pages.article',compact('article'));
//    }
//    public function page(Request $request,Page $page)
//    {
//
//        $customView = 'front.pages.custom-pages.' . $page->slug;
//
//        if(view()->exists($customView)) {
//            // If the file exists, return custom page
//            return view($customView,compact('page'));
//        }
//
//        return view('front.pages.page',compact('page'));
//    }
//    public function blog(Request $request)
//    {
//        $articles = Article::where(function($q)use($request){
//            if($request->category_id!=null)
//                $q->where('category_id',$request->category_id);
//            if($request->user_id!=null)
//                $q->where('user_id',$request->user_id);
//        })->with(['categories','tags'])->withCount(['comments'=>function($q){$q->where('reviewed',1);}])->orderBy('id','DESC')->paginate();
//        return view('front.pages.blog',compact('articles'));
//    }
//    public function views_increase_article(Article $article)
//    {
//        $data= [
//            'ip'=>\UserSystemInfoHelper::get_ip(),
//            'prev_link'=>\UserSystemInfoHelper::prev_url(),
//            'agent_name'=>request()->header('User-Agent'),
//            'browser'=>\UserSystemInfoHelper::get_browsers(),
//            'device'=>\UserSystemInfoHelper::get_device(),
//            'operating_system'=>\UserSystemInfoHelper::get_os()
//        ];
//        \App\Jobs\ItemSeenInsertJob::dispatch("\App\Models\Article",$article->id,$data);
//    }
//    public function builder(Request $request){
//        return view('front.pages.builder');
//    }

}

