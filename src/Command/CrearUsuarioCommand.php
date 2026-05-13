<?php
namespace App\Command;

use App\Entity\SystemUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:crear-usuario',
    description: 'Crea un usuario del sistema',
)]
class CrearUsuarioCommand extends Command
{
    private EntityManagerInterface $em;
    private UserPasswordHasherInterface $hasher;

    public function __construct(EntityManagerInterface $em, UserPasswordHasherInterface $hasher)
    {
        parent::__construct();
        $this->em     = $em;
        $this->hasher = $hasher;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Crear usuario del sistema');

        $nombre    = $io->ask('Nombre');
        $apellidos = $io->ask('Apellidos');
        $email     = $io->ask('Email');
        $password  = $io->askHidden('Contraseña');
        $rol       = $io->choice('Rol', ['ROLE_ADMIN', 'ROLE_AUDITOR', 'ROLE_LECTOR'], 'ROLE_LECTOR');

        $user = new SystemUser();
        $user->setNombre($nombre);
        $user->setApellidos($apellidos);
        $user->setEmail($email);
        $user->setRoles([$rol]);
        $user->setActivo(true);
        $user->setPassword($this->hasher->hashPassword($user, $password));

        $this->em->persist($user);
        $this->em->flush();

        $io->success("Usuario $email creado con rol $rol");

        return Command::SUCCESS;
    }
}
