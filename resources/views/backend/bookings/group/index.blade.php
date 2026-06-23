@extends('backend.layouts.main')
@section('title', 'Flight Booking List')
@section('main-container')
    <div class="pcoded-content">
        <div class="pcoded-inner-content">
            <!-- Main-body start -->
            <div class="main-body">
                <div class="page-wrapper">
                    <!-- Page-header start -->
                    <div class="page-header">
                        <div class="row align-items-end">
                            <div class="col-lg-8">
                                <div class="page-header-title">
                                    <div class="d-inline">
                                        <h4>Group Booking List</h4>
                                        <span>List of all group bookings </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="page-header-breadcrumb">
                                    <ul class="breadcrumb-title">
                                        <li class="breadcrumb-item">
                                        <a href="{{route('dashboard')}}"> <i class="feather icon-home"></i> </a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="#!">Group Booking List</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="">All</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Page-header end -->
                    <div class="page-body">
                        <div class="card">
                            <div class="card-header">
                            <h5 class="card-header-text">Booking List</h5>
                            </div>
                            <div class="card-block">
                                <div class="table-responsive dt-responsive">
                                    <table id="simpletable" class="table table-striped table-bordered table-responsive">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Booking ID</th>
                                                <th>Created By</th>
                                                <th>Destinations</th>
                                                <th>Passengers</th>
                                                <th>Trip Date</th>
                                                <th>Booking Status</th>
 <th>Payment Status</th> 
                                                <th>PNR</th>
                                                <th>Total Payment</th>
                                                <th>Booking Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($tickets as $key => $value)
                                                <tr>
                                                    <td>{{$key + 1}}</td>
                                                     <td>{{ $value->booking_ref_no }}</td>
                                                    <td>{{ $value->user->name ?? 'N/A' }}</td>
                                                    <td>
                                                        {{ $value->booking_data['departure_airport'].' -- To -- '.$value->booking_data['arrival_airport'] }}



                                                    </td>
                                                    <td>
                                                        {{ $value->guest[0]['phone'] }}
                                                       
</td>
                                                    <td>
                                                      
{{ $value->booking_data['departure_date'] }}

                                                   
                                                    </td>
                                                    <td> <span class="text-white badge badge-{{ $value->booking_status == 'confirmed' ? 'success' : ($value->booking_status == 'pending' ? 'warning' : 'danger') }} badge-pill">{{ $value->booking_status }}</span></td>
                                                      <td> <span class="text-white badge badge-{{ $value->payment_status == 'paid' ? 'success' : ($value->payment_status == 'pending' ? 'warning' : 'danger') }} badge-pill">{{ $value->payment_status }}</span></td>
                                                     <td>
                                                        {{ $value->pnr }}
                                                  
                                                    </td>
                                                     <td>{{ $value->currency_original.'-'. $value->price_original }}</td>
                                                   
                                                    <td>
{{ $value->booking_date }}
                                                    
                                                    </td>
<td>
    <a href="{{ route('flight.edit', $value->booking_ref_no) }}" class="btn btn-primary">View Ticket</a>
    
</td>

                                                    
                                                 
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Warning Section Starts -->  
        </div>
    </div>
@endsection