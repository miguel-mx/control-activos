<?php
namespace App\Form;

use App\Entity\Asset;
use App\Entity\EstadoEquipo;
use App\Entity\Location;
use App\Entity\Marca;
use App\Entity\Persona;
use App\Entity\TipoEquipo;
use App\Entity\TipoPersona;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class AssetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('numeroInventario')
            ->add('numeroSerie', null, [
                'required' => false,
            ])
            ->add('modelo', null, [
                'required' => false,
            ])
            ->add('observaciones', TextareaType::class, [
                'required' => false,
            ])
            ->add('marca', EntityType::class, [
                'class' => Marca::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona una marca...',
            ])
            ->add('tipoEquipo', EntityType::class, [
                'class'        => TipoEquipo::class,
                'choice_label' => 'nombre',
                'placeholder'  => 'Selecciona un tipo...',
                'choice_attr'  => fn(TipoEquipo $t) => [
                    'data-categoria' => $t->getCategoriaActivo()?->value ?? '',
                ],
            ])
            ->add('estadoEquipo', EntityType::class, [
                'class' => EstadoEquipo::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona un estado...',
            ])
            ->add('persona', EntityType::class, [
                'class' => Persona::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona un responsable...',
                'required' => false,
            ])
            ->add('location', EntityType::class, [
                'class' => Location::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona una ubicación...',
                'required' => false,
            ])
            ->add('tipoPersona', EntityType::class, [
                'class' => TipoPersona::class,
                'choice_label' => 'nombre',
                'label' => 'Tipo de usuario',
                'placeholder' => 'Selecciona un tipo de usuario...',
                'required' => false,
            ])
            ->add('fechaCompra', DateType::class, [
                'required' => false,
                'label'    => 'Fecha de compra',
                'widget'   => 'single_text',
            ])
            ->add('fechaVencimientoGarantia', DateType::class, [
                'required' => false,
                'label'    => 'Vencimiento de garantía',
                'widget'   => 'single_text',
            ])
        ;

        $builder->add('photoFile', FileType::class, [
            'mapped'      => false,
            'required'    => false,
            'label'       => 'Foto del activo',
            'constraints' => [
                new File(
                    maxSize: '5M',
                    mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                    mimeTypesMessage: 'Por favor sube una imagen JPEG, PNG o WebP.',
                ),
            ],
        ]);

        if ($options['is_edit']) {
            $builder->add('activo', CheckboxType::class, [
                'required' => false,
                'label' => 'Activo',
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Asset::class,
            'is_edit' => false,
        ]);
    }
}
