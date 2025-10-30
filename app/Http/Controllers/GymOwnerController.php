<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\GymOwnerInvitationMail;
use Illuminate\Support\Str;
use App\Models\Invitation;
class GymOwnerController extends Controller
{
    // Method to display all gym owners
    public function index()
    {
        // Fetch all users with the 'gym owner' role
        $gymOwners = User::role('gym owner')->get();

        // Pass the gym owners to the view
        return view('admin.gym_owners.index', compact('gymOwners'));
    }

    public function ajax(Request $request)
    {
        
        if ($request->ajax()) {
            // Fetch users from the database (adjust as needed for your application)
            $users = User::select('id', 'name', 'email', 'status', 'created_at');  // You can adjust the columns as per your needs
            return DataTables::of($users)
                ->addColumn('created_at', function($row) {
                    // Format the 'created_at' date within DataTables
                    return Carbon::parse($row->created_at)->format('M j, Y'); // Adjust the format as needed
                })
                ->addColumn('action', function($row) {
                    // Add actions like Edit, Delete buttons here
                    return '<button class="btn btn-info">Edit</button> 
                            <button class="btn btn-danger">Delete</button>';
                })
                ->make(true);
        }
    }

    
    public function create()
    {
        // Return the view with the form to create a gym owner
        return view('admin.create_gym_owner');
    }

    public function inviteGymOwner(Request $request)
    {
        // Validate email
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email'
        ]);

        // Create the user with status 'pending'
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt(Str::random(16)), // Temporary random password
            'status' => 'pending', // Set status as 'pending'
        ]);
        
        // Create a unique token for the invitation
        $token = Str::random(60);

        
        // Set expiration time (e.g., 24 hours)
        $expiresAt = Carbon::now()->addHours(24);

        // Store invitation in the database
        Invitation::create([
            'email' => $request->email,
            'token' => $token,
            'expires_at' => $expiresAt,
        ]);

        // Send invitation email
        Mail::to($request->email)->send(new GymOwnerInvitationMail($token));

        return response()->json(['message' => 'Invitation sent']);
    }
}
