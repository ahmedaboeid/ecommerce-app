<?php
namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller{

    public function index(){
        return view('front.contact');
    }

    public function SendMessage(Request $request){
        $data=$request->validate([
            "name"=>["required","min:3"],
            "email"=>["required","email"],
            "message"=>["required","string","max:500"]
        ]);
        
        $mesaage = new Message();
        $mesaage->name = $data['name'];
        $mesaage->email = $data['email'];
        $mesaage->message = $data['message'];
        $mesaage->save();
        return back()->with("success","data inserted successfly");
        // dd($mesaage);

        // $data=$request->all();
        // echo $data['name'];
        // dd($data);
    }
}