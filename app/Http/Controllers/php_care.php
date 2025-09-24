<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Models\booking_appoinment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
 


class php_care extends Controller
{


    public function welcome(){
        return view("welcome");
    }


    public function service(){
        return view("service");
    }

    public function price(){
        return view("price");
    }

    public function blog(){
        return view("blog");
    }
    public function detail(){
        return view("details");
    }

    public function search(){
        return view("search");
    }

    public function appointment(){
        return view("appointment");
    }

    public function contact(){
        return view("contact");
    }
public function register(){

    return view("register");
}

    public function about(){
        return view("about");
    }

    public function team(){
        return view("team");
    }
    
    public function testimonial(){
        return view("testimonial");
    }
    
    public function SignIn(){
        return view("SignIn");
    }
    public function SignUp(){
        return view("SignUp");
    }
       
        // dasboard routes 

        public function erroradmin(){
            return view("erroradmin");
        }
        public function blank(){
            return view("blank");
        }
        public function button(){
            return view("button");
        }
        public function chart(){
            return view("chart");
        }
        public function element(){
            return view("element");
        }
        public function form(){
            return view("form");
        }
        public function admin(){
            return view("admin");
        }
        public function table(){
            return view("table");
        }
        public function adminfetch(){
            $fetch=booking_appoinment::all();
            return view("fetch",compact('fetch'));
        }
        
        public function typography(){
            return view("typography");
        }
        public function widget(){
            return view("widget");
        }

                                               

    // sign in logic it display in the mysql in database 

    public function SignIn_logic(Request $request){
        $req= $request->validate([
          'email'  => 'required|email',
          'password' => "required|string",
        ]);

        $users = User::where('email' , $req['email'])->first();
        if($users && hash::check($req['password'], $users ->password)){
         Auth::login($users);
         return redirect('/')->with('success', 'You have successfully logged in!');
        }else{
         return redirect('error')->back();
    }
}

// sign in logic it display in the mysql in database 

public function appointment_logic(Request $request){
    $req= $request->validate([
      'Deparment'  => 'required|Deparment',
      'Select_doctor' => "required|Select_doctor",
      'Name'  => 'required|Name',
      'Email' => "required|Email",
      'Date' => 'required|Date',
      'Time' => "required|Time|",      
    ]);

   
}




    // sign up logic data straight go to mysql 
    public function SignUp_logic(Request $request){
        $users = new User;

        $users->name = $request->Username;
        $users->email = $request->email;
        $users->password = $request->password;

        $users->save();

        return redirect('/')->with('success', 'You have successfully signed up!');

        
    }    
        // all contact setup get by name so if user fill the form then as a admin we get informed that client sended data to us 
      
        public function create(Request $request){
           
           
            $users= new User();
            $users->name = $request->name; 
            $users->email = $request->email;
            $users-> subject = $request-> subject;
            $users->Message = $request->Message;
            $users->save();

            return redirect('/')->with('success', 'Your contact form sent! Thanks for you time');
             
            

        }
    //  Appointment form logic to post the appointment with auth mehtod and send the data further in admin panel 

        public function create2nd(Request $request){
 
            $users= new booking_appoinment();
            $users->department = $request->department;
            $users->doctor = $request->doctor;
            $users->name = $request->name;
            $users->email = $request->email;
            $users->Date = $request->date;
            $users->Time = $request->time;
            $users->save();

            return redirect('/')->with('success', 'Your appointment form sent! Thanks for you time');
             
        }
        // it goes straight to the admin panel and save compact aka send the data to admin from backside so we can see the further data there 

       public function contact_tablel(){

        $contact_forms = User ::all();
        return view("contact_tablel" , compact("contact_forms"));

       }
        
       public function signinup_table(){

        $users = User ::all();
        return view("signinup_table" , compact("users"));

       }

       public function appointment_table(){

        $appoinment_table = User ::all();
        return view("appointment_table" , compact("appoinment_table"));

       }

       public function deletemy($id){
        $users = User::find($id);
        $users->delete();
        
        return redirect('admin_index')->with('success', 'Your appointment form sent! Thanks for you time');
  }
  public function update($id){
    $users =User::find($id);
    return view("contact" , compact("users"));
}

public function edit($id, Request $request){
    $users = User::find($id);
    $users->name = $request->name;
    $users->email = $request->email;
    $users->service = $request->service;
    $users->subject = $request->subject;
    $users->Message = $request->Message;
    $users->update();
    $users = User::all();
       return view("admin_index"  ,compact('users'));
    
    }

    }
