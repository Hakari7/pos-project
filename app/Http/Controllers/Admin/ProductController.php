<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    public function createPage(){
        $categories = Category::select('id','name')->get();
        return view('admin.product.create',compact('categories'));
    }

    public function create(Request $request){
        $this->checkValidate($request,'create');
        $data = $this->getData($request);

        if($request->hasFile('image')){
            $file = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path().'/productImage/',$file);
            $data['image'] = $file;
        }

        Product::create($data);
        return back();

    }

    public function getData($request){
        return[
            'name'=> $request->name,
            'price'=> $request->price,
            'description'=> $request->description,
            'category_id'=> $request->categoryId,
            'stock'=> $request->stock,


        ];
    }

    private function checkValidate($request,$action){
        $key=[
            'name' =>'required|unique:products,name,'.$request->id,
            'price'=> 'required',
            'description' =>'required',
            'categoryId' => 'required',
            'stock' =>'required',
            'image' =>'file|mimes:png,jpg,jpeg'
        ];
        $message = [
            'name.required' =>'Enter Information!',
            'price.required' =>'Enter Information!',
            'description.required' =>'Enter Information!',
            'categoryId.required' =>'Enter Information!',
            'stock.required' =>'Enter Information!'
        ];

        $request->validate($key,$message);

    }

    //product list

    public function list($action= 'default'){
        $products = Product::select('products.*','categories.name as category_name')
                    ->leftjoin('categories','products.category_id','categories.id')
                    ->when ($action == 'lowAmt',function($query){
                        $query->where('products.stock','<=',5);
                    })
                    ->when (request('searchKey'),function($query){
                        $query->whereAny(['products.name','products.price','categories.name'],'like','%'.request('searchKey').'%');
                    })
                    ->orderBy('products.created_at','desc')
                    ->get();
        return view('admin.product.list',compact('products'));
    }

    //product delete

    public function delete($id){
        $photo = Product::select('image')->where('id',$id)->first();
        if(file_exists(public_path('/productImage/' . $photo->image))){
            unlink(public_path('/productImage/' . $photo->image));
        }
        Product::where('id',$id)->delete();

        return back();
    }

    //product Edit

    public function edit($id){
        $categories=Category::get();
        $products=Product::where('id',$id)->first();

        return view('admin.product.update',compact('products','categories'));
    }

    //product update

    public function update(Request $request){

        $this->checkValidate($request,'update');
        $data = $this->getData($request);

        if($request->hasFile('image')){
            $oldimage = $request->oldImg;
        if(file_exists(public_path('productImage/'.$oldimage)))
        {
            unlink(public_path('productImage/'.$oldimage));

            $file = uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path().'/productImage/',$file);
            $data['image'] = $file;
        }
        }
        else{
            $data['image'] = $request->oldImg;
        }
        Product::where('id',$request->id)->update($data);
        return to_route('product#list');
    }
}


