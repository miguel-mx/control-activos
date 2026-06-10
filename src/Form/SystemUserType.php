<?php
namespace App\Form;

use App\Entity\SystemUser;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SystemUserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $esNuevo = $options['es_nuevo'];

        $builder
            ->add('nombre')
            ->add('apellidos')
            ->add('email', EmailType::class)
            ->add('roles', ChoiceType::class, [
                'choices' => [
                    'Administrador' => 'ROLE_ADMIN',
                    'Auditor'       => 'ROLE_AUDITOR',
                    'Lector'        => 'ROLE_LECTOR',
                ],
                'multiple' => false,
                'expanded' => false,
                'mapped'   => false,
            ])
        ;

        if ($esNuevo) {
            $builder->add('password', PasswordType::class, [
                'label' => 'Contraseña',
            ]);
        } else {
            $builder->add('activo', CheckboxType::class, [
                'required' => false,
                'label'    => 'Activo',
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SystemUser::class,
            'es_nuevo'   => false,
        ]);
    }
}
