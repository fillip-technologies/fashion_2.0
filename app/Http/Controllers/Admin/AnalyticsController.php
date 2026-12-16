<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\User;
use App\Models\PageView;

class AnalyticsController extends Controller
{
    public function updateTimeSpend(Request $request){
        $validated = $request->validate([
            'view_id' => 'required|integer',
            'duration' => 'required|integer|min:1',
        ]);

        $view = PageView::find($validated['view_id']);
        if($view){
            $view->increment('time_spend_seconds', $validated['duration']);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Main Controller Action for Performance & Location Monitor
     */
    public function performance(Request $request)
    {
        $summary = $this->getSummaryMetrics();
        $productPerformance = $this->getProductPerformance();
        $categoryPerformance = $this->getCategoryPerformance($summary['totalRevenue']);
        $subcategoryPerformance = $this->getSubcategoryPerformance();
        $skuPerformance = $this->getSkuPerformance();
        $locationMetrics = $this->getLocationMetrics();
        $pageAnalytics = $this->getPageViewAnalytics();

        return view('admin.analytics.performance', array_merge(
            $summary,
            compact(
                'productPerformance',
                'categoryPerformance',
                'subcategoryPerformance',
                'skuPerformance'
            ),
            $locationMetrics,
            $pageAnalytics
        ));
    }

    /**
     * 1. Overall Summary Metrics (Revenue, Units, Products, Categories)
     */
    private function getSummaryMetrics(): array
    {
        $totalRevenue = DB::table('orders')
            ->whereNotIn('status', ['cancelled'])
            ->sum('total_amount');

        $totalUnitsSold = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereNotIn('orders.status', ['cancelled'])
            ->sum('order_items.total');

        $totalActiveProducts = Product::where('status', 1)->count();
        $totalCategories = Category::count();

        return compact(
            'totalRevenue',
            'totalUnitsSold',
            'totalActiveProducts',
            'totalCategories'
        );
    }

    /**
     * 2. Product Performance Data
     */
    private function getProductPerformance()
    {
        return DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->whereNotIn('orders.status', ['cancelled'])
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                'products.thumbnail',
                'products.price',
                'products.stock',
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity) as total_units_sold'),
                DB::raw('SUM(order_items.total) as total_revenue'),
                DB::raw('COUNT(DISTINCT orders.id) as total_orders'),
                DB::raw('AVG(order_items.price) as avg_selling_price')
            )
            ->groupBy(
                'products.id',
                'products.name',
                'products.sku',
                'products.thumbnail',
                'products.price',
                'products.stock',
                'categories.name'
            )
            ->orderByDesc('total_revenue')
            ->get();
    }

    /**
     * 3. Category Performance Data & Revenue Share Percentages
     */
    private function getCategoryPerformance(float $totalRevenue)
    {
        $categories = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereNotIn('orders.status', ['cancelled'])
            ->select(
                'categories.id',
                'categories.name',
                'categories.slug',
                DB::raw('COUNT(DISTINCT products.id) as product_count'),
                DB::raw('SUM(order_items.quantity) as total_units_sold'),
                DB::raw('SUM(order_items.total) as total_revenue')
            )
            ->groupBy('categories.id', 'categories.name', 'categories.slug')
            ->orderByDesc('total_revenue')
            ->get();

        foreach ($categories as $cat) {
            $cat->share_percentage = $totalRevenue > 0 ? round(($cat->total_revenue / $totalRevenue) * 100, 1) : 0;
        }

        return $categories;
    }

    /**
     * 4. Subcategory Performance Data
     */
    private function getSubcategoryPerformance()
    {
        return DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('sub_categories', 'products.sub_category_id', '=', 'sub_categories.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereNotIn('orders.status', ['cancelled'])
            ->select(
                DB::raw("COALESCE(sub_categories.name, 'General') as subcategory_name"),
                'categories.name as category_name',
                DB::raw('COUNT(DISTINCT products.id) as product_count'),
                DB::raw('SUM(order_items.quantity) as total_units_sold'),
                DB::raw('SUM(order_items.total) as total_revenue')
            )
            ->groupBy('sub_categories.name', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();
    }

    /**
     * 5. SKU Performance Data
     */
    private function getSkuPerformance()
    {
        return DB::table('products')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', function($join) {
                $join->on('order_items.order_id', '=', 'orders.id')
                     ->whereNotIn('orders.status', ['cancelled']);
            })
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.id',
                'products.name as product_name',
                'products.sku',
                'products.stock',
                'products.price',
                'categories.name as category_name',
                DB::raw('COALESCE(SUM(order_items.quantity), 0) as units_sold'),
                DB::raw('COALESCE(SUM(order_items.total), 0) as revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.sku', 'products.stock', 'products.price', 'categories.name')
            ->orderByDesc('revenue')
            ->get();
    }

    /**
     * 6. Location Mapping, State Performance, and Recent Feeds
     */
    private function getLocationMetrics(): array
    {
        // A. State Level Performance
        $statePerformance = DB::table('users')
            ->where('users.role', '!=', 'admin')
            ->whereNotNull('users.state')
            ->where('users.state', '!=', '')
            ->leftJoin('orders', function($join) {
                $join->on('users.id', '=', 'orders.user_id')
                     ->whereNotIn('orders.status', ['cancelled']);
            })
            ->select(
                'users.state',
                DB::raw("COALESCE(MAX(users.location), 'Domestic') as country"),
                DB::raw('COUNT(DISTINCT users.id) as total_registered_users'),
                DB::raw('COUNT(DISTINCT orders.id) as total_orders'),
                DB::raw('COALESCE(SUM(orders.total_amount), 0) as total_revenue'),
                DB::raw('COALESCE(AVG(orders.total_amount), 0) as avg_order_value')
            )
            ->groupBy('users.state')
            ->orderByDesc('total_revenue')
            ->get();

        $topPerformingState = $statePerformance->first();

        // B. Country / Worldwide Performance
        $countryPerformance = DB::table('users')
            ->where('users.role', '!=', 'admin')
            ->whereNotNull('users.location')
            ->where('users.location', '!=', '')
            ->leftJoin('orders', function($join) {
                $join->on('users.id', '=', 'orders.user_id')
                     ->whereNotIn('orders.status', ['cancelled']);
            })
            ->select(
                'users.location as country',
                DB::raw('COUNT(DISTINCT users.id) as total_users'),
                DB::raw('COUNT(DISTINCT orders.id) as total_orders'),
                DB::raw('COALESCE(SUM(orders.total_amount), 0) as total_revenue')
            )
            ->groupBy('users.location')
            ->orderByDesc('total_revenue')
            ->get();

        // C. Live Active User Feed (Cart, Wishlist, Order Checkout Stream)
        $cartActivities = DB::table('carts')
            ->join('users', 'carts.user_id', '=', 'users.id')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->select(
                'users.id as user_id', 'users.firstname', 'users.lastname', 'users.email', 'users.state', 'users.location as country',
                DB::raw("'Cart Addition' as activity_type"),
                'products.name as item_name',
                'carts.updated_at as activity_at'
            );

        $wishlistActivities = DB::table('wish_lists')
            ->join('users', 'wish_lists.user_id', '=', 'users.id')
            ->join('products', 'wish_lists.product_id', '=', 'products.id')
            ->select(
                'users.id as user_id', 'users.firstname', 'users.lastname', 'users.email', 'users.state', 'users.location as country',
                DB::raw("'Wishlist Save' as activity_type"),
                'products.name as item_name',
                'wish_lists.updated_at as activity_at'
            );

        $orderActivities = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'users.id as user_id', 'users.firstname', 'users.lastname', 'users.email', 'users.state', 'users.location as country',
                DB::raw("'Order Placed' as activity_type"),
                'orders.order_number as item_name',
                'orders.created_at as activity_at'
            );

        $recentActiveUsers = $cartActivities->union($wishlistActivities)->union($orderActivities)
            ->orderByDesc('activity_at')
            ->take(6)
            ->get();

        // Fallback to recent registered users if no activities yet
        if ($recentActiveUsers->isEmpty()) {
            $recentActiveUsers = User::where('role', '!=', 'admin')
                ->latest()
                ->take(6)
                ->get()
                ->map(function ($u) {
                    $u->activity_type = 'User Registration';
                    $u->item_name = 'New Account';
                    $u->activity_at = $u->created_at;
                    return $u;
                });
        }

        $recentOrdersLocation = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'orders.id',
                'orders.order_number',
                'orders.customer_name',
                'orders.total_amount',
                'orders.status',
                'orders.created_at',
                'users.state',
                'users.city',
                'users.location as country'
            )
            ->orderByDesc('orders.created_at')
            ->take(6)
            ->get();

        return compact(
            'statePerformance',
            'topPerformingState',
            'countryPerformance',
            'recentActiveUsers',
            'recentOrdersLocation'
        );
    }

    /**
     * 7. Page View Analytics (Top Visited, Time Spent, Bounce Rate)
     */
    private function getPageViewAnalytics(): array
    {
        // A. Top Visited Pages
        $topVisitedPages = PageView::select('url_path', DB::raw('COUNT(*) as total_views'))
            ->where('url_path', 'NOT LIKE', '%test%')
            ->groupBy('url_path')
            ->orderByDesc('total_views')
            ->take(5)
            ->get();

        // B. Pages Where Users Spend Most Time
        $mostTimeSpentPages = PageView::select('url_path', DB::raw('ROUND(AVG(time_spend_seconds), 1) as avg_duration_seconds'))
            ->where('url_path', 'NOT LIKE', '%test%')
            ->groupBy('url_path')
            ->orderByDesc('avg_duration_seconds')
            ->take(5)
            ->get();

        // C. Bounce Rates per Page
        $bouncedSessions = PageView::select('session_id')
            ->groupBy('session_id')
            ->havingRaw('COUNT(*) = 1')
            ->pluck('session_id')
            ->toArray();

        $pageViews = PageView::select('url_path', 'session_id')
            ->where('url_path', 'NOT LIKE', '%test%')
            ->get();

        $highestBouncePages = $pageViews->groupBy('url_path')->map(function ($views, $url) use ($bouncedSessions) {
            $totalEntrances = $views->pluck('session_id')->unique()->count();
            $bouncedCount = $views->pluck('session_id')->unique()->filter(function ($sid) use ($bouncedSessions) {
                return in_array($sid, $bouncedSessions);
            })->count();

            $bounceRate = $totalEntrances > 0 ? round(($bouncedCount / $totalEntrances) * 100, 1) : 0;

            return (object) [
                'url_path' => $url,
                'total_entrances' => $totalEntrances,
                'bounced_count' => $bouncedCount,
                'bounce_rate' => $bounceRate,
            ];
        })->sortByDesc('bounce_rate')->take(5)->values();

        return compact(
            'topVisitedPages',
            'mostTimeSpentPages',
            'highestBouncePages'
        );
    }
}
