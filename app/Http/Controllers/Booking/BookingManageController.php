<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\airlines;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Passenger;
use App\Models\User;
use App\Models\Inquiry;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\FlightsBooking;

class BookingManageController extends Controller
{
    public function index(Request $request) 
{
    $user = auth()->user();
    // 1. Initialize query with eager loading
    // Added 'passengers' to the restricted view to prevent N+1 issues if the view uses them
    $query = FlightsBooking::with(['user']);
    // 2. Apply Role-based Filtering
    if (!$user->hasPermissionTo('manage all bookings')) {
        $query->where('user_id', $user->id);
    }
    // 3. Apply Status Filter (Using 'when' for cleaner conditional logic)
    $query->when($request->filled('booking_status'), function ($q) use ($request) {
        return $q->where('status', $request->query('booking_status'));
    });
    // 4. Finalize and Fetch
    $tickets = $query->latest()->get();
    return view('backend.bookings.booking-list', compact('tickets'));
}
    

    public function viewTicket($id){
        $ticket=Ticket::with('passengers')->find($id);

        return view('backend/bookings/ticket-view',compact('ticket'));

    }

    public function editTicket($id){
        $ticket=Ticket::with('passengers')->findorfail($id);
        return view('backend/bookings/ticket-edit',compact('ticket'));
    }

    public function updatePassengers(Request $request, $id)
    {
        $passengerData = $request->only(['title', 'name', 'surname']);
        $ticket=Ticket::find($id);
        foreach ($passengerData['title'] as $index => $title) {
            $passengerId = $request->input('passenger_ids')[$index];
            $ticket->passengers()->where('id', $passengerId)->update([
                'title' => $title,
                'name' => $passengerData['name'][$index],
                'surname' => $passengerData['surname'][$index],
            ]);
        }
    
        return redirect()->route('/booking-list')->with('success','Passengers data updated');

    }

    public function cancelbooking($id){
        $user=auth()->user();
        $ticket = Ticket::findOrFail($id);

        if (!($user->hasPermissionTo('manage all bookings') || $ticket->user_id === $user->id)) {
            return redirect()->back()->with('error', 'You are not authorized to  this .');
        }
       
        // Check if the ticket is already cancelled
        if ($ticket->ticket_status == 'cancelled') {
            return redirect()->route('/booking-list')->with('error', 'Ticket is already cancelled');
        }
    
        // Update the ticket status to 'cancelled'
        $ticket->ticket_status = 'cancelled';
        $ticket->save();
    
        return redirect()->route('/booking-list')->with('success', 'Booking cancelled');
    }
    
    public function bookingInquiry($id = null)
    {
        // Get the authenticated user ID
        $authUserId = Auth::id();
    
        if ($id) {
            // Fetch the inquiry by ID with the 'viewedBy' relationship
            $inquiries = Inquiry::with('viewedBy')->find($id);
    
            if ($inquiries) {
                // Set the status to 'inactive'
                $inquiries->status = 'inactive';
    
                // Set the 'view_by' column to the authenticated user's ID
                $inquiries->view_by = $authUserId;
    
                // Save the changes
                $inquiries->save();
            }
            $query=$inquiries;
            return view('backend/bookings/inquiries/inquiry-single', compact('query'));
        } else {
            // Fetch all inquiries with the 'viewedBy' relationship
            $inquiries = Inquiry::with('viewedBy')->orderBy('created_at')->get();
    
            return view('backend/bookings/inquiries/inquiry-list', compact('inquiries'));
        }
    }
    
    public function bookingInquiryUpdate(Request $request,$id){
        $request->validate([
            'comment' => 'sometimes|string|nullable',
        
        ]);
        $inquiry=Inquiry::findOrfail($id);
        $inquiry->comment=$request->input('comment');
        $inquiry->view_by=Auth::id();
        $inquiry->save();
        return redirect()->route('booking-inquiry')->with('success','Inquiry Updated Successfully');
    }
    
}
