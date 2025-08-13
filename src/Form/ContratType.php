<?php

namespace App\Form;

use App\Entity\Contrat;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContratType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('telephone')
            ->add('dateNaiss', null, [
                'widget' => 'single_text',
            ])
            ->add('lieuNaiss')
            ->add('numPermis')
            ->add('delivrePar')
            ->add('delivreLe', null, [
                'widget' => 'single_text',
            ])
            ->add('adresse')
            ->add('voiture', null, [
                'choice_label' => function ($voiture) {
                    return $voiture->getMarque() . ' ' . $voiture->getModele();
                },
            ])
            ->add('kmDebut', null,[
                'label' => 'Km en début de location',
                'attr' => [
                    'min' => 0, // HTML5 : empêche négatif côté navigateur
                    'step' => 500
                ] 
            ])
            ->add('kmMax', null,[
                'label' => 'Km max par jour',
                'attr' => [
                    'min' => 0, // HTML5 : empêche négatif côté navigateur
                    'step' => 10
                ] 
            ])
            ->add('type', ChoiceType::class, [
                'choices' => [
                    'Par jour' => 'jour',
                    'Par mois' => 'mois'
                ]
            ])
            ->add('debut', null,[
                'widget' => 'single_text',
                'label' => 'Date de début'
            ])
            ->add('fin', null,[
                'widget' => 'single_text',
                'label' => 'Date de fin'
            ])
            ->add('piece', ChoiceType::class, [
                'label' => 'Type de pièce d\'identité',
                'choices' => [
                    'Passport' => 'passport',
                    'Carte d\'identité' => 'carte_identite',
                ],
                'placeholder' => 'Choisissez un type', // optionnel
            ])
            ->add('caution', null,[
                'attr' => [
                    'min' => 0, // HTML5 : empêche négatif côté navigateur
                    'step' => 500
                ] 
            ])
            ->add('remise', null,[
                'attr' => [
                    'min' => 0 // HTML5 : empêche négatif côté navigateur
                ] 
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contrat::class,
        ]);
    }
}
