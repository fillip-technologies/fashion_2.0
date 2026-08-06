<?php

namespace App\Http\Controllers\User;

use App\Events\QueryEmailEvent;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\OrderQuerie;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function customerQuery(Request $request){
        $request->validate([
            'title'=>'required',
            'firstname'=>'required|string',
            'lastname'=>'required|string',
            'email'=>'required|email',
            'phone'=>'required|numeric',
            'query_type'=>'required|string',
            'message'=>'required|string'
        ]);

          $data = Contact::create($request->all());
          $send = QueryEmailEvent::dispatch($data);
         if($send){
            return back()->with('success','Thanks for you connect with me !');
         }else{
            return back()->with('error','Something went wrong');
         }


    }

    public function queryList(){
        $users = Contact::latest()->get();
        $orderQueries = $this->orderQueryList();
        return view('admin.listings.contact', compact('users', 'orderQueries'));
    }

    public function orderQueryList(){
        $orderQueries = OrderQuerie::with(['user','order'])->latest()->get();
        return $orderQueries;
    }
}
