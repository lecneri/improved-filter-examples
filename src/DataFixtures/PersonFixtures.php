<?php

namespace App\DataFixtures;

use Faker\Factory;
use App\Entity\Person;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;

class PersonFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();
        for ($i = 0; $i < 100; $i++) {
            $person = new Person();
            $person->setName('Person ' . $i);
            $birthDate = $faker->dateTimeBetween('-80 years', '-18 years');
            $age = (int)$birthDate->diff(new \DateTime())->y;
            $person->setAge($age);
            $person->setBirth($birthDate);
            $manager->persist($person);
        }

        $manager->flush();
    }
}
