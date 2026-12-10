<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $user = request()->user();

        $dashboardAccess = [
            'reservations' => $user->can('reservations.view'),
            'orders' => $user->can('orders.view'),
            'customers' => $user->can('customers.view'),
            'reports' => $user->can('reports.view'),
            'menuItems' => $user->can('menu-items.view'),
            'categories' => $user->can('categories.view'),
            'contacts' => $user->can('contacts.view'),
            'reviews' => $user->can('reviews.view'),
        ];

        $stats = [
            'categories' => $dashboardAccess['categories'] ? Category::count() : 0,
            'menu_items' => $dashboardAccess['menuItems'] ? MenuItem::count() : 0,
            'reservations' => $dashboardAccess['reservations'] ? Reservation::count() : 0,
            'contacts' => $dashboardAccess['contacts'] ? Contact::count() : 0,
            'customers' => $dashboardAccess['customers'] ? Customer::count() : 0,
            'orders' => $dashboardAccess['orders'] ? Order::count() : 0,
            'revenue' => $dashboardAccess['reports']
                ? Payment::where('status', 'completed')->sum('amount')
                : 0,
            'reviews' => $dashboardAccess['reviews'] ? Review::count() : 0,
        ];

        $reservationStatuses = $dashboardAccess['reservations']
            ? Reservation::pluck('status')
            : collect();

        $recentReservations = $dashboardAccess['reservations']
            ? Reservation::latest()->take(5)->get()
            : collect();

        $popularMenuItems = $dashboardAccess['menuItems']
            ? MenuItem::with('category')->latest()->take(6)->get()
            : collect();

        $recentOrders = $dashboardAccess['orders']
            ? Order::with('customer')->latest()->take(5)->get()
            : collect();

        $ordersForChart = $dashboardAccess['reports']
            ? Order::where('created_at', '>=', now()->startOfMonth()->subMonthsNoOverflow(5))
                ->get(['total', 'status', 'created_at'])
            : collect();

        return view('dashboard', compact(
            'dashboardAccess',
            'stats',
            'reservationStatuses',
            'ordersForChart',
            'recentReservations',
            'popularMenuItems',
            'recentOrders'
        ));
    }
}
