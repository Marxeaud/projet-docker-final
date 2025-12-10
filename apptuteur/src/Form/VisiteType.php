<?php
// src/Form/VisiteType.php
namespace App\Form;

use App\Entity\Visite;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class VisiteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('date', DateTimeType::class, [
                'input' => 'datetime_immutable',
                'widget' => 'single_text',
            ])
            ->add('commentaire', TextType::class)
            ->add('statut', ChoiceType::class, [
                'choices' => [
                    'Prévue' => 'prévue',
                    'Réalisée' => 'réalisée',
                    'Annulée' => 'annulée'
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => Visite::class]);
    }
}
