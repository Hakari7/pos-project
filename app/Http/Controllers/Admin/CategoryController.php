<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use GuzzleHttp\Psr7\Response;
use Illuminate\Cache\Events\RetrievingKey;

class CategoryController extends Controller
{
    //direct category list

    public function list(){
        $categories= Category::orderby('created_at','desc')->paginate(5);
        return view('admin.category.list',compact('categories'));

    }

    public function create(Request $request){
        $this->checkValidate($request);
        Category::create([
            'name' => $request->categoryName
        ]);

        return back();
    }

    public function checkValidate($request){
        $request->validate(
            [
                'categoryName' => 'required|min:2|max:30|unique:categories,name,'.$request->id
            ],
            [
                'categoryName.required' => 'Need Category Name!'
            ]
            );
    }

    public function delete($id){
        Category::where('id',$id)->delete();
        return back();
    }

    public function edit($id,Request $request){
        $category = Category::where('id',$id)->first();
        return view('admin.category.edit',compact('category'));
    }

    public function update($id,Request $request){

        $request['id'] = $id;
        $this->checkValidate($request);
        Category::where('id',$id)->update([
            'name' => $request->categoryName
        ]);

        return to_route('category#list');
    }
}
