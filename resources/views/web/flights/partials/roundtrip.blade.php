<?php
$Trips = $flights['data']['Trips'];
$outbound = $flights['data']['Trips'][0]['Journey'] ?? [];
$inbound = $flights['data']['Trips'][1]['Journey'] ?? [];
?>

<div id="flight-list">
@if(!empty($outbound))
@foreach ($outbound as $key => $row)

@php
$inRow = $inbound[$key] ?? null;
@endphp

<div class="flight-card d-none" 
     data-price="{{ $row['NetFare'] }}" 
     data-airline="{{ $row['Provider'] }}" 
     data-stops="{{ $row['Stops'] }}" 
     data-deptime="{{ date('H', strtotime($row['DepartureTime'])) }}">

<div class="row align-items-center">

<div class="col-lg-9">

<div class="d-flex align-items-center mb-3">

<div class="d-flex flex-column align-items-center me-5">

<img src="https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/{{ $row['Provider'] }}.svg"
alt="{{ $row['Provider'] }} Logo"
class="airline-logo mb-1"
style="height:40px; width:auto;"/>

<small class="text-muted text-center">
{{ $row['Provider'] ?? 'N/A' }} {{ trim($row['FlightNo'] ?? '') }}
</small>

</div>

<div class="flight-info-section flex-grow-1">

<div class="d-flex justify-content-between text-center">

<div class="departure-time fw-bold">
{{ date('H:i', strtotime($row['DepartureTime'])) }}
<p class="mb-0 small text-muted">{{ $row['From'] }}</p>
</div>

<div class="flight-duration text-muted small">

{{ $row['Duration'] ?? 'N/A' }}

<div class="border-top pt-1">

@php
$connections = $row['Connections'] ?? [];
$stops = count($connections);
@endphp

{{ $stops > 0 ? $stops.' Stop via '.collect($connections)->pluck('Airport')->implode(', ') : 'Non-stop' }}

</div>

</div>

<div class="arrival-time fw-bold">
{{ date('H:i', strtotime($row['ArrivalTime'])) }}
<p class="mb-0 small text-muted">{{ $row['To'] }}</p>
</div>

</div>

</div>

</div>


<div class="segment-separator my-2"></div>


@if($inRow)

<div class="d-flex align-items-center mb-3">

<div class="d-flex flex-column align-items-center me-5">

<img src="https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/{{ $inRow['Provider'] }}.svg"
alt="{{ $inRow['Provider'] }} Logo"
class="airline-logo mb-1"
style="height:40px; width:auto;"/>

<small class="text-muted text-center">
{{ $inRow['Provider'] ?? 'N/A' }} {{ trim($inRow['FlightNo'] ?? '') }}
</small>

</div>

<div class="flight-info-section flex-grow-1">

<div class="d-flex justify-content-between text-center">

<div class="departure-time fw-bold">
{{ date('H:i', strtotime($inRow['DepartureTime'])) }}
<p class="mb-0 small text-muted">{{ $inRow['From'] }}</p>
</div>

<div class="flight-duration text-muted small">

{{ $inRow['Duration'] ?? 'N/A' }}

<div class="border-top pt-1">

@php
$in_connections = $inRow['Connections'] ?? [];
$in_stops = count($in_connections);
@endphp

{{ $in_stops > 0 ? $in_stops.' Stop via '.collect($in_connections)->pluck('Airport')->implode(', ') : 'Non-stop' }}

</div>

</div>

<div class="arrival-time fw-bold">
{{ date('H:i', strtotime($inRow['ArrivalTime'])) }}
<p class="mb-0 small text-muted">{{ $inRow['To'] }}</p>
</div>

</div>

</div>

</div>

@endif

</div>

<div class="col-lg-3 text-center border-start ps-3">

<div class="flight-price-section">

<span class="non-refundable d-block text-danger small mb-1">
Non Refundable
</span>




<div class="price fw-bold fs-4">
   

    ₹{{ number_format(($row['NetFare'] ?? 0) + ($inRow['NetFare'] ?? 0), 2) }}

</div>

<form method="POST" action="{{ route('flights.book.flight') }}">
@csrf

<input type="hidden" name="TUI" value='@json($flights["data"]["TUI"] ?? "")'>
<input type="hidden" name="response" value='@json($row)'>
<input type="hidden" name="inbound" value='@json($inRow)'>
<input type="hidden" name="itiniryKey" value='{{ $key }}'>

<button type="submit" class="btn btn-primary w-100 mt-2">
Book Now
</button>

</form>

<button class="btn btn-link btn-sm toggle-segment mt-2 text-decoration-none">
More Detail ▼
</button>

</div>

</div>

</div>


<div class="segment-extra d-none p-3 bg-light rounded mt-3">

<div class="row">

<div class="col-md-6 border-end">

<h6 class="text-primary">Outbound Detail</h6>

<p class="mb-1 small">
<strong>Aircraft:</strong> {{ $row['Aircraft'] ?? 'N/A' }}
</p>

<p class="mb-1 small">
<strong>Cabin:</strong> {{ $row['CabinClass'] ?? 'Economy' }}
</p>

<p class="mb-1 small">
<strong>Baggage:</strong> {{ $row['Baggage'] ?? '1 piece' }}
</p>

</div>

<div class="col-md-6">

<h6 class="text-primary">Inbound Detail</h6>

<p class="mb-1 small">
<strong>Aircraft:</strong> {{ $inRow['Aircraft'] ?? 'N/A' }}
</p>

<p class="mb-1 small">
<strong>Cabin:</strong> {{ $inRow['CabinClass'] ?? 'Economy' }}
</p>

<p class="mb-1 small">
<strong>Baggage:</strong> {{ $inRow['Baggage'] ?? '1 piece' }}
</p>

</div>

</div>

</div>

</div>

@endforeach
@endif

</div>


<div id="loader" class="text-center my-4 d-none">
<div class="spinner-border text-primary" role="status"></div>
<p class="mt-2">Loading flights...</p>
</div>


<div class="text-center mt-4 mb-5">
<button id="loadMoreBtn" class="btn btn-outline-primary px-5">
Load More Flights
</button>
</div>


<style>

.flight-card{
border:1px solid #e5e5e5;
padding:20px;
margin-bottom:20px;
border-radius:12px;
background:#fff;
transition:box-shadow .3s ease;
}

.flight-card:hover{
box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.airline-logo{
object-fit:contain;
}

.segment-separator{
height:1px;
background:#eee;
width:100%;
}

.price{
color:#28a745;
}

.toggle-segment{
font-size:.85rem;
color:#1ba3e2;
}

</style>


<script>

document.addEventListener('DOMContentLoaded',function(){

const cards=document.querySelectorAll('.flight-card');
const loadMoreBtn=document.getElementById('loadMoreBtn');
const loader=document.getElementById('loader');

let visibleCount=5;

function showCards(){

cards.forEach((card,index)=>{

if(index<visibleCount){
card.classList.remove('d-none');
}else{
card.classList.add('d-none');
}

});

if(visibleCount>=cards.length){
loadMoreBtn.classList.add('d-none');
}else{
loadMoreBtn.classList.remove('d-none');
}

}

showCards();

loadMoreBtn.addEventListener('click',function(){

loader.classList.remove('d-none');
loadMoreBtn.classList.add('d-none');

setTimeout(()=>{

visibleCount+=5;
showCards();
loader.classList.add('d-none');

},600);

});


document.querySelectorAll('.toggle-segment').forEach(btn=>{

btn.addEventListener('click',function(){

const card=btn.closest('.flight-card');
const extra=card.querySelector('.segment-extra');

if(extra){
extra.classList.toggle('d-none');
btn.innerHTML=extra.classList.contains('d-none')
? 'More Detail ▼'
: 'Less Detail ▲';
}

});

});

});

</script>