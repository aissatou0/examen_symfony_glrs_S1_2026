<?php

namespace App\Form;

use App\Entity\DemandeRendezVous;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class DemandeRendezVousCreateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Champs Patient (unmapped) — maquette
            ->add('nom', TextType::class, [
                'mapped' => false,
                'constraints' => [new NotBlank()],
                'attr' => ['placeholder' => 'Nom'],
            ])
            ->add('prenom', TextType::class, [
                'mapped' => false,
                'constraints' => [new NotBlank()],
                'attr' => ['placeholder' => 'Prénom'],
            ])
            ->add('adresse', TextType::class, [
                'mapped' => false,
                'constraints' => [new NotBlank()],
                'attr' => ['placeholder' => 'Adresse'],
            ])
            ->add('telephone', TelType::class, [
                'mapped' => false,
                'constraints' => [new NotBlank()],
                'attr' => ['placeholder' => 'Téléphone'],
            ])

            // Champs RDV (mappés)
            ->add('typeRdv', ChoiceType::class, [
                'expanded' => true,   // radios
                'multiple' => false,
                'choices' => [
                    'Prestation' => DemandeRendezVous::TYPE_PRESTATION,
                    'Consultation' => DemandeRendezVous::TYPE_CONSULTATION,
                ],
            ])
            ->add('dateRdv', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Date de RDV',
            ])
            ->add('statut', ChoiceType::class, [
                // maquette = dropdown en haut à droite
                'choices' => [
                    'En attente' => DemandeRendezVous::STATUT_EN_ATTENTE,
                    'Confirmé' => DemandeRendezVous::STATUT_CONFIRME,
                    'Refusé' => DemandeRendezVous::STATUT_REFUSE,
                ],
                'disabled' => true, // le patient ne change pas le statut (mais on l’affiche comme sur la maquette)
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DemandeRendezVous::class,
        ]);
    }
}
