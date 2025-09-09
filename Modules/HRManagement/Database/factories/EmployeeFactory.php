<?php

namespace Modules\HRManagement\Database\factories;

use Illuminate\Support\Str;
use Modules\AccessManagement\Entities\Role;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Employee::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $firstNames = ['John', 'Jane', 'Ahmed', 'Fatima', 'Mohamed'];
        $lastNames = ['Doe', 'Smith', 'Benali', 'Zahra', 'Khalid'];
        $nationalities = ['Moroccan', 'French', 'Spanish', 'Tunisian'];
        $maritalStatuses = ['single', 'married', 'divorced'];
        $sexes = ['male', 'female'];

        $department = Department::inRandomOrder()->first() ?? Department::factory()->create(['name' => $this->faker->word()]);

        $role = Role::where('name', 'human-resource')->first() ?? Role::factory()->create(['name' => 'human-resource']);

        return [
            'last_name' => $this->faker->randomElement($lastNames),
            'first_name' => $this->faker->randomElement($firstNames),
            'phone' => $this->faker->phoneNumber(),
            'birthday' => $this->faker->dateTimeBetween('-40 years', '-20 years')->format('Y-m-d'),
            'email' => $this->faker->unique()->safeEmail(),
            'department_id' => $department->id,
            'roles' => [Role::where('name', 'human-resource')->first()->id ?? Role::factory()->create(['name' => 'human-resource'])->id],
            'matricule' => $this->faker->unique()->numerify('EMP####'),
            'cnss_number' => $this->faker->unique()->numerify('CNSS#####'),
            'ifu' => $this->faker->unique()->numerify('IFU#####'),
            'marital_status' => $this->faker->randomElement($maritalStatuses),
            'sex' => $this->faker->randomElement($sexes),
            'address' => $this->faker->address(),
            'seniority' => $this->faker->numberBetween(1, 20),
            //'picture_path' => 'pictures/' . Str::slug($this->faker->name()) . '.jpg',
            'nationality' => $this->faker->randomElement($nationalities),
            'contact_person' => $this->faker->name(),
            'active' => true,
            'system_access' => true,
        ];
    }

    /**
     * Configure l'état pour un employé féminin.
     */
    public function female()
    {
        return $this->state(fn (array $attributes) => [
            'sex' => 'female',
            'marital_status' => $this->faker->randomElement(['single', 'married']),
        ]);
    }

    /**
     * Configure l'état pour un employé masculin.
     */
    public function male()
    {
        return $this->state(fn (array $attributes) => [
            'sex' => 'male',
            'marital_status' => $this->faker->randomElement(['single', 'married', 'divorced']),
        ]);
    }
}

