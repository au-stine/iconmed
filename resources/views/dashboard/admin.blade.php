<x-app-layout>
    <x-slot name="header"><x-icon name="cog" size="18" /> Admin Dashboard</x-slot>

    <div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Stats Grid -->
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
            <div class="card">
                <div class="card-title">Total Users</div>
                <div class="card-value" style="color:var(--mauve)">{{ \App\Models\User::count() }}</div>
                <div style="font-size:12px;color:var(--subtext);margin-top:8px;"><x-icon name="trending-up" size="12" /> All registered users</div>
            </div>
            <div class="card">
                <div class="card-title">Hospitals</div>
                <div class="card-value" style="color:var(--blue)">{{ \App\Models\User::where('role','hospital')->count() }}</div>
                <div style="font-size:12px;color:var(--subtext);margin-top:8px;"><x-icon name="trending-up" size="12" /> Hospital accounts</div>
            </div>
            <div class="card">
                <div class="card-title">Retailers</div>
                <div class="card-value" style="color:var(--green)">{{ \App\Models\User::where('role','retailer')->count() }}</div>
                <div style="font-size:12px;color:var(--subtext);margin-top:8px;"><x-icon name="trending-up" size="12" /> Retailer accounts</div>
            </div>
            <div class="card">
                <div class="card-title">Personal Users</div>
                <div class="card-value" style="color:var(--yellow)">{{ \App\Models\User::where('role','personal')->count() }}</div>
                <div style="font-size:12px;color:var(--subtext);margin-top:8px;"><x-icon name="trending-up" size="12" /> Personal accounts</div>
            </div>
        </div>

        <!-- Second Row -->
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
            <div class="card">
                <div class="card-title">Total Products</div>
                <div class="card-value" style="color:var(--teal)">{{ \App\Models\Product::count() }}</div>
                <div style="font-size:12px;color:var(--subtext);margin-top:8px;">Active in catalog</div>
            </div>
            <div class="card">
                <div class="card-title">Total Orders</div>
                <div class="card-value" style="color:var(--peach)">{{ \App\Models\Order::count() }}</div>
                <div style="font-size:12px;color:var(--subtext);margin-top:8px;">All time orders</div>
            </div>
            <div class="card">
                <div class="card-title">Total Revenue</div>
                <div class="card-value" style="color:var(--green);font-size:22px;">
                    KES {{ number_format(\App\Models\Order::where('status','!=','cancelled')->sum('total'), 2) }}
                </div>
                <div style="font-size:12px;color:var(--subtext);margin-top:8px;">Excluding cancelled</div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="card" style="margin-bottom:24px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <div>
                    <div style="font-size:15px;font-weight:700;color:var(--text)">All Users</div>
                    <div style="font-size:12px;color:var(--subtext)">Manage registered accounts</div>
                </div>
                <a href="{{ route('register') }}" class="btn btn-mauve">+ Add User</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Organization</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\User::latest()->get() as $u)
                        <tr>
                            <td style="font-weight:600;">{{ $u->name }}</td>
                            <td style="color:var(--subtext)">{{ $u->email }}</td>
                            <td style="color:var(--subtext)">{{ $u->phone ?? '—' }}</td>
                            <td>
                                @if($u->role === 'admin')
                                    <span class="badge badge-mauve">Admin</span>
                                @elseif($u->role === 'hospital')
                                    <span class="badge badge-blue">Hospital</span>
                                @elseif($u->role === 'retailer')
                                    <span class="badge badge-green">Retailer</span>
                                @else
                                    <span class="badge badge-yellow">Personal</span>
                                @endif
                            </td>
                            <td style="color:var(--subtext)">{{ $u->organization ?? '—' }}</td>
                            <td style="color:var(--subtext)">{{ $u->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <div>
                    <div style="font-size:15px;font-weight:700;color:var(--text)">Recent Orders</div>
                    <div style="font-size:12px;color:var(--subtext)">Latest customer orders</div>
                </div>
                <a href="{{ route('orders.index') }}" class="btn btn-surface">View All <x-icon name="arrow-right" size="14" /></a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Order::with('user')->latest()->take(10)->get() as $order)
                        <tr>
                            <td style="font-weight:600;color:var(--mauve)">{{ $order->order_number }}</td>
                            <td>
                                <div style="font-weight:600;">{{ $order->user->name }}</div>
                                <div style="font-size:11px;color:var(--subtext)">{{ ucfirst($order->user->role) }}</div>
                            </td>
                            <td style="font-weight:600;color:var(--green)">KES {{ number_format($order->total, 2) }}</td>
                            <td style="color:var(--subtext)">{{ ucfirst(str_replace('_',' ',$order->payment_method)) }}</td>
                            <td>
                                @if($order->status === 'delivered')
                                    <span class="badge badge-green">Delivered</span>
                                @elseif($order->status === 'pending')
                                    <span class="badge badge-yellow">Pending</span>
                                @elseif($order->status === 'cancelled')
                                    <span class="badge badge-red">Cancelled</span>
                                @elseif($order->status === 'shipped')
                                    <span class="badge badge-blue">Shipped</span>
                                @else
                                    <span class="badge badge-mauve">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            <td style="color:var(--subtext)">{{ $order->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-surface" style="padding:6px 12px;font-size:12px;">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>