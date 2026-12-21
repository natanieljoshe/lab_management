<?php

namespace App\Http\Controllers;

use App\Enums\IssueStatus;
use App\Enums\RepairStatus;
use App\Enums\SuggestionStatus;
use App\Models\LabIssue;
use App\Models\Labs;
use App\Models\Repairs_item;
use App\Models\Suggestion;
use Illuminate\Support\Facades\Schema;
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
        $helpdeskSummary = [
            'pending_repairs' => Schema::hasTable('repairs_items')
                ? Repairs_item::where('status', RepairStatus::PENDING->value)->count()
                : 0,
            'open_issues' => Schema::hasTable('lab_issues')
                ? LabIssue::where('status', IssueStatus::OPEN->value)->count()
                : 0,
            'submitted_suggestions' => Schema::hasTable('suggestions')
                ? Suggestion::where('status', SuggestionStatus::SUBMITTED->value)->count()
                : 0,
        ];

        return view('admin.dashboard', [
            'name' => $admin->name,
            'unit' => $admin->unit->name,
            'helpdeskSummary' => $helpdeskSummary,
        ]);
    }

    public static function labs()
    {
        $labs = Labs::orderBy('name')->get();

        return view('admin.labs', ['labs' => $labs]);
    }

    public function items(Request $request)
    {
        $types = Type::select('id', 'name')->orderBy('name')->get();
        $specification = SpecAttributes::with('specValues:id,spec_attributes_id,value')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        $labs = Labs::select('id', 'name')->orderBy('name')->get();

        $perPage = (int) $request->query('per_page', 15);
        if (!in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $search = trim((string) $request->query('search', ''));
        $labId = $request->query('lab_id');
        $typeId = $request->query('type_id');
        $status = $request->query('status');
        $condition = $request->query('condition');
        $specAttrId = $request->query('spec_attribute_id');
        $specValId = $request->query('spec_value_id');

        // Query Items dengan server-side filter & pagination
        $itemsQuery = Items::with([
            'type:id,name',
            'specSetValues.specAttributes:id,name',
            'desk:id,lab_id,location',
            'desk.lab:id,name',
            'lab:id,name',
            'repairs' => function ($q) {
                $q->whereIn('repairs_items.status', RepairStatus::activeValues());
            },
        ]);

        if ($search !== '') {
            $itemsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('serial_code', 'like', "%{$search}%");
            });
        }
        if ($labId) {
            $itemsQuery->where(function ($q) use ($labId) {
                $q->where('lab_id', $labId)
                    ->orWhereHas('desk', fn ($dq) => $dq->where('lab_id', $labId));
            });
        }
        if ($typeId) {
            $itemsQuery->where('type_id', $typeId);
        }
        if ($status === 'affiliated') {
            $itemsQuery->where(function ($q) {
                $q->whereNotNull('desk_id')->orWhereNotNull('lab_id');
            });
        } elseif ($status === 'unaffiliated') {
            $itemsQuery->whereNull('desk_id')->whereNull('lab_id');
        }
        if ($condition !== null && $condition !== '') {
            if ($condition === 'pending_repair') {
                $itemsQuery->whereHas('repairs', fn ($q) => $q->where('repairs_items.status', RepairStatus::PENDING->value))
                    ->whereDoesntHave('repairs', fn ($q) => $q->whereIn('repairs_items.status', [RepairStatus::IN_PROGRESS->value, RepairStatus::WAITING_EXTERNAL->value]));
            } elseif ($condition === 'under_repair') {
                $itemsQuery->whereHas('repairs', fn ($q) => $q->whereIn('repairs_items.status', [RepairStatus::IN_PROGRESS->value, RepairStatus::WAITING_EXTERNAL->value]));
            } elseif (in_array($condition, ['0', '1'], true)) {
                $itemsQuery->where('condition', (int) $condition)
                    ->whereDoesntHave('repairs', fn ($q) => $q->whereIn('repairs_items.status', RepairStatus::activeValues()));
            }
        }
        if ($specValId) {
            $itemsQuery->whereHas('specSetValues', fn ($q) => $q->where('spec_set_value.id', $specValId));
        } elseif ($specAttrId) {
            $itemsQuery->whereHas('specSetValues', fn ($q) => $q->where('spec_set_value.spec_attributes_id', $specAttrId));
        }

        $items = $itemsQuery->orderBy('name')
            ->paginate($perPage, ['*'], 'items_page')
            ->withQueryString();

        // Query Components dengan server-side filter & pagination
        $componentsQuery = Components::with([
            'type:id,name',
            'specSetValues.specAttributes:id,name',
            'lab:id,name',
            'item:id,name,desk_id,lab_id',
            'item.lab:id,name',
            'item.desk:id,lab_id,location',
            'item.desk.lab:id,name',
            'repairs' => function ($q) {
                $q->whereIn('repairs_items.status', RepairStatus::activeValues());
            },
            'item.repairs' => function ($q) {
                $q->whereIn('repairs_items.status', RepairStatus::activeValues());
            },
        ]);

        if ($search !== '') {
            $componentsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('serial_code', 'like', "%{$search}%");
            });
        }
        if ($labId) {
            $componentsQuery->where(function ($q) use ($labId) {
                $q->where('lab_id', $labId)
                    ->orWhereHas('item', function ($iq) use ($labId) {
                        $iq->where('lab_id', $labId)
                            ->orWhereHas('desk', fn ($dq) => $dq->where('lab_id', $labId));
                    });
            });
        }
        if ($typeId) {
            $componentsQuery->where('type_id', $typeId);
        }
        if ($condition !== null && $condition !== '') {
            if ($condition === 'pending_repair') {
                $componentsQuery->whereHas('repairs', fn ($q) => $q->where('repairs_items.status', RepairStatus::PENDING->value))
                    ->whereDoesntHave('repairs', fn ($q) => $q->whereIn('repairs_items.status', [RepairStatus::IN_PROGRESS->value, RepairStatus::WAITING_EXTERNAL->value]));
            } elseif ($condition === 'under_repair') {
                $componentsQuery->whereHas('repairs', fn ($q) => $q->whereIn('repairs_items.status', [RepairStatus::IN_PROGRESS->value, RepairStatus::WAITING_EXTERNAL->value]));
            } elseif ($condition === 'parent_pending_repair') {
                $componentsQuery->whereHas('item.repairs', fn ($q) => $q->where('repairs_items.status', RepairStatus::PENDING->value));
            } elseif ($condition === 'parent_under_repair') {
                $componentsQuery->whereHas('item.repairs', fn ($q) => $q->whereIn('repairs_items.status', [RepairStatus::IN_PROGRESS->value, RepairStatus::WAITING_EXTERNAL->value]));
            } elseif (in_array($condition, ['0', '1'], true)) {
                $componentsQuery->where('condition', (int) $condition)
                    ->whereDoesntHave('repairs', fn ($q) => $q->whereIn('repairs_items.status', RepairStatus::activeValues()));
            }
        }
        if ($specValId) {
            $componentsQuery->whereHas('specSetValues', fn ($q) => $q->where('spec_set_value.id', $specValId));
        } elseif ($specAttrId) {
            $componentsQuery->whereHas('specSetValues', fn ($q) => $q->where('spec_set_value.spec_attributes_id', $specAttrId));
        }

        $components = $componentsQuery->orderBy('name')
            ->paginate($perPage, ['*'], 'components_page')
            ->withQueryString();

        return view('admin.items', [
            'items' => $items,
            'components' => $components,
            'types' => $types,
            'specification' => $specification,
            'labs' => $labs,
            'perPage' => $perPage,
        ]);
    }
}
