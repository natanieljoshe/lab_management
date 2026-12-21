<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Permission_group;
use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissionStructure = [
            'Booking System' => [
                ['name' => 'View Booking Form', 'route' => 'user.booking.form', 'action' => 'GET'],
                ['name' => 'Submit Booking Request', 'route' => 'user.booking.request', 'action' => 'POST'],
            ],
            'Helpdesk System' => [
                ['name' => 'View Helpdesk Form', 'route' => 'user.helpdesk.index', 'action' => 'GET'],
                ['name' => 'View Active Lab Issues', 'route' => 'user.helpdesk.activeIssues', 'action' => 'GET'],
                ['name' => 'Submit Repair Request', 'route' => 'user.helpdesk.repair.store', 'action' => 'POST'],
                ['name' => 'Cancel Pending Repair Item', 'route' => 'user.helpdesk.repair.cancel', 'action' => 'PATCH'],
                ['name' => 'Submit Lab Issue', 'route' => 'user.helpdesk.issue.store', 'action' => 'POST'],
                ['name' => 'View Lab Issue Detail', 'route' => 'user.helpdesk.issue.detail', 'action' => 'GET'],
                ['name' => 'Reply Lab Issue', 'route' => 'user.helpdesk.issue.reply', 'action' => 'POST'],
                ['name' => 'Close Resolved Lab Issue', 'route' => 'user.helpdesk.issue.close', 'action' => 'PATCH'],
                ['name' => 'Submit Suggestion', 'route' => 'user.helpdesk.suggestion.store', 'action' => 'POST'],
                ['name' => 'View Helpdesk History', 'route' => 'user.helpdesk.history', 'action' => 'GET'],
            ],
            'Public Resources' => [
                ['name' => 'View Labs List', 'route' => 'user.get.labs', 'action' => 'GET'],
                ['name' => 'View All Items', 'route' => 'user.get.items', 'action' => 'GET'],
                ['name' => 'View Items By Lab', 'route' => 'user.get.items.by.lab', 'action' => 'GET'],
            ],
            'Admin Dashboard' => [
                ['name' => 'View Admin Dashboard', 'route' => 'admin.dashboard', 'action' => 'GET'],
            ],
            'Laboratory Management' => [
                ['name' => 'Admin View Labs', 'route' => 'admin.labs', 'action' => 'GET'],
                ['name' => 'Admin List Labs Data', 'route' => 'admin.labs.list', 'action' => 'GET'],
                ['name' => 'View Lab Desks', 'route' => 'admin.labs.desks', 'action' => 'GET'],
                ['name' => 'Update Desk Location', 'route' => 'admin.labs.desks.update.location', 'action' => 'POST'],
                ['name' => 'Batch Create Desks', 'route' => 'admin.labs.desks.batch.create', 'action' => 'POST'],
                ['name' => 'Batch Delete Desks', 'route' => 'admin.labs.desks.batch.delete', 'action' => 'POST'],
                ['name' => 'Store Items to Desk', 'route' => 'admin.desks.store.items', 'action' => 'POST'],
            ],
            'Item & Inventory Management' => [
                ['name' => 'Admin View Items', 'route' => 'admin.items', 'action' => 'GET'],
                ['name' => 'Create Single Item', 'route' => 'admin.items.create', 'action' => 'POST'],
                ['name' => 'Create Item Set', 'route' => 'admin.items.set.create', 'action' => 'POST'],
                ['name' => 'Get Item Filters', 'route' => 'admin.items.filters', 'action' => 'GET'],
                ['name' => 'Get Unaffiliated Items', 'route' => 'admin.items.unaffiliated', 'action' => 'GET'],
                ['name' => 'View Item Details', 'route' => 'admin.items.details', 'action' => 'GET'],
                ['name' => 'View Component Details', 'route' => 'admin.components.details', 'action' => 'GET'],
                ['name' => 'Update Item Condition', 'route' => 'admin.items.updateCondition', 'action' => 'PATCH'],
                ['name' => 'Update Component Condition', 'route' => 'admin.items.updateComponentCondition', 'action' => 'PATCH'],
                ['name' => 'Attach Item to Desk', 'route' => 'admin.items.attachToDesk', 'action' => 'POST'],
            ],
            'Repair Management' => [
                ['name' => 'View Repairs Index', 'route' => 'admin.repairs.index', 'action' => 'GET'],
                ['name' => 'View Repairs List', 'route' => 'admin.repairs', 'action' => 'GET'],
                ['name' => 'Update Repair Status', 'route' => 'admin.repairs.updateStatus', 'action' => 'PATCH'],
                ['name' => 'Apply/Report Repair', 'route' => 'admin.items.repair', 'action' => 'POST'],
            ],
            'Lab Issue Management' => [
                ['name' => 'View Lab Issues List', 'route' => 'admin.lab-issues.index', 'action' => 'GET'],
                ['name' => 'View Lab Issue Details', 'route' => 'admin.lab-issues.show', 'action' => 'GET'],
                ['name' => 'Respond to Lab Issue', 'route' => 'admin.lab-issues.respond', 'action' => 'POST'],
                ['name' => 'Update Lab Issue Status', 'route' => 'admin.lab-issues.updateStatus', 'action' => 'PATCH'],
            ],
            'Suggestion Management' => [
                ['name' => 'View Suggestions List', 'route' => 'admin.suggestions.index', 'action' => 'GET'],
                ['name' => 'View Suggestion Details', 'route' => 'admin.suggestions.show', 'action' => 'GET'],
                ['name' => 'Review Suggestion', 'route' => 'admin.suggestions.review', 'action' => 'PATCH'],
            ],
            'Access Management' => [
                ['name' => 'View Permissions', 'route' => 'admin.permissions', 'action' => 'GET'],
                ['name' => 'Update User Permissions', 'route' => 'admin.permissions.update', 'action' => 'POST'],
                ['name' => 'View Roles', 'route' => 'admin.roles', 'action' => 'GET'],
                ['name' => 'Update User Roles', 'route' => 'admin.roles.update', 'action' => 'POST'],
                ['name' => 'Create Unit', 'route' => 'admin.units.create', 'action' => 'POST'],
            ],
            'Matkul Management' => [
                ['name' => 'View Matkul', 'route' => 'admin.matkul', 'action' => 'GET'],
                ['name' => 'Create Matkul', 'route' => 'admin.matkul.store', 'action' => 'POST'],
                ['name' => 'Update Matkul', 'route' => 'admin.matkul.update', 'action' => 'PUT'],
                ['name' => 'Delete Matkul', 'route' => 'admin.matkul.destroy', 'action' => 'DELETE'],
            ],
            'Matkul Config Management' => [
                ['name' => 'View Matkul Config', 'route' => 'admin.matkul.configs.show', 'action' => 'GET'],
                ['name' => 'Create Matkul Config', 'route' => 'admin.matkul.configs.store', 'action' => 'POST'],
                ['name' => 'Update Matkul Config', 'route' => 'admin.matkul.configs.update', 'action' => 'PUT'],
                ['name' => 'Delete Matkul Config', 'route' => 'admin.matkul.configs.destroy', 'action' => 'DELETE'],
                ['name' => 'Copy Matkul Config', 'route' => 'admin.matkul.configs.copy', 'action' => 'POST'],
            ],
            'Repository Management' => [
                ['name' => 'View Repository', 'route' => 'admin.repository', 'action' => 'GET'],
                ['name' => 'Create Folder', 'route' => 'admin.repository.folder.create', 'action' => 'POST'],
                ['name' => 'Upload File', 'route' => 'admin.repository.upload', 'action' => 'POST'],
                ['name' => 'Rename Folder', 'route' => 'admin.repository.folder.rename', 'action' => 'PUT'],
                ['name' => 'Rename File', 'route' => 'admin.repository.file.rename', 'action' => 'PUT'],
                ['name' => 'Delete Folder', 'route' => 'admin.repository.folder.delete', 'action' => 'DELETE'],
                ['name' => 'Delete File', 'route' => 'admin.repository.file.delete', 'action' => 'DELETE'],
                ['name' => 'Download File', 'route' => 'admin.repository.file.download', 'action' => 'GET'],
                ['name' => 'Move Folder', 'route' => 'admin.repository.folder.move', 'action' => 'PUT'],
                ['name' => 'Move File', 'route' => 'admin.repository.file.move', 'action' => 'PUT'],
                ['name' => 'Get Folder Files', 'route' => 'admin.repository.folder.files', 'action' => 'GET'],
            ],
            'Module Management' => [
                ['name' => 'View All Modules', 'route' => 'admin.modules', 'action' => 'GET'],
                ['name' => 'View Matkul Modules', 'route' => 'admin.matkul.modules', 'action' => 'GET'],
                ['name' => 'Create Module', 'route' => 'admin.matkul.modules.store', 'action' => 'POST'],
                ['name' => 'Update Module', 'route' => 'admin.matkul.modules.update', 'action' => 'PUT'],
                ['name' => 'Delete Module', 'route' => 'admin.matkul.modules.destroy', 'action' => 'DELETE'],
            ],
        ];

        $allCreatedPermissions = [];

        foreach ($permissionStructure as $groupName => $routes) {
            $group = Permission_group::updateOrCreate(
                ['name' => $groupName],
                ['description' => "Permissions related to $groupName"]
            );

            foreach ($routes as $routeData) {
                $permission = Permission::updateOrCreate(
                    ['route' => $routeData['route']],
                    [
                        'name' => $routeData['name'],
                        'action' => $routeData['action'],
                        'permission_group_id' => $group->id,
                    ]
                );

                $allCreatedPermissions[] = $permission->id;
            }
        }

        Permission::whereIn('route', [
            'user.helpdesk.feedback.store',
            'user.helpdesk.feedback.detail',
            'admin.feedbacks.index',
            'admin.feedbacks.show',
            'admin.feedbacks.respond',
            'admin.feedbacks.assign',
            'admin.feedbacks.updateStatus',
        ])->delete();
        Permission_group::where('name', 'Feedback Management')
            ->whereDoesntHave('permissions')
            ->delete();

        $adminUnit = Unit::where('name', 'ADMIN')->first();
        if (! $adminUnit) {
            $this->command->warn('Unit ADMIN not found; permissions created but not assigned.');
            return;
        }
        $adminUnit->permissions()->syncWithoutDetaching($allCreatedPermissions);
        $this->command->info('All permissions assigned to ADMIN Unit.');
    }
}
