<?php

namespace App\Form;

use App\Entity\Levantamiento;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class LevantamientoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre', TextType::class, [
                'label'       => 'Nombre del levantamiento',
                'constraints' => [
                    new NotBlank(message: 'El nombre es obligatorio.'),
                    new Length(max: 150),
                ],
                'attr' => ['placeholder' => 'Ej. Levantamiento Junio 2026, Auditoría Q2…'],
            ])
            ->add('descripcion', TextareaType::class, [
                'required' => false,
                'label'    => 'Descripción / Observaciones',
                'attr'     => ['rows' => 3, 'placeholder' => 'Notas generales sobre este levantamiento…'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Levantamiento::class,
        ]);
    }
}
