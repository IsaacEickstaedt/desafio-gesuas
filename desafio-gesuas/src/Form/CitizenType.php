<?php

namespace App\Form;

use App\Entity\Citizen;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CitizenType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nome Completo',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Digite o nome completo'
                ]
            ])

            ->add('cpf', TextType::class, [
                'label' => 'CPF',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '000.000.000-00',
                    'maxlength' => 14
                ]
            ])

            ->add('save', SubmitType::class, [
                'label' => 'Cadastrar',
                'attr' => [
                    'class' => 'btn btn-primary'
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Citizen::class,
        ]);
    }
}