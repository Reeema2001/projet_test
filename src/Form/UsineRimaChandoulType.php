<?php

namespace App\Form;

use App\Entity\UsineRimaChandoul;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UsineRimaChandoulType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de l\'usine'
            ])
            ->add('nbMateriel', IntegerType::class, [
                'label' => 'Nombre de matériel'
            ])
            ->add('dateProduction', DateType::class, [
                'label' => 'Date de production',
                'widget' => 'single_text'
            ])
            ->add('statut', CheckboxType::class, [
                'label' => 'Active',
                'required' => false
            ])
            ->add('Submit', SubmitType::class, [
                'label' => 'Enregistrer'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => UsineRimaChandoul::class,
        ]);
    }
}
