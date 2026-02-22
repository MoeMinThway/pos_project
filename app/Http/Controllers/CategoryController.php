<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    //
    public function list()
    {
        $categories = Category::orderBy('created_at', 'desc')->paginate(5);
        return view('admin.category.list', compact(['categories']));
    }
    public function create(Request $request)
    {
        $this->checkValidation($request);

        Category::create([
            'name' => $request->categoryName
        ]);

        Alert::success('Success Title', 'Category Created Successfully');
        return back();
    }
    public function delete($id)
    {
        Category::where('id', $id)->delete();
        return back();
    }
    public function editPage($id)
    {
        $category = Category::where('id', $id)->first();
        $categories = Category::orderBy('created_at', 'desc')->paginate(5);

        return view('admin.category.edit', compact(['categories', 'category']));
    }
    public function edit(Request $request, $id)
    {

        $request['id'] = $id;
        $this->checkValidation($request);

        Category::where('id',$id)->update([
            "name"=>$request->categoryName,
        ]);
        Alert::success('Success Title', 'Category Updated Successfully');
        return back();
    }

    private function checkValidation($request)
    {
        $request->validate([
            "categoryName" => 'required|min:2|max:30|unique:categories,name,' . $request->id
        ], [
            'categoryName.required' => "Category Name is need"
        ]);
    }
}
