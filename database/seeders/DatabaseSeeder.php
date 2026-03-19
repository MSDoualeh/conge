<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $roles = [
            'super_admin', 'admin_rh', 'agent_rh',
            'chef_service', 'chef_rh', 'daf', 'employe'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Create departments
        $dg = Department::create(['name' => 'Direction Générale', 'code' => 'DG', 'type' => 'direction']);
        $daf = Department::create(['name' => 'Direction Administrative et Financière', 'code' => 'DAF', 'type' => 'direction', 'parent_id' => $dg->id]);
        $drh = Department::create(['name' => 'Direction des Ressources Humaines', 'code' => 'DRH', 'type' => 'direction', 'parent_id' => $dg->id]);
        $si = Department::create(['name' => 'Service Informatique', 'code' => 'SI', 'type' => 'service', 'parent_id' => $dg->id]);
        $sc = Department::create(['name' => 'Service Comptabilité', 'code' => 'SC', 'type' => 'service', 'parent_id' => $daf->id]);

        // Create users
        $superAdmin = User::create([
            'name' => 'Super Administrateur',
            'email' => 'admin@conge.app-adr.com',
            'password' => Hash::make('Admin@2024!'),
            'active' => true,
        ]);
        $superAdmin->assignRole('super_admin');

        $adminRh = User::create([
            'name' => 'Administrateur RH',
            'email' => 'admin.rh@conge.app-adr.com',
            'password' => Hash::make('Admin@2024!'),
            'department_id' => $drh->id,
            'active' => true,
        ]);
        $adminRh->assignRole('admin_rh');

        $agentRh = User::create([
            'name' => 'Agent RH',
            'email' => 'agent.rh@conge.app-adr.com',
            'password' => Hash::make('Agent@2024!'),
            'department_id' => $drh->id,
            'active' => true,
        ]);
        $agentRh->assignRole('agent_rh');

        $chefService = User::create([
            'name' => 'Chef Service Informatique',
            'email' => 'chef.si@conge.app-adr.com',
            'password' => Hash::make('Chef@2024!'),
            'department_id' => $si->id,
            'active' => true,
        ]);
        $chefService->assignRole('chef_service');

        $chefRh = User::create([
            'name' => 'Chef Service RH',
            'email' => 'chef.rh@conge.app-adr.com',
            'password' => Hash::make('Chef@2024!'),
            'department_id' => $drh->id,
            'active' => true,
        ]);
        $chefRh->assignRole('chef_rh');

        $dafUser = User::create([
            'name' => 'Directeur Administratif et Financier',
            'email' => 'daf@conge.app-adr.com',
            'password' => Hash::make('Daf@2024!'),
            'department_id' => $daf->id,
            'active' => true,
        ]);
        $dafUser->assignRole('daf');

        $employe = User::create([
            'name' => 'Employé Test',
            'email' => 'employe@conge.app-adr.com',
            'password' => Hash::make('Employe@2024!'),
            'department_id' => $si->id,
            'active' => true,
        ]);
        $employe->assignRole('employe');

        // Create employees
        Employee::create([
            'matricule' => 'EMP-001',
            'first_name' => 'Ahmed',
            'last_name' => 'BENALI',
            'email' => 'ahmed.benali@example.com',
            'phone' => '0555123456',
            'position' => 'Développeur Web',
            'department_id' => $si->id,
            'user_id' => $employe->id,
            'hire_date' => '2020-01-15',
            'annual_leave_balance' => 30,
            'remaining_leave_balance' => 25,
            'gender' => 'M',
        ]);

        Employee::create([
            'matricule' => 'EMP-002',
            'first_name' => 'Fatima',
            'last_name' => 'MEZIANE',
            'email' => 'fatima.meziane@example.com',
            'phone' => '0555654321',
            'position' => 'Comptable',
            'department_id' => $sc->id,
            'hire_date' => '2019-03-10',
            'annual_leave_balance' => 30,
            'remaining_leave_balance' => 30,
            'gender' => 'F',
        ]);

        Employee::create([
            'matricule' => 'EMP-003',
            'first_name' => 'Karim',
            'last_name' => 'OULD HAMOU',
            'email' => 'karim.oulhamou@example.com',
            'phone' => '0555789012',
            'position' => 'Responsable RH',
            'department_id' => $drh->id,
            'hire_date' => '2018-06-01',
            'annual_leave_balance' => 30,
            'remaining_leave_balance' => 10,
            'gender' => 'M',
        ]);

        // Create leave types
        LeaveType::create(['name' => 'Congé Annuel', 'code' => 'CA', 'description' => 'Congé annuel déductible du solde', 'deductible' => true, 'justification_required' => false, 'max_days' => 30, 'color' => '#28a745']);
        LeaveType::create(['name' => 'Congé Administratif', 'code' => 'CADM', 'description' => 'Congé administratif', 'deductible' => true, 'justification_required' => false, 'color' => '#007bff']);
        LeaveType::create(['name' => 'Congé Maladie', 'code' => 'CM', 'description' => 'Congé maladie - justificatif médical obligatoire', 'deductible' => false, 'justification_required' => true, 'color' => '#dc3545']);
        LeaveType::create(['name' => 'Congé Maternité', 'code' => 'CMAT', 'description' => 'Congé maternité', 'deductible' => false, 'justification_required' => true, 'max_days' => 98, 'color' => '#e83e8c']);
        LeaveType::create(['name' => 'Congé Exceptionnel', 'code' => 'CE', 'description' => 'Congé pour événements familiaux exceptionnels', 'deductible' => false, 'justification_required' => true, 'max_days' => 5, 'color' => '#fd7e14']);
        LeaveType::create(['name' => "Permission d'Absence", 'code' => 'PA', 'description' => "Permission d'absence courte durée", 'deductible' => false, 'justification_required' => false, 'max_days' => 3, 'color' => '#6f42c1']);
        LeaveType::create(['name' => 'Congé Sans Solde', 'code' => 'CSS', 'description' => 'Congé sans rémunération', 'deductible' => false, 'justification_required' => true, 'color' => '#6c757d']);

        // Create holidays
        $holidays = [
            ['name' => 'Jour de l\'An', 'date' => '2024-01-01', 'recurring' => true],
            ['name' => 'Yennayer (Nouvel An Amazigh)', 'date' => '2024-01-12', 'recurring' => true],
            ['name' => 'Fête du Travail', 'date' => '2024-05-01', 'recurring' => true],
            ['name' => 'Fête de l\'Indépendance', 'date' => '2024-07-05', 'recurring' => true],
            ['name' => 'Fête de la Révolution', 'date' => '2024-11-01', 'recurring' => true],
            ['name' => 'Aïd El-Fitr 2025', 'date' => '2025-03-30', 'recurring' => false],
            ['name' => 'Aïd El-Fitr 2025 (2ème jour)', 'date' => '2025-03-31', 'recurring' => false],
            ['name' => 'Aïd El-Adha 2025', 'date' => '2025-06-06', 'recurring' => false],
            ['name' => 'Mawlid Annabawi 2025', 'date' => '2025-09-04', 'recurring' => false],
        ];

        foreach ($holidays as $holiday) {
            Holiday::create($holiday);
        }

        // App settings
        $settings = [
            'institution_name' => 'Organisation',
            'institution_subtitle' => 'Service des Ressources Humaines',
            'address' => 'Adresse de l\'institution, Wilaya, Algérie',
            'phone' => '+213 XX XX XX XX',
            'email' => 'rh@organisation.dz',
            'primary_color' => '#1a5276',
            'footer_text' => 'Document officiel - Toute modification est interdite',
            'mail_from_name' => 'Gestion des Congés',
            'mail_from_address' => 'noreply@conge.app-adr.com',
        ];

        foreach ($settings as $key => $value) {
            AppSetting::set($key, $value);
        }
    }
}
