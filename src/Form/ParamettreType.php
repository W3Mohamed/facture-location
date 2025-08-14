<?php

namespace App\Form;

use App\Entity\Paramettre;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ParamettreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('agence')
            ->add('telephone')
            ->add('adresse')
            ->add('numRc', null ,[
                'label' => 'Numéro RC'
            ])->add('numArticle', null , [
                'label' => 'Numéro d\'article'
            ])
            ->add('nif', null ,[
                'label' => 'NIF'
            ])
            ->add('nis', null ,[
                'label' => 'NIS'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Paramettre::class,
        ]);
    }
}
