<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
// use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

use function PHPUnit\Framework\fileExists;
class ProductController extends Controller
{
    //
     public function createPage()
    {

        $categories  = Category::get();
        return view('admin.product.create', compact(['categories']));
    }

    public function create(Request $request)
    {
        $this->checkValidation($request, 'create');
        $data = $this->getData($request);
        if ($request->hasFile('image')) {
            $filename = uniqid() . "_" . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path() . "/productImage/", $filename);
            $data['image'] = $filename;
        }
        // dd($data);
        Product::create($data);

        Alert::success('Success Title', 'Product Created Successfully');
        return back();
    }

    public function list($action = "default")
    {
        $products = Product::select(
            'products.id',
            'products.name',
            'products.price',
            'products.description',
            'products.stock',
            'products.created_at',
            'products.image',
            'products.category_id',
            'categories.name as cname'
        )
            ->leftJoin('categories', 'categories.id', 'products.category_id')->when($action == 'lowAmt', function ($query) {
                $query->where('stock', "<=", 3);
            })->when(request('searchKey'), function ($query) {
                $query->orWhereAny([
                    'products.name',
                    'products.price',
                    'categories.name'

                ], 'like', '%' . request('searchKey') . '%');
            })->orderBy('created_at',  'desc')->get();

        // dd($products->toArray());

        //category_id
        $categories =  Category::get();
        // dd($action);
        // if ($action == "lowAmt") {
        //     $products = Product::where('stock', '<=', 3)->orderBy('created_at', 'desc')->get();
        // } else {
        //     $products = Product::orderBy('created_at',  'desc')->get();
        // }
        return view('admin.product.list', compact(['products', 'categories']));
    }


    public function editPage($id)
    {
        $categories = Category::get();
        $product = Product::where('id', $id)->first();
        // dd($product->toArray());
        return view('admin.product.editPage', compact(['categories', 'product']));
    }

    public function edit(Request $request)
    {
        // dd($request->toArray());
        //           "id" => "4"
        //   "name" => "adasdaa"
        //   "categoryId" => "2"
        //   "price" => "12121212"
        //   "stock" => "20"
        //   "description" => "121212"
        $this->checkValidation($request, "edit");
        $data = $this->getData($request);
        if ($request->hasFile('image')) {
            $oldImageName = $request->productImage;

            if (fileExists(public_path('productImage/' . $oldImageName))) {
                unlink(public_path('productImage/' . $oldImageName));
            }

            $filename = uniqid() . "_" . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path() . "/productImage/", $filename);
            $data['image'] = $filename;
        } else {
            $data['image'] = $request->productImage;
        }
        // dd($data);
        Product::where("id", $request->id)->update($data);
        // dd('success');
        Alert::success('Success Title', 'Product Updated Successfully');

        return to_route('admin#product#list');
    }

    public function delete($id)
    {
        Product::where('id', $id)->delete();
        Alert::success('Success Title', 'Product Deleted Successfully');

        return back();
    }

    public function details($id)
    {
        $product = Product::findOrFail($id); // Fetch product by id or throw 404
        return view('admin.product.details', compact('product'));
    }
    private  function getData($request)
    {
        return
            [
                "name" => $request->name,
                "price" => $request->price,
                "category_id" => $request->categoryId,
                "description" => $request->description,

                "stock" => $request->stock,

            ];
    }
    private function checkValidation($request, $action)
    {
        $rules = [

            'name' => "required|min:3|max:50|unique:products,name," . $request->id,
            'categoryId' => "required",
            'price' => "required|numeric|min:2",
            'stock' => "required|numeric|min:2",
            'description' => "required|min:3|max:50",
        ];
        $rules['image'] =  $action == "create" ?  "required" : '';
        $messsage = [];
        $request->validate($rules, $messsage);
    }
}
