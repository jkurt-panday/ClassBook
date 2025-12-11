<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setUsername('admin1');
        $admin->setRoles(['ROLE_ADMIN']);
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hashedPassword);
        $manager->persist($admin);

        $teacher = new User();
        $teacher->setUsername('teacher1');
        $teacher->setRoles(['ROLE_TEACHER']);
        $hashedPassword = $this->passwordHasher->hashPassword($teacher, 'user123');
        $teacher->setPassword($hashedPassword);
        $manager->persist($teacher);

        $student = new User();
        $student->setUsername('student1');
        $student->setRoles(['ROLE_STUDENT']);
        $hashedPassword = $this->passwordHasher->hashPassword($student, 'user123');
        $student->setPassword($hashedPassword);
        $manager->persist($student);

        $manager->flush();
    }
}
