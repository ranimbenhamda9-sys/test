<?php

namespace App\Form;

use App\Entity\UsineBenHamdaRanim;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UsineBenHamdaRanimType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('nbrtotal')
            ->add('dateProduction', DateType::class, [
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('statut');
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => UsineBenHamdaRanim::class,
        ]);
    }
}
