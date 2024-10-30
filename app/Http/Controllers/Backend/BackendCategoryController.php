<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category\Category;
use Illuminate\Http\Request;

class BackendCategoryController extends Controller
{

    public function __construct()
    {
        $this->middleware('can:categories-create', ['only' => ['create','store']]);
        $this->middleware('can:categories-read',   ['only' => ['index']]);
        $this->middleware('can:categories-update',   ['only' => ['edit','update']]);
        $this->middleware('can:categories-delete',   ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $categories =  Category::with('translations')->where(function ($q) use ($request) {
            if ($request->id != null)
                $q->where('id', $request->id);
            if ($request->q != null) {
                $q->whereHas('translations', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->q . '%');
                });
            }
        })->orderBy('id', 'DESC')->paginate();


        return view('admin.categories.index',compact('categories'));
    }


    public function create()
    {
        $locales=config('translatable.locales');
        return view('admin.categories.create',compact('locales'));
    }


    public function store(CategoryRequest $categoryRequest,Category $category)
    {
      $data=$categoryRequest->validated();
      $category->fill($data)->save();

        toastr()->success( __('utils/toastr.successful_process_message'));
        return redirect()->route('admin.categories.index');
    }



    public function edit(Category $category)
    {
        $locales=config('translatable.locales');
        return view('admin.categories.edit',compact('category','locales'));
    }


    public function update(CategoryRequest $categoryRequest, Category $category)
    {
        $data=$categoryRequest->validated();
        $category->fill($data)->save();

        toastr()->success( __('utils/toastr.successful_process_message'));
        return redirect()->route('admin.categories.index');
    }

    public function changeStatus(Request $request)
    {
        $category = Category::where('id', $request->id)->first();
        $category->update(['status' => !$category->status]);
        return 1;
    }
    public function destroy(Category $category)
    {
        $category->delete();

        toastr()->success( __('utils/toastr.successful_process_message'));
        return redirect()->route('admin.categories.index');
    }
}
