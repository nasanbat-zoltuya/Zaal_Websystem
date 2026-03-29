@extends('layouts.app')

@section('content')

<h2 class="mb-4 fw-bold text-white">Admin Dashboard</h2>

<!-- STATS -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card p-3 text-center shadow-sm">
            <h6>Total Bookings</h6>
            <h3>156</h3>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card p-3 text-center shadow-sm">
            <h6>Users</h6>
            <h3>89</h3>
        </div>
    </div>
</div>

<!-- TABS -->
<ul class="nav nav-pills mb-4">
    <li class="nav-item">
        <button class="nav-link active" onclick="showTab('overview', this)">Overview</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" onclick="showTab('bookings', this)">All Bookings</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" onclick="showTab('halls', this)">Manage Halls</button>
    </li>
</ul>

<div class="row">

    <!-- LEFT -->
    <div class="col-lg-8">

        <!-- OVERVIEW -->
        <div id="overview" class="tab-content">
            <div class="card p-4 shadow-sm">
                <h5>Recent Bookings</h5>
                <p class="text-muted">
                    Хамгийн сүүлийн үеийн захиалгын мэдээлэл
                </p>

                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Hall</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>John Smith</td>
                            <td>Hall A</td>
                            <td>2026-03-22</td>
                            <td><span class="badge bg-success">Confirmed</span></td>
                        </tr>
                        <tr>
                            <td>Sarah</td>
                            <td>Hall B</td>
                            <td>2026-03-23</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                        </tr>
                        <tr>
                            <td>Mike</td>
                            <td>Hall C</td>
                            <td>2026-03-21</td>
                            <td><span class="badge bg-danger">Cancelled</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ALL BOOKINGS -->
        <div id="bookings" class="tab-content d-none">
            <div class="card p-4 shadow-sm">
                <h5>All Bookings</h5>

                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Hall</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>John</td>
                            <td>Hall A</td>
                            <td>2026-03-22</td>
                            <td><span class="badge bg-success">Confirmed</span></td>
                        </tr>
                        <tr>
                            <td>Sarah</td>
                            <td>Hall B</td>
                            <td>2026-03-23</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MANAGE HALLS -->
        <div id="halls" class="tab-content d-none">
            <div class="card p-4 shadow-sm">
                <h5>Manage Halls</h5>

                <div class="list-group mt-3">

                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Hall A</h6>
                            <small>Capacity: 50</small>
                        </div>
                        <span class="badge bg-success">Active</span>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Hall B</h6>
                            <small>Capacity: 30</small>
                        </div>
                        <span class="badge bg-success">Active</span>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Hall C</h6>
                            <small>Capacity: 100</small>
                        </div>
                        <span class="badge bg-success">Active</span>
                    </div>

                </div>

                <a href="/admin/halls/create" class="btn btn-primary w-100 mt-3">
                    ➕ Шинэ заал нэмэх
                </a>
            </div>
        </div>

    </div>

    <!-- RIGHT -->
    <div class="col-lg-4">
        <div class="card p-3 shadow-sm">
            <h5>Quick Actions</h5>

            <a href="/schedule" class="btn btn-light w-100 mb-2">
                📅 View Schedule
            </a>

            <a href="/admin/halls/create" class="btn btn-light w-100 mb-2">
                ➕ Add Hall
            </a>
        </div>
    </div>

</div>

@endsection