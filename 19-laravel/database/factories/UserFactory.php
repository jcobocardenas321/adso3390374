<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * URLs de fotos ya utilizadas durante el seeding actual.
     *
     * @var array<int, string>
     */
    protected static array $usedPhotos = [];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Buscamos un registro cuya foto aún no se haya descargado
        $attempts = 0;
        do {
            $response = Http::get('https://randomuser.me/api/?nat=us,es,mx,gb,fr,ca')->json();
            $person = $response['results'][0];
            $photoUrl = $person['picture']['large'];
            $attempts++;
        } while (in_array($photoUrl, static::$usedPhotos, true) && $attempts < 10);

        static::$usedPhotos[] = $photoUrl;

        $gender = $person['gender'] === 'male' ? 'Male' : 'Female';
        $firstName = $person['name']['first'];
        $lastName = $person['name']['last'];
        $fullname = $firstName . ' ' . $lastName;

        // Limpiamos el primer nombre (sin espacios ni tildes) y le agregamos 3 dígitos + @mail.com
        $cleanFirstName = Str::slug($firstName, '');
        $email = fake()->unique()->numerify($cleanFirstName . '###@mail.com');

        // Generar un nombre numérico largo (ej: 7541663829.jpg)
        $filename = fake()->numerify('##########') . '.jpg';

        $imageContent = Http::get($photoUrl)->body();
        $destinationPath = public_path('images/' . $filename);

        if (!File::exists(public_path('images'))) {
            File::makeDirectory(public_path('images'), 0755, true);
        }

        File::put($destinationPath, $imageContent);

        return [
            'document'          => fake()->numerify('75########'),
            'fullname'          => $fullname,
            'gender'            => $gender,
            'birthdate'         => fake()->dateTimeBetween('1974-01-01', '2004-12-31')->format('Y-m-d'),
            'email'             => $email,
            'phone'             => fake()->numerify('320#######'),
            'photo'             => 'images/' . $filename,
            'email_verified_at' => now(),
            'password'          => bcrypt('12345'), // password
            'remember_token'    => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}