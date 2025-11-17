<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // 🚫 Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ✅ Define permissions
        $permissions = [
            // Company permissions
            'manage_company_profile',
            'invite_company_users',
            'view_company_dashboard',

            // Permit system
            'create_permits',
            'view_permits',
            'approve_permits',

            // Finance system
            'view_invoices',
            'download_receipts',

            // Document management (EDMS)
            'upload_documents',
            'delete_documents',
            'view_documents',

            // Certificate system
            'request_certificates',
            'view_certificates',

            // 📌 Leave room for more...
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ✅ Define roles
        $roles = [
            'admin', // Superuser — full access
            'staff', // General internal staff
            'accountPermissions',//Think about him

            // Company-scoped roles
            'company_admin',
            'permit_officer',
            'finance_officer',
            'document_manager',
            'viewer',
        ];

        foreach ($roles as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName]);

            // 🎯 Assign permissions based on role
            switch ($roleName) {
                case 'admin':
                    $role->syncPermissions(Permission::all());
                    break;

                case 'staff':
                    $role->syncPermissions([
                        'view_company_dashboard',
                        'view_permits',
                        'approve_permits',
                        'view_invoices',
                        'view_certificates',
                        'view_documents',
                    ]);
                    break;



                case 'company_admin':
                    $role->syncPermissions([
                        'manage_company_profile',
                        'invite_company_users',
                        'view_company_dashboard',
                        'create_permits',
                        'view_permits',
                        'view_invoices',
                        'download_receipts',
                        'upload_documents',
                        'view_documents',
                        'request_certificates',
                        'view_certificates',
                    ]);
                    break;

                case 'permit_officer':
                    $role->syncPermissions([
                        'create_permits',
                        'view_permits',
                    ]);
                    break;

                case 'finance_officer':
                    $role->syncPermissions([
                        'view_invoices',
                        'download_receipts',
                    ]);
                    break;

                case 'document_manager':
                    $role->syncPermissions([
                        'upload_documents',
                        'delete_documents',
                        'view_documents',
                    ]);
                    break;

                case 'viewer':
                    $role->syncPermissions([
                        'view_company_dashboard',
                        'view_documents',
                        'view_permits',
                        'view_certificates',
                    ]);
                    break;
            }
        }

        echo "✅ Roles and permissions seeded successfully.\n";
    }
}
