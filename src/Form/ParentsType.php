<?php

namespace App\Form;

use App\Entity\Parents;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;


class ParentsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
            'label' => 'Parent Name',
            'attr' => [
                'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]',
                'placeholder' => 'Enter parent name',
            ],
            ])
            ->add('email', EmailType::class, [
            'label' => 'Email',
            'attr' => [
                'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]',
                'placeholder' => 'Enter email address',
            ],
            ])
            ->add('contactNumber', TelType::class, [
            'label' => 'Contact Number',
            'attr' => [
                'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]',
                'placeholder' => 'Enter contact number e.g. +63123456789',
            ],
            ])
            ->add('password', TextType::class, [
            'label' => 'Password',
            'attr' => [
                'class' => 'w-full px-4 py-2 mb-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#27AE60]',
                'placeholder' => 'Enter password',
            ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Parents::class,
        ]);
    }
}
