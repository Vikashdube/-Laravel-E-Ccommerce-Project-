<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function addCategory(){
        return view('admin.addcategory');
    }

    public function postAddCategory(Request $request){
        $category = new Category();
        $category->category = $request->category;
        $category->save();

        return redirect()->back()->with('category_message','Category added successfully');

    }


    public function viewCategory(){

        $categories = Category::all();
        return view('admin.viewcategory',compact('categories'));

    }


    //---------------------

    public function deleteCategory($id){
         $category = Category::findOrFail($id);

         $category->delete();
         return redirect()->back()->with('deletecategory_message','Deleted Successfully');
         
    }

    //---------------------

    public function updateCategory($id){
             
        $category = Category::findOrFail($id);
        return view('admin.updatecategory',compact('category'));
    }

    public function postUpdateCategory(Request $request,$id){
         $category = Category::findOrFail($id);

         $category->category = $request->category;
         $category->save();

         return redirect()->back()->with('category_updated_message','Updated Successfully');
    }


    //------------product

    public function addProduct(){
        $categories = Category::all();
        return view('admin.addproduct', compact('categories') );
    }

    public function postAddProduct(Request $request){
          $product = new Product();

          $product->product_title=$request->product_title;
          $product->product_desription=$request->product_description;
          $product->product_quantity=$request->product_quantity;
          $product->product_prices=$request->product_price;

        //   $product->product_image=$request->product_image;

        $image = $request->product_image;

        if($image){
            $imagename = time().'.'.$image->getClientOriginalExtension();

            $product->product_image = $imagename;
        }
        

          $product->product_category=$request->product_category;
          $product->save();

          if($image && $product->save()){
            $request->product_image->move('products',$imagename);
          }

          return redirect()->back()->with('product_message','product added successfully');

    }

    //----------view---------Product--

    public function viewProduct(){
       $products= Product::paginate(2);
       return view('admin.viewproduct',compact('products'));
    }

    //----------delete-----

    public function deleteProduct($id){
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('deleteproduct_message','product deleted');
    }

    public function updateProduct($id){
        $product = Product::findOrFail($id);
        $category = Category::all();
        return view('admin.updateproduct',compact('product','categories'));

    }

}
