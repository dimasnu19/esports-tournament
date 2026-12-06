@extends('admin.layouts.app')
@section('content')
<div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0 font-size-18">Dashboard</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Scoxe</a></li>
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    </ol>
                                </div>
                                
                            </div>
                        </div>
                    </div>     
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-xl-5">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col">
                                                    <h6 class="text-uppercase font-size-12 text-muted mb-3">Cost per Unit</h6>
                                                    <span class="h3 mb-0"> $85.50 </span>
                                                </div>
                                                <div class="col-auto">
                                                    <span class="badge badge-soft-success">+7.5%</span>
                                                </div>
                                            </div> <!-- end row -->
                
                                            <div id="sparkline1" class="mt-3"></div>
                                        </div> <!-- end card-body-->
                                    </div> <!-- end card-->
                                </div> <!-- end col-->
                                
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col">
                                                    <h6 class="text-uppercase font-size-12 text-muted mb-3">Market Revenue</h6>
                                                    <span class="h3 mb-0"> $12,548.25 </span>
                                                </div>
                                                <div class="col-auto">
                                                    <span class="badge badge-soft-danger">-24.5%</span>
                                                </div>
                                            </div> <!-- end row -->
                
                                            <div id="sparkline2" class="mt-3"></div>
                                        </div> <!-- end card-body-->
                                    </div> <!-- end card-->
                                </div> <!-- end col-->
                
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col">
                                                    <h6 class="text-uppercase font-size-12 text-muted mb-3">Expenses</h6>
                                                    <span class="h3 mb-0"> $8,451.28 </span>
                                                </div>
                                                <div class="col-auto">
                                                    <span class="badge badge-soft-success">+3.5%</span>
                                                </div>
                                            </div> <!-- end row -->
                
                                            <div id="sparkline3" class="mt-3"></div>
                                        </div> <!-- end card-body-->
                                    </div> <!-- end card-->
                                </div> <!-- end col-->
                
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col">
                                                    <h6 class="text-uppercase font-size-12 text-muted mb-3">Daily Visits</h6>
                                                    <span class="h3 mb-0"> 1,12,584 </span>
                                                </div>
                                                <div class="col-auto">
                                                    <span class="badge badge-soft-success">+53.5%</span>
                                                </div>
                                            </div> <!-- end row -->
                
                                            <div id="sparkline4" class="mt-3"></div>
                                        </div> <!-- end card-body-->
                                    </div> <!-- end card-->
                                </div> <!-- end col-->
                            </div>
                            <!-- end row-->
                        </div> <!-- end col -->

                        <div class="col-xl-7">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Sales Analytics</h4>
                                    <p class="card-subtitle mb-4">From date of 1st Jan 2019 to continue</p>
    
                                    <div id="morris-bar-example" class="morris-chart" style="height: 304px;"></div>

                                </div>
                            </div>
                        </div> <!-- end col-->

                    </div> <!-- end row-->

                    <div class="row">
                        <div class="col-xl-3">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <h4 class="card-title">Recent Stock</h4>
    
                                    <div class="text-center">
                                        <input data-plugin="knob" data-width="120" data-height="120" data-linecap=round
                                               data-fgColor="#31cb72" value="80" data-skin="tron" data-angleOffset="180"
                                               data-readOnly=true data-thickness=".1"/>
    
                                        <div class="clearfix"></div>
                                        <a href="#" class="btn btn-sm btn-light mt-2">View All Data</a>
                                        <ul class="list-inline row mt-4 mb-0">
                                            <li class="col-6">
                                                <h5>7,541</h5>
                                                <p class="mb-0">Mobile Phones</p>
                                            </li>
                                            <li class="col-6">
                                                <h5>125</h5>
                                                <p class="mb-0">Desktops</p>
                                            </li>
                                        </ul>
    
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class="col-xl-3">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <h4 class="card-title">Purchase Order</h4>
    
                                    <div class="text-center">
                                        <input data-plugin="knob" data-width="120" data-height="120" data-linecap=round
                                               data-fgColor="#ff5b5b" value="68" data-skin="tron" data-angleOffset="180"
                                               data-readOnly=true data-thickness=".1"/>
    
                                        <div class="clearfix"></div>
                                        <a href="#" class="btn btn-sm btn-light mt-2">View All Data</a>
                                        <ul class="list-inline row mt-4 mb-0">
                                            <li class="col-6">
                                                <h5>2,541</h5>
                                                <p class="mb-0">Mobile Phones</p>
                                            </li>
                                            <li class="col-6">
                                                <h5>874</h5>
                                                <p class="mb-0">Desktops</p>
                                            </li>
                                        </ul>
    
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class="col-xl-3">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <h4 class="card-title">Shipped Orders</h4>
    
                                    <div class="text-center">
                                        <input data-plugin="knob" data-width="120" data-height="120" data-linecap=round
                                               data-fgColor="#f1c31c" value="39" data-skin="tron" data-angleOffset="180"
                                               data-readOnly=true data-thickness=".1"/>
    
                                        <div class="clearfix"></div>
                                        <a href="#" class="btn btn-sm btn-light mt-2">View All Data</a>
                                        <ul class="list-inline row mt-4 mb-0">
                                            <li class="col-6">
                                                <h5>1,154</h5>
                                                <p class="mb-0">Mobile Phones</p>
                                            </li>
                                            <li class="col-6">
                                                <h5>89</h5>
                                                <p class="mb-0">Desktops</p>
                                            </li>
                                        </ul>
    
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class="col-xl-3">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <h4 class="card-title">Cancelled Orders</h4>
    
                                    <div class="text-center">
                                        <input data-plugin="knob" data-width="120" data-height="120" data-linecap=round
                                               data-fgColor="#19c0ea" value="95" data-skin="tron" data-angleOffset="180"
                                               data-readOnly=true data-thickness=".1"/>
    
                                        <div class="clearfix"></div>
                                        <a href="#" class="btn btn-sm btn-light mt-2">View All Data</a>
                                        <ul class="list-inline row mt-4 mb-0">
                                            <li class="col-6">
                                                <h5>95</h5>
                                                <p class="mb-0">Mobile Phones</p>
                                            </li>
                                            <li class="col-6">
                                                <h5>25</h5>
                                                <p class="mb-0">Desktops</p>
                                            </li>
                                        </ul>
    
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <!-- end row -->


                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                    
                                    <h4 class="card-title">Recent Customers</h4>
                                    <p class="card-subtitle mb-4 font-size-13">Transaction period from 21 July to 25 Aug</p>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-centered table-striped table-nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Customer</th>
                                                    <th>Phone</th>
                                                    <th>Email</th>
                                                    <th>Location</th>
                                                    <th>Create Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="table-user">
                                                        <img src="{{ asset('assets/admin/images/users/avatar-4.jpg') }}" alt="table-user" class="mr-2 avatar-xs rounded-circle">
                                                        <a href="javascript:void(0);" class="text-body font-weight-semibold">Paul J. Friend</a>
                                                    </td>
                                                    <td>
                                                        937-330-1634
                                                    </td>
                                                    <td>
                                                        pauljfrnd@jourrapide.com
                                                    </td>
                                                    <td>
                                                        New York
                                                    </td>
                                                    <td>
                                                        07/07/2018
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                    <td class="table-user">
                                                        <img src="{{ asset('assets/admin/images/users/avatar-3.jpg') }}" alt="table-user" class="mr-2 avatar-xs rounded-circle">
                                                        <a href="javascript:void(0);" class="text-body font-weight-semibold">Bryan J. Luellen</a>
                                                    </td>
                                                    <td>
                                                        215-302-3376
                                                    </td>
                                                    <td>
                                                        bryuellen@dayrep.com
                                                    </td>
                                                    <td>
                                                        New York
                                                    </td>
                                                    <td>
                                                        09/12/2018
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="table-user">
                                                        <img src="{{ asset('assets/admin/images/users/avatar-8.jpg') }}" alt="table-user" class="mr-2 avatar-xs rounded-circle">
                                                        <a href="javascript:void(0);" class="text-body font-weight-semibold">Kathryn S. Collier</a>
                                                    </td>
                                                    <td>
                                                        828-216-2190
                                                    </td>
                                                    <td>
                                                        collier@jourrapide.com
                                                    </td>
                                                    <td>
                                                        Canada
                                                    </td>
                                                    <td>
                                                        06/30/2018
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="table-user">
                                                        <img src="{{ asset('assets/admin/images/users/avatar-1.jpg') }}" alt="table-user" class="mr-2 avatar-xs rounded-circle">
                                                        <a href="javascript:void(0);" class="text-body font-weight-semibold">Timothy Kauper</a>
                                                    </td>
                                                    <td>
                                                        (216) 75 612 706
                                                    </td>
                                                    <td>
                                                        thykauper@rhyta.com
                                                    </td>
                                                    <td>
                                                        Denmark
                                                    </td>
                                                    <td>
                                                        09/08/2018
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="table-user">
                                                        <img src="{{ asset('assets/admin/images/users/avatar-5.jpg') }}" alt="table-user" class="mr-2 avatar-xs rounded-circle">
                                                        <a href="javascript:void(0);" class="text-body font-weight-semibold">Zara Raws</a>
                                                    </td>
                                                    <td>
                                                        (02) 75 150 655
                                                    </td>
                                                    <td>
                                                        austin@dayrep.com
                                                    </td>
                                                    <td>
                                                        Germany
                                                    </td>
                                                    <td>
                                                        07/15/2018
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>

                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                        
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                    
                                    <h4 class="card-title">Account Transactions</h4>
                                    <p class="card-subtitle mb-4 font-size-13">Transaction period from 21 July to 25 Aug</p>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-hover table-centered table-nowrap mb-0">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">4257 **** **** 7852</h5>
                                                        <span class="text-muted font-size-12">11 April 2019</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">$79.49</h5>
                                                        <span class="text-muted font-size-12">Amount</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-17 mb-1 font-weight-normal"><i class="fab fa-cc-visa"></i></h5>
                                                        <span class="text-muted font-size-12">Card</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">Helen Warren</h5>
                                                        <span class="text-muted font-size-12">Pay</span>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">4265 **** **** 0025</h5>
                                                        <span class="text-muted font-size-12">28 Jan 2019</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">$1254.00</h5>
                                                        <span class="text-muted font-size-12">Amount</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-17 mb-1 font-weight-normal"><i class="fab fa-cc-stripe"></i></h5>
                                                        <span class="text-muted font-size-12">Card</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">Kayla Lambie</h5>
                                                        <span class="text-muted font-size-12">Pay</span>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">5570 **** **** 8547</h5>
                                                        <span class="text-muted font-size-12">08 Dec 2018</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">$784.25</h5>
                                                        <span class="text-muted font-size-12">Amount</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-17 mb-1 font-weight-normal"><i class="fab fa-cc-amazon-pay"></i></h5>
                                                        <span class="text-muted font-size-12">Card</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">Hugo Lavarack</h5>
                                                        <span class="text-muted font-size-12">Pay</span>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">7845 **** **** 5214</h5>
                                                        <span class="text-muted font-size-12">03 Dec 2018</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">$485.24</h5>
                                                        <span class="text-muted font-size-12">Amount</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-17 mb-1 font-weight-normal"><i class="fab fa-cc-visa"></i></h5>
                                                        <span class="text-muted font-size-12">Card</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">Amber Scurry</h5>
                                                        <span class="text-muted font-size-12">Pay</span>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">4257 **** **** 7852</h5>
                                                        <span class="text-muted font-size-12">12 Nov 2018</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">$8964.04</h5>
                                                        <span class="text-muted font-size-12">Amount</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-17 mb-1 font-weight-normal"><i class="fab fa-cc-visa"></i></h5>
                                                        <span class="text-muted font-size-12">Card</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">Caitlyn Gibney</h5>
                                                        <span class="text-muted font-size-12">Pay</span>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>

                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>
                    <!-- end row-->

                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <!-- Footer -->
            @extends('admin.layouts.footer')

        </div>
@endsection