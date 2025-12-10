<?php

namespace App\Form;

use App\Entity\Classes;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;   // Added after make:entity Classes, manually
use App\Entity\Teachers;

class ClassesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // where the forms are, depending on the 'id' fetched or fiven;'
        $builder
            ->add('className', TextType::class, [
            'label' => 'Class Name',
            'attr' => [
                'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]',
                'placeholder' => 'Enter class name',
            ]
            ])
            ->add('gradeLevel', IntegerType::class, [
            'label' => 'Grade Level',
            'attr' => [
                // these are html attributes
                'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]',
                'placeholder' => 'Enter grade level',
                'min' => 1,
                'max' => 6
            ]
            // 'choices' => [
            //     'Choose grade level' => '',
            //     'Grade 1' => 1,
            //     '2' => 2,
            //     '3' => 3,
            //     '4' => 4,
            //     '5' => 5,
            //     '6' => 6,
            
            ])
            // Added after make:entity Classes
           ->add('assignedTeacher', EntityType::class, [
                'class' => Teachers::class,
                'choice_label' => 'name', // the field displayed in dropdown
                'label' => 'Assigned Teacher',
                'attr' => [
                    'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]',
                    'placeholder' => 'Select a Teacher'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Classes::class,
        ]);
    }
}
