<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Http\Resources\UserResource;
use App\Models\Product;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Stripe\Charge;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;
use Stripe\Stripe;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{
    public function register(Request $request)
    {

        $request->validate([
            "name" => "required|string",
            'email' => "required|email|string",
            'password' => 'required|string|confirmed'
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        return response()->json(['result' => $user, 'message' => 'User regstir']);
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (!$token = Auth::attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
        ]);
    }
    //
    public function getUsers(Request $request)
    {
        try {
            $perPage = $request->input('per_page', 10);
            $users = User::paginate($perPage);

            if ($users->isEmpty()) {
                return response()->json(['message' => 'No users found'], 404);
            }

            return response()->json($users, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }


    public function signout()
    {
        try {
            // Invalidate the token so it can no longer be used
            JWTAuth::invalidate(JWTAuth::getToken());

            return response()->json([
                'message' => 'Successfully signed out'
            ]);
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json([
                'error' => 'Failed to sign out, token might be invalid'
            ], 500);
        }
    }
    public function AddProductUser($id)
    {
        $userid = Auth::user()->id;
        $user = User::find($userid);
        $product = Product::find($id);
        if (!$product)
            return response()->json([
                'error' => 'There are no product same id u send'
            ], 500);
        $user->products()->attach($id);
        return response()->json($user, 200);
    }
    public function getuser()
    {
        $userid = Auth::user()->id;
        $user = User::findOrFail($userid);
        return new UserResource($user);

        return response()->json($user, 200);
    }
    public function userorder()
    {
        $userid = Auth::user()->id;

        $user = User::with('products')->findOrFail($userid);
        return ProductResource::collection($user->products);
    }

    public function orderproduct(Request $request, $id)
    {
        $user = Auth::user();
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'the product not found'], 404);
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $charge = Charge::create([
                'amount' => $product->price * 100,
                'currency' => 'usd',
                'source' => 'tok_visa',
                'description' => "Test charge for product #{$product->id}",
            ]);


            if (!$user->products()->where('product_id', $product->id)->exists()) {
                $user->products()->attach($product->id, ['state' => 'salled']);
            } else {
                $user->products()->updateExistingPivot($product->id, ['state' => 'salled']);
            }

            return response()->json([
                'message' => 'successful',
                'charge_id' => $charge->id,
                'amount' => $charge->amount,
                'status' => $charge->status,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
