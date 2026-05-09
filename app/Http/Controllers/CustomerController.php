<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * MASTER CUSTOMERS
     */

    public function masterCustomers(Request $request)
    {
        $page = $request->get('page', 1);

        $response = Http::get('https://randomuser.me/api/', [
            'results' => 10,
            'page' => $page
        ]);

        $raw = $response->json()['results'];

        /**
         * MANIPULASI DATA
         */
        $customers = collect($raw)->map(function ($user) {

            return [
                'name' => $user['name']['first'] . ' ' . $user['name']['last'],
                'email' => $user['email'],
                'uuid' => $user['login']['uuid'],
                'username' => $user['login']['username'],
                'password' => $user['login']['password'],
                'phone' => $user['phone'],
                'cell' => $user['cell'],
                'picture' => $user['picture']['medium'],
            ];
        });

        return view('master-customers', compact('customers', 'page'));
    }

    public function index()
    {
        /**
         * GET RANDOM USER
         */
        $response = Http::get(
            'https://randomuser.me/api?results=10&page=1'
        );

        /**
         * CONVERT JSON
         */
        $customers = $response->json()['results'];

        /**
         * RETURN VIEW
         */
        return view(
            'master-customers',
            compact('customers')
        );
    }
}
