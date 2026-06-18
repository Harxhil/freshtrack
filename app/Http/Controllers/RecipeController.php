<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class RecipeController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | Get items expiring soon (1–7 days)
        |--------------------------------------------------------------------------
        */
        $items = Item::where('user_id', auth()->id())
            ->whereDate('expiry_date', '>', $today)
            ->whereDate('expiry_date', '<=', $today->copy()->addDays(7))
            ->pluck('name')   // IMPORTANT
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | If no expiring items → show empty page
        |--------------------------------------------------------------------------
        */
        if (empty($items)) {
            return view('recipes.index', [
                'recipes' => [],
                'ingredients' => []
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Call Recipe API
        |--------------------------------------------------------------------------
        */
        $response = Http::get(
            'https://api.spoonacular.com/recipes/findByIngredients',
            [
                'ingredients' => implode(',', $items),
                'number' => 9,
                'apiKey' => config('services.spoonacular.key')
            ]
        );

        $recipes = $response->json();

        return view('recipes.index', [
            'recipes' => $recipes,
            'ingredients' => $items
        ]);
    }
}
