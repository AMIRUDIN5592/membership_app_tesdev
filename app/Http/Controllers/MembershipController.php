<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MembershipType;
use App\Models\UserMembership;

class MembershipController extends Controller
{
    public function select()
    {
        $membershipTypes = MembershipType::all();
        return view('membership.select', compact('membershipTypes'));
    }

    public function choose(Request $request)
    {
        $request->validate([
            'membership_type_id' => 'required|exists:membership_types,id'
        ]);

        $user = auth()->user();
        $membershipType = MembershipType::findOrFail($request->membership_type_id);
        $currentMembership = $user->membershipType;

        // Check if user is trying to select the same membership
        if ($currentMembership && $currentMembership->id == $membershipType->id) {
            return redirect()->route('membership.upgrade')->with('error', 'You are already subscribed to this plan.');
        }

        // Deactivate current membership if exists
        if ($currentMembership) {
            UserMembership::where('user_id', $user->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);
        }

        // Update user's membership
        $user->membership_type_id = $membershipType->id;
        $user->save();

        // Create new membership record
        UserMembership::create([
            'user_id' => $user->id,
            'membership_type_id' => $membershipType->id,
            'start_date' => now(),
            'end_date' => now()->addYear(),
            'is_active' => true
        ]);

        // Determine appropriate success message
        $action = 'selected';
        if ($currentMembership) {
            if ($membershipType->price > $currentMembership->price) {
                $action = 'upgraded to';
            } elseif ($membershipType->price < $currentMembership->price) {
                $action = 'downgraded to';
            } else {
                $action = 'switched to';
            }
        }

        return redirect()->route('dashboard')->with('success', "Successfully {$action} {$membershipType->name}!");
    }

    public function upgrade()
    {
        $membershipTypes = MembershipType::all();
        $currentMembership = auth()->user()->membershipType;
        return view('membership.upgrade', compact('membershipTypes', 'currentMembership'));
    }
}
