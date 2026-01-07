<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

class DemandeRendezVousValidationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('specialiste', TextType::class, [
                'required' => false,
                'attr' => ['placeholder' => 'Nom du spécialiste'],
            ])
            ->add('decision', ChoiceType::class, [
                'mapped' => false,
                'expanded' => true, // oui/non radios
                'multiple' => false,
                'constraints' => [new NotBlank(message: 'Veuillez choisir Oui ou Non.')],
                'choices' => [
                    'Oui' => 'OUI',
                    'Non' => 'NON',
                ],
            ]);
    }
}
