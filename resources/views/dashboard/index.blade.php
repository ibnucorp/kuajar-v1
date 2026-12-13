<x-layouts.app title="Dashboard">
    <div class="drawer lg:drawer-open">
        <input id="dashboard-drawer" type="checkbox" class="drawer-toggle" />

        <!-- Main Content -->
        <div class="drawer-content flex flex-col">
            <!-- Top Navbar -->
            <header class="navbar bg-base-100 border-b border-base-300 sticky top-0 z-20 px-4">
                <div class="navbar-start gap-2">
                    <label for="dashboard-drawer" aria-label="Open menu" class="btn btn-square btn-ghost lg:hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </label>
                    <span class="text-lg font-bold">Overview</span>
                </div>
                <div class="navbar-end gap-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-error btn-sm" type="submit">Logout</button>
                    </form>
                </div>
            </header>

            <!-- Page Body -->
            <main class="p-4 md:p-6 space-y-6">
                <!-- KPI Stats -->
                <section
                    class="stats stats-vertical sm:stats-horizontal shadow bg-base-100 w-full border border-base-300">
                    <div class="stat">
                        <div class="stat-title">Monthly Revenue</div>
                        <div class="stat-value text-primary tabular-nums">$48,200</div>
                        <div class="stat-desc text-success">↑ 12% from last month</div>
                    </div>
                    <div class="stat">
                        <div class="stat-title">Active Users</div>
                        <div class="stat-value tabular-nums">3,840</div>
                        <div class="stat-desc text-success">↑ 8% this week</div>
                    </div>
                    <div class="stat">
                        <div class="stat-title">Open Tickets</div>
                        <div class="stat-value tabular-nums">19</div>
                        <div class="stat-desc text-error">↓ 3 unresolved today</div>
                    </div>
                </section>

                <!-- Recent Activity Table -->
                <section class="card bg-base-100 shadow border border-base-300">
                    <div class="card-body">
                        <h2 class="card-title text-base">Recent Classrooms</h2>
                        <div class="overflow-x-auto">
                            <table class="table table-zebra">
                                <thead>
                                    <tr>
                                        <th>Classrooom ID</th>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th class="text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="font-mono">#ORD-1042</td>
                                        <td>Alex Rivera</td>
                                        <td><span class="badge badge-success badge-sm">Paid</span></td>
                                        <td class="text-right tabular-nums">$240.00</td>
                                    </tr>
                                    <tr>
                                        <td class="font-mono">#ORD-1041</td>
                                        <td>Priya Nair</td>
                                        <td><span class="badge badge-warning badge-sm">Pending</span></td>
                                        <td class="text-right tabular-nums">$125.50</td>
                                    </tr>
                                    <tr>
                                        <td class="font-mono">#ORD-1040</td>
                                        <td>Samira Haddad</td>
                                        <td><span class="badge badge-success badge-sm">Paid</span></td>
                                        <td class="text-right tabular-nums">$590.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </main>
        </div>

        <!-- Sidebar Drawer -->
        <aside class="drawer-side z-30">
            <label for="dashboard-drawer" aria-label="Close sidebar" class="drawer-overlay"></label>
            <div class="menu bg-base-100 text-base-content min-h-full w-64 p-4 border-r border-base-300 space-y-2">
                <div class="px-3 py-2 text-xl font-extrabold tracking-tight">Kuajar 0.1</div>
                <li><a class="menu-active" aria-current="page">Dashboard</a></li>
                <li><a>Analytics</a></li>
                <li><a>Customers</a></li>
                <li><a>Settings</a></li>
            </div>
        </aside>
    </div>
</x-layouts.app>
