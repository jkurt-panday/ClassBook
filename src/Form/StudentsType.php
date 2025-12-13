<?php

namespace App\Form;

use App\Entity\Students;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;

class StudentsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
            'label' => 'Student Name',
            'attr' => [
                'placeholder' => 'Enter student name',
                'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]',
            ],
            ])
            ->add('age', IntegerType::class, [
            'label' => 'Age',
            'attr' => [
                'placeholder' => 'Enter student age',
                'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]'
            ],
            ])
            ->add('email', EmailType::class, [
            'label' => 'Email Address',
            'attr' => [
                'placeholder' => 'Enter student email',
                'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]'
            ],
            ])
            ->add('grade_level', IntegerType::class, [
                'label' => 'Grade Level',
                'attr' => [
                    'placeholder' => 'Enter student grade level',
                    'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]',
                    'min' => 1,
                    'max' => 12,
                ],
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Password',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Leave blank to keep current password',
                    'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]'
                ],
            ]);

        
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Students::class,
        ]);
    }
}
