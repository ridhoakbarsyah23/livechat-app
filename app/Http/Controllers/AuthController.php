<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agent;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * LOGIN PAGE
     */
    public function loginPage()
    {
        return view('login');
    }

    /**
     * LOGIN PROCESS
     */
    public function login(Request $request)
    {
        /**
         * VALIDATION
         */
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        /**
         * FIND AGENT
         */
        $agent = Agent::where(
            'email',
            $request->email
        )->first();

        /**
         * EMAIL CHECK
         */
        if (!$agent) {

            return back()->with([
                'error' => 'Email not registered'
            ]);
        }

        /**
         * PASSWORD CHECK
         */
        if (!Hash::check(
            $request->password,
            $agent->password
        )) {

            return back()->with([
                'error' => 'Wrong password'
            ]);
        }

        /**
         * UPDATE ONLINE
         */
        $agent->update([
            'status' => 'online'
        ]);

        /**
         * SAVE SESSION
         */
        Session::put('agent_id', $agent->id);

        Session::put('agent_name', $agent->name);

        Session::put('agent_email', $agent->email);

        /**
         * REDIRECT
         */
        return redirect('/workspace')->with([
            'success' => 'Login success'
        ]);
    }

    /**
     * LOGOUT
     */
    public function logout()
    {
        /**
         * CHECK SESSION
         */
        if (Session::has('agent_id')) {

            $agent = Agent::find(
                Session::get('agent_id')
            );

            if ($agent) {

                $agent->update([
                    'status' => 'offline'
                ]);
            }
        }

        /**
         * CLEAR SESSION
         */
        Session::flush();

        /**
         * REDIRECT
         */
        return redirect('/login');
    }
}