@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col-md-12 grid-margin">
            @if (session('message'))
                <h2 class="alert alert-success">{{ session('message') }}</h2>
            @endif
            <div class="me-md-3 me-xl-5">
                <h2>Dashboard</h2>
                <p class="mb-md-0">Your analytics dashboard template.</p>
                <hr>
            </div>

            <!-- Sales Data Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card card-body bg-info text-white mb-3">
                        <label>Total Sales</label>
                        <h1>₹{{ number_format($totalSales, 2) }}</h1>
                        <a href="{{ url('admin/orders') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-success text-white mb-3">
                        <label>Today’s Sales</label>
                        <h1>₹{{ number_format($todaySales, 2) }} </h1>
                        <a href="{{ url('admin/orders') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-primary text-white mb-3">
                        <label>This Month’s Sales</label>
                        <h1>₹{{ number_format($thisMonthSales, 2) }}</h1>
                        <a href="{{ url('admin/orders') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-danger text-white mb-3">
                        <label>This Year’s Sales</label>
                        <h1>₹{{ number_format($thisYearSales, 2) }}</h1>
                        <a href="{{ url('admin/orders') }}" class="text-white">View</a>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Additional Cards (Products, Categories, etc.) -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card card-body bg-info text-white mb-3">
                        <label>Total Products</label>
                        <h1>{{ $totalProducts }}</h1>
                        <a href="{{ url('admin/products/show') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-warning text-white mb-3">
                        <label>Total Categories</label>
                        <h1>{{ $totalCategories }}</h1>
                        <a href="{{ url('admin/category/index') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-info text-white mb-3">
                        <label>Total Subcategories</label>
                        <h1>{{ $totalSubcategories }}</h1>
                        <a href="{{ url('admin/category/Index') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-success text-white mb-3">
                        <label>Total Brands</label>
                        <h1>{{ $totalBrands }}</h1>
                        <a href="{{ url('admin/brands') }}" class="text-white">View</a>
                    </div>
                </div>
            </div>

            <hr>
            <!-- Additional Info (Reviews, Users, etc.) -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card card-body bg-warning text-white mb-3">
                        <label>Cancelled Orders</label>
                        <h1>{{ $cancelledOrdersCount }}</h1>
                        <a href="{{ url('admin/orders?status=cancelled') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-dark text-white mb-3">
                        <label>Pending Refunds</label>
                        <h1>{{ $pendingRefundCount }}</h1>
                        <a href="{{ url('admin/orders?refund_status=pending') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-danger text-white mb-3">
                        <label>Total Reviews</label>
                        <h1>{{ $totalReviews }}</h1>
                        <a href="{{ url('admin/reviews') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-primary text-white mb-3">
                        <label>Total Contact Inquiries</label>
                        <h1>{{ $totalContacts }}</h1>
                        <a href="{{ url('admin/contacts') }}" class="text-white">View</a>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Users Data -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card card-body bg-info text-white mb-3">
                        <label>All Users</label>
                        <h1>{{ $totalAllUsers }}</h1>
                        <a href="{{ url('admin/users/Show') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-success text-white mb-3">
                        <label>Total Users</label>
                        <h1>{{ $totalUser }}</h1>
                        <a href="{{ url('admin/users/Show') }}" class="text-white">View</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body bg-danger text-white mb-3">
                        <label>Total Admins</label>
                        <h1>{{ $totalAdmin }}</h1>
                        <a href="{{ url('admin/users/Show') }}" class="text-white">View</a>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Sales by Year and Month Charts -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body mb-3" style="background-color: #191c24">
                        <h4>Sales by Year</h4>
                        <canvas id="salesByYearChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body mb-3 " style="background-color: #191c24">
                        <h4>Sales by Month (This Year)</h4>
                        <canvas id="salesByMonthChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const salesByYearData = {!! json_encode($salesByYear) !!};
        const years = salesByYearData.map(item => item.year);
        const salesByYear = salesByYearData.map(item => item.total_sales);

        new Chart(document.getElementById('salesByYearChart'), {
            type: 'line',
            data: {
                labels: years,
                datasets: [{
                    label: 'Sales by Year',
                    data: salesByYear,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    fill: false,
                }]
            }
        });

        // Sales by Month Chart (This Year)
        const salesByMonthData = {!! json_encode($salesByMonth) !!};
        const months = salesByMonthData.map(item => item.month);
        const salesByMonth = salesByMonthData.map(item => item.total_sales);

        new Chart(document.getElementById('salesByMonthChart'), {
            type: 'bar',
            data: {
                labels: months.map(month => new Date(0, month - 1).toLocaleString('en', { month: 'short' })),
                datasets: [{
                    label: 'Sales by Month',
                    data: salesByMonth,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            }
        });
    </script>
@endsection
