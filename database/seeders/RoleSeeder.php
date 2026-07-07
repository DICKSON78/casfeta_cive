<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * CASFETA Fellowship Roles: Mwenyekiti, Katibu, Mwanafunzi
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Mwanafunzi',
                'slug' => 'mwanachama', // Keep slug for compatibility
                'description' => 'Student Member - Basic view permissions for fellowship activities',
                'permissions' => [
                    'view_dashboard',
                    'view_events',
                    'view_own_profile',
                    'update_own_profile',
                    'view_elimu',
                    'create_elimu',
                ],
            ],
            [
                'name' => 'Katibu',
                'slug' => 'mhasibu', // Keep slug for compatibility
                'description' => 'Secretary - Administrative and financial management',
                'permissions' => [
                    'view_dashboard',
                    'view_analytics',
                    'view_incomes',
                    'create_incomes',
                    'update_incomes',
                    'delete_incomes',
                    'export_incomes',
                    'view_expenses',
                    'create_expenses',
                    'update_expenses',
                    'delete_expenses',
                    'export_expenses',
                    'view_income_categories',
                    'create_income_categories',
                    'update_income_categories',
                    'delete_income_categories',
                    'view_expense_categories',
                    'create_expense_categories',
                    'update_expense_categories',
                    'delete_expense_categories',
                    'view_financial_reports',
                    'generate_financial_reports',
                    'export_financial_reports',
                    'view_requests',
                    'create_requests',
                    'update_requests',
                    'view_events',
                    'create_events',
                    'update_events',
                    'view_members',
                    'create_members',
                    'update_members',
                    'view_attendance',
                    'create_attendance',
                    'update_attendance',
                    'view_contributions',
                    'create_contributions',
                    'update_contributions',
                    'view_elimu',
                    'create_elimu',
                    'approve_elimu',
                    'view_own_profile',
                    'update_own_profile',
                ],
            ],
            [
                'name' => 'Mwenyekiti',
                'slug' => 'mchungaji', // Keep slug for compatibility
                'description' => 'Chairperson - Full administrative permissions for CASFETA fellowship',
                'permissions' => [
                    'view_dashboard',
                    'view_analytics',
                    'view_incomes',
                    'create_incomes',
                    'update_incomes',
                    'delete_incomes',
                    'export_incomes',
                    'view_expenses',
                    'create_expenses',
                    'update_expenses',
                    'delete_expenses',
                    'export_expenses',
                    'view_income_categories',
                    'create_income_categories',
                    'update_income_categories',
                    'delete_income_categories',
                    'view_expense_categories',
                    'create_expense_categories',
                    'update_expense_categories',
                    'delete_expense_categories',
                    'view_financial_reports',
                    'generate_financial_reports',
                    'export_financial_reports',
                    'view_members',
                    'create_members',
                    'update_members',
                    'delete_members',
                    'export_members',
                    'view_users',
                    'create_users',
                    'update_users',
                    'delete_users',
                    'view_roles',
                    'create_roles',
                    'update_roles',
                    'delete_roles',
                    'view_events',
                    'create_events',
                    'update_events',
                    'delete_events',
                    'view_requests',
                    'create_requests',
                    'update_requests',
                    'delete_requests',
                    'approve_requests',
                    'reject_requests',
                    'view_attendance',
                    'create_attendance',
                    'update_attendance',
                    'delete_attendance',
                    'view_contributions',
                    'create_contributions',
                    'update_contributions',
                    'delete_contributions',
                    'view_elimu',
                    'create_elimu',
                    'update_elimu',
                    'delete_elimu',
                    'approve_elimu',
                    'view_settings',
                    'update_settings',
                    'access_system_settings',
                    'view_audit_logs',
                    'manage_backup',
                    'view_own_profile',
                    'update_own_profile',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }

        $this->command->info('CASFETA Roles seeded successfully!');
    }
}
