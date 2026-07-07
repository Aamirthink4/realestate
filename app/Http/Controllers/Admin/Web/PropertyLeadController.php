<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\PropertyLead;

class PropertyLeadController extends Controller
{
    public function index(Request $request)
    {
        $leads = PropertyLead::with('property.user')
            ->when($request->search, function ($q) use ($request) {

                $q->where(function ($query) use ($request) {

                    // Lead table fields
                    $query->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('phone', 'like', '%' . $request->search . '%')
                        ->orWhere('email', 'like', '%' . $request->search . '%');
                })
                    // 🔥 Search in Property title
                    ->orWhereHas('property.user', function ($query) use ($request) {
                        $query->where('title', 'like', '%' . $request->search . '%');
                        $query->where('name', 'like', '%' . $request->search . '%')
                            ->orWhere('email', 'like', '%' . $request->search . '%')
                            ->orWhere('phone', 'like', '%' . $request->search . '%');
                    });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax()) {
            return view('admin.realstate.property_lead.partials.table', compact('leads'))->render();
        }

        return view('admin.realstate.property_lead.index', compact('leads'));
    }
}
