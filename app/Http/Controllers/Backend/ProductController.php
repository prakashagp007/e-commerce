<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;


class ProductController extends Controller
{


   public function dashboard()
{
    $data = Product::with('category')->get();
    $categories = Category::all();
    return view('dashboard.dashboard', compact('data', 'categories'));
}

public function create()
{
    $categories = Category::all();
    return view('db_includes.product_create', compact('categories'));
}

public function singleproduct($slug)
{
    $product = Product::where('slug', $slug)->firstOrFail();

return view('frontend.product_page.single_product', compact('product'));
//  return route('product_single',compact('product'))
}

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('db_includes.product_view', compact('product'));
    }




    public function store(Request $request)
    {

        $request->validate([

            'name' => 'required',
            'price' => 'required',
            'qty' => 'required',
            'image' => 'required|image'
        ]);

        $imageName = null;

        if($request->hasFile('image'))
        {

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/products'),$imageName);
        }

        Product::create([

            'name' => $request->name,

            'slug' => Str::slug($request->name),

            'category_id' => 'required|exists:categories,id',

            'price' => $request->price,

            'qty' => $request->qty,

            'description' => $request->description,

            'image' => $imageName,

            'status' => $request->status ?? 1
        ]);

        return redirect()->back()
        ->with('success','Product Added Successfully');
    }

public function edit($id)
{
    $product = Product::findOrFail($id);
    $categories = Category::all();
    return view('db_includes.product_edit', compact('product', 'categories'));
}

public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'name'  => 'required',
        'price' => 'required',
        'qty'   => 'required'
    ]);

    $imageName = $product->image;

    if ($request->hasFile('image')) {

        if ($product->image &&
            file_exists(public_path('uploads/products/'.$product->image))) {

            unlink(public_path('uploads/products/'.$product->image));
        }

        $image = $request->file('image');

        $imageName = time().'.'.$image->getClientOriginalExtension();

        $image->move(public_path('uploads/products'), $imageName);
    }

    $product->update([

        'name' => $request->name,

        'slug' => \Illuminate\Support\Str::slug($request->name),

        'category_id' => $request->category_id,

        'price' => $request->price,

        'qty' => $request->qty,

        'description' => $request->description,

        'image' => $imageName,

        'status' => $request->status

    ]);

    return redirect()->route('dashboard')->with('success', 'Product updated Successfully.');

}

        public function delete($id)
    {
        $product = Product::findOrFail($id);

        $product = Product::findOrFail($id);

    // Delete image
    if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
        unlink(public_path('uploads/products/' . $product->image));
    }

    // Delete record
    $product->delete();

    return redirect()->back()->with('success', 'Product Deleted Successfully.');
    }


    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Stock filter
        if ($request->filled('stock')) {

            if ($request->stock === 'in_stock') {
                $query->where('status', 1);
            }

            if ($request->stock === 'out_stock') {
                $query->where('status', 0);
            }
        }

        // Minimum price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // Maximum price
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sorting
        switch ($request->sort) {

            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'name_az':
                $query->orderBy('name', 'asc');
                break;

            case 'name_za':
                $query->orderBy('name', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        // Pagination
        $products = $query
            ->paginate(9)
            ->withQueryString();

        // Categories
        $categories = Category::orderBy('name', 'asc')->get();

        return view('frontend.product_page.index', compact(
            'products',
            'categories'
        ));
    }


}
