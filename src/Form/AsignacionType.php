<?php

namespace App\Form;

use App\Entity\Asset;
use App\Entity\Location;
use App\Entity\Persona;
use App\Entity\TipoPersona;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AsignacionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('persona', EntityType::class, [
                'class'        => Persona::class,
                'choice_label' => fn(Persona $p) => $p->getNombre() . ' ' . $p->getApellidos(),
                'placeholder'  => '— Sin encargado —',
                'required'     => false,
                'label'        => 'Encargado',
                'query_builder' => fn($repo) => $repo->createQueryBuilder('p')
                    ->where('p.activo = true')
                    ->orderBy('p.apellidos', 'ASC')
                    ->addOrderBy('p.nombre', 'ASC'),
            ])
            ->add('location', EntityType::class, [
                'class'        => Location::class,
                'choice_label' => 'nombre',
                'placeholder'  => '— Sin ubicación —',
                'required'     => false,
                'label'        => 'Ubicación',
                'query_builder' => fn($repo) => $repo->createQueryBuilder('l')
                    ->where('l.activo = true')
                    ->orderBy('l.nombre', 'ASC'),
            ])
            ->add('tipoPersona', EntityType::class, [
                'class'        => TipoPersona::class,
                'choice_label' => 'nombre',
                'placeholder'  => '— Sin tipo —',
                'required'     => false,
                'label'        => 'Tipo de usuario',
                'query_builder' => fn($repo) => $repo->createQueryBuilder('t')
                    ->where('t.activo = true')
                    ->orderBy('t.nombre', 'ASC'),
            ])
            ->add('notas', TextareaType::class, [
                'required' => false,
                'mapped'   => false,
                'label'    => 'Notas',
                'attr'     => ['rows' => 3, 'placeholder' => 'Motivo del cambio, notas adicionales…'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Asset::class]);
    }
}
