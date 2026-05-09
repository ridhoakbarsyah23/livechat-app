<?php

namespace App\Http\Controllers;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    private string $secretKey = 'Qw3rty09!@#';

    /**
     * GENERATE TOKEN
     */
    public function generateToken(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'date_request' => 'required'
        ]);

        /**
         * PAYLOAD
         */
        $payload = [
            'name' => $request->name,
            'exp' => time() + 3600
        ];

        /**
         * JWT
         */
        $jwt = JWT::encode(
            $payload,
            $this->secretKey,
            'HS256'
        );

        return response()->json([

            'name' => $request->name,

            'date_request' => $request->date_request,

            'token' => $jwt,

            'exp' => $payload['exp']
        ]);
    }

    /**
     * CUSTOMER ITEMS
     */
    public function customerItems(Request $request)
    {
        try {

            /**
             * TOKEN
             */
            $token = str_replace(

                'Bearer ',

                '',

                $request->header('Authorization')
            );

            /**
             * VERIFY
             */
            JWT::decode(
                $token,
                new Key(
                    $this->secretKey,
                    'HS256'
                )
            );

            /**
             * DISCOUNT
             */
            DB::statement(
                'SET @discount_price_1 = 0.02'
            );

            DB::statement(
                'SET @discount_price_2 = 0.035'
            );

            DB::statement(
                'SET @discount_price_3 = 0.05'
            );

            /**
             * QUERY
             */
            $data = DB::select("

                SELECT

                    users.name AS name_customers,

                    master_items.items,

                    IF(

                        master_items.estimate_price < 50000,

                        @discount_price_1,

                        IF(

                            master_items.estimate_price <= 1500000,

                            @discount_price_2,

                            @discount_price_3
                        )
                    ) AS discount,

                    (
                        master_items.estimate_price -

                        (
                            master_items.estimate_price *

                            IF(

                                master_items.estimate_price < 50000,

                                @discount_price_1,

                                IF(

                                    master_items.estimate_price <= 1500000,

                                    @discount_price_2,

                                    @discount_price_3
                                )
                            )
                        )
                    ) AS fix_price

                FROM users

                JOIN master_items
                ON users.id = master_items.id_name

                WHERE users.name = ?

            ", [

                $request->name_customers
            ]);

            return response()->json([
                'result' => $data
            ]);

        } catch (\Exception $e) {

            return response()->json([

                'message' => 'Token invalid',

                'error' => $e->getMessage()

            ], 401);
        }
    }
}