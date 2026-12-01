<?php

namespace App\Http\Controllers;

use App\Models\Labs;
use App\Models\Type;
use App\Models\Items;
use App\Models\Components;
use Illuminate\Http\Request;
use App\Models\SpecAttributes;
use Database\Seeders\specification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class AdminController extends Controller
{
    // user dengan unit_id selain mahasiswa biasa 

    public static function dashboard()
    {
        $admin = Auth::user();
        return view('admin.dashboard', ['name' => $admin->name, 'unit' => $admin->unit->name]);
    }

    public static function labs()
    {
        $labs = Labs::orderBy('name')->get();

        return view('admin.labs', ['labs' => $labs]);
    }

    public function items(Request $request)
    {
        $types = Type::select('id', 'name')->orderBy('name')->get();
        $specification = SpecAttributes::with('specValues:id,spec_attribute_id,value')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        $labs = Labs::select('id', 'name')->orderBy('name')->get();

        // Load semua items dengan eager loading lengkap (termasuk lab) agar bebas N+1
        $items = Items::with([
            'type:id,name',
            'specSetValues.specAttributes:id,name',
            'desk:id,lab_id,location',
            'desk.lab:id,name',
            'lab:id,name',
            'repairs' => function ($q) {
                $q->whereIn('repairs_items.status', [0, 1]);
            },
        ])->orderBy('name')->get();

        // Load semua components dengan eager loading lengkap (termasuk lab & item.lab) agar bebas N+1
        $components = Components::with([
            'type:id,name',
            'specSetValues.specAttributes:id,name',
            'lab:id,name',
            'item:id,name,desk_id,lab_id',
            'item.lab:id,name',
            'item.desk:id,lab_id,location',
            'item.desk.lab:id,name',
            'repairs' => function ($q) {
                $q->whereIn('repairs_items.status', [0, 1]);
            },
            'item.repairs' => function ($q) {
                $q->whereIn('repairs_items.status', [0, 1]);
            },
        ])->orderBy('name')->get();

        return view('admin.items', [
            'items' => $items,
            'components' => $components,
            'types' => $types,
            'specification' => $specification,
            'labs' => $labs,
        ]);
    }
}
