@extends('backend.layouts.main')
@section('title', 'User-Balance-Add')


<script src="https://js.stripe.com/v3/"></script>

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
                                        <h4>Add User-Balance</h4>
                                        <span>You can add balance from here using card</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="page-header-breadcrumb">
                                    <ul class="breadcrumb-title">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}"> <i class="feather icon-home"></i> </a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="{{route('user-balance.index')}}">User-Balance</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="">Add</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Page-header end -->


                    <!-- Page body start -->
                    <div class="page-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <!-- Product edit card start -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Add Balance</h5>
                                        <h5>Current Balance: ({{$balance->balance_amount .'-'.$balance->currency_code}})</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="product-edit">
                                                    <ul class="nav nav-tabs nav-justified md-tabs " role="tablist">
                                                        <li class="nav-item">
                                                            <a class="nav-link active" data-toggle="tab" href="#home7"
                                                                role="tab">
                                                                <div class="f-20">
                                                                    <i class="icofont icofont-edit"></i>
                                                                </div>
                                                                Balance Information
                                                            </a>
                                                   
                                                        </li>

                                                    </ul>
                                                    <!-- Tab panes -->
                                <div class="tab-content">
                                    <div class="tab-pane active" id="home7" role="tabpanel">
                                        @if ($paymentIntent!=null)
                      
                                        <form id="payment-form">
                    
                                            <div id="payment-element"></div>
                            
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="text-center m-t-20">
                                                        <button type="submit"
                                                            class="btn btn-primary waves-effect waves-light m-r-10 btn-spinner" id="pay-btn">Add Balance
                                                        </button>
                                                        <a href="{{route('user-balance.index')}}"
                                                            class="btn btn-warning waves-effect waves-light btn-spinner">Discard
                                                      </a>
                                                    </div>
                                                </div>
                                            </div>
                            
                                            <div id="error-messages" class="text-danger"></div>
                                    
                                        </form>
                
                                      @endif
                                    </div>


                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Product edit card end -->
                            </div>
                        </div>
                    </div>
                    <!-- Page body end -->
                </div>
            </div>
            <!-- Main-body end -->
            <div id="styleSelector">

            </div>
        </div>
    </div>
    <script type="text/javascript">
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('#db_user_image_upload').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

    const stripe=Stripe('{{ $data["public_key"] }}');
    const elements =stripe.elements({
        clientSecret:'{{ $paymentIntent->client_secret }}'
    })
    const paymentElement=elements.create('payment')
    paymentElement.mount('#payment-element')
    const form=document.getElementById('payment-form')
    const payButton = document.getElementById('pay-btn');
    const messages = document.getElementById('error-messages');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        payButton.disabled=true;
        
        const { error } = await stripe.confirmPayment({
            elements,
            confirmParams: {
                return_url: window.location.href.split('?')[0] = '{{route("userBalanceCard",$data["id"])}}'
            }
        });

        if (error) {
            messages.innerText = error.message;
           payButton.disabled=false;

            payButton.classList.remove('loading');                
            payButton.textContent='Add Balance'
        } 
    });

    </script>
@endsection
