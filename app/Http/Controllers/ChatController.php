<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

use App\Models\Agent;
use App\Models\ChatSession;
use App\Models\ChatMessage;

class ChatController extends Controller
{
    /**
     * REGISTER PAGE
     */
    public function registerPage()
    {
        return view('register-chat');
    }

    /**
     * REGISTER CHAT
     */
    public function registerChat(Request $request)
    {
        /**
         * VALIDATION
         */
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'password' => 'required|min:6',
            'captcha' => 'required'
        ]);

        /**
         * CAPTCHA CHECK
         */
        if ($request->captcha != session('captcha')) {

            return back()->with([
                'error' => 'Captcha invalid'
            ]);
        }

        /**
         * SAVE SESSION
         */
        $chat = ChatSession::create([

            'name' => $request->name,

            'email' => $request->email,

            'phone' => $request->phone,

            'status' => 'waiting'
        ]);

        /**
         * CREATE AGENT ACCOUNT
         */
        Agent::firstOrCreate(

            [
                'email' => $request->email
            ],

            [
                'name' => $request->name,

                'password' => Hash::make(
                    $request->password
                ),

                'status' => 'offline'
            ]
        );

        /**
         * REDIRECT QUEUE
         */
        return redirect('/queue/' . $chat->id);
    }

    /**
     * GENERATE CAPTCHA
     */
    public function generateCaptcha()
    {
        $captcha = strtoupper(
            Str::random(6)
        );

        session([
            'captcha' => $captcha
        ]);

        return response()->json([
            'captcha' => $captcha
        ]);
    }

    /**
     * QUEUE PAGE
     */
    public function queue($id)
    {
        /**
         * GET SESSION
         */
        $session = \App\Models\ChatSession::find($id);

        /**
         * CHECK SESSION
         */
        if (!$session) {

            return redirect('/')
                ->with('error', 'Session not found');
        }

        /**
         * RETURN VIEW
         */
        return view('queue', compact('session'));
    }

    /**
     * LIVECHAT PAGE
     */
    public function livechat($id)
    {
        /**
         * GET SESSION
         */
        $session = ChatSession::find($id);

        /**
         * CHECK SESSION
         */
        if (!$session) {

            return redirect('/')
                ->with('error', 'Session not found');
        }

        /**
         * UPDATE STATUS
         */
        $session->update([

            'status' => 'active'
        ]);

        /**
         * GET MESSAGES
         */
        $messages = ChatMessage::where(
            'chat_session_id',
            $id
        )->get();

        /**
         * RETURN VIEW
         */
        return view(
            'livechat',
            compact(
                'session',
                'messages'
            )
        );
    }

    /**
     * WORKSPACE
     */
    public function workspace()
    {
        $sessions = ChatSession::latest()->get();

        return view(
            'workspace',
            compact('sessions')
        );
    }

    public function agentChat($id)
    {
        $session = ChatSession::find($id);

        return view(
            'agent-chat',
            compact('session')
        );
    }
}
