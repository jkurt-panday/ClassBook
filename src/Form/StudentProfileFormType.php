<?php

namespace App\Form;

use App\Entity\Students;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;

class StudentProfileFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Full Name',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Please enter your name',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 50,
                        'minMessage' => 'Name must be at least {{ limit }} characters long',
                        'maxMessage' => 'Name cannot be longer than {{ limit }} characters',
                    ]),
                ],
                'attr' => [
                    'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500',
                    'placeholder' => 'Enter your full name'
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email Address',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Please enter your email',
                    ]),
                    new Email([
                        'message' => 'Please enter a valid email address',
                    ]),
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Email cannot be longer than {{ limit }} characters',
                    ]),
                ],
                'attr' => [
                    'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500',
                    'placeholder' => 'Enter your email address'
                ],
            ])
            ->add('age', IntegerType::class, [
                'label' => 'Age',
                'required' => false,
                'constraints' => [
                    new Range([
                        'min' => 5,
                        'max' => 25,
                        'notInRangeMessage' => 'Age must be between {{ min }} and {{ max }}',
                    ]),
                ],
                'attr' => [
                    'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500',
                    'placeholder' => 'Enter your age'
                ],
            ])
            // ->add('gradeLevel', ChoiceType::class, [
            //     'label' => 'Grade Level',
            //     'choices' => [
            //         'Grade 1' => 1,
            //         'Grade 2' => 2,
            //         'Grade 3' => 3,
            //         'Grade 4' => 4,
            //         'Grade 5' => 5,
            //         'Grade 6' => 6,
            //         'Grade 7' => 7,
            //         'Grade 8' => 8,
            //         'Grade 9' => 9,
            //         'Grade 10' => 10,
            //         'Grade 11' => 11,
            //         'Grade 12' => 12,
            //     ],
            //     'required' => false,
            //     'placeholder' => 'Select your grade level',
            //     'attr' => [
            //         'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500',
            //     ],
            // ])
            ->add('submit', SubmitType::class, [
                'label' => 'Update Profile',
                'attr' => [
                    'class' => 'w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-green-500',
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
