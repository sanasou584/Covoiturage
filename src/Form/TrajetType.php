<?php

namespace App\Form;

use App\Entity\Trajet;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

/*class TrajetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('originName')
            ->add('destinationName')
            ->add('nbrPlace')
            ->add('prix')
            ->add('places_restantes')
            ->add('status')
            ->add('dateDepart', null, [
                'widget' => 'single_text',
            ])
            ->add('dateCreation', null, [
                'widget' => 'single_text',
            ])
            ->add('conducteur', EntityType::class, [
                'class' => Conducteur::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Trajet::class,
        ]);
    }
}*/

class TrajetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('originName', TextType::class, [
                'label' => 'Ville de départ',
                'attr' => ['placeholder' => 'Ex: Tunis']
            ])
            ->add('destinationName', TextType::class, [
                'label' => 'Ville d\'arrivée',
                'attr' => ['placeholder' => 'Ex: Sousse']
            ])
            ->add('prix', IntegerType::class, [
                'label' => 'Prix par place (en DT)',
                'attr' => ['min' => 0]
            ])
            ->add('nbrPlace', IntegerType::class, [
                'label' => 'Nombre total de places',
                'attr' => ['min' => 1]
            ])
            ->add('places_restantes', IntegerType::class, [
                'label' => 'Places disponibles',
                'attr' => ['min' => 0]
            ])
            ->add('dateDepart', DateTimeType::class, [
                'label' => 'Date et heure de départ',
                'widget' => 'single_text',
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Brouillon' => 'DRAFT',
                    'Publié' => 'PUBLISHED',
                    'En cours' => 'ONGOING',
                    'Terminé' => 'COMPLETED',
                    'Annulé' => 'CANCELLED',
                ],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Enregistrer le trajet',
                'attr' => ['class' => 'btn btn-primary mt-3']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Trajet::class,
        ]);
    }
}

