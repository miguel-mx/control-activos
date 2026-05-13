<?php

namespace App\Command;

use App\Entity\Equipament;
use App\Entity\EstadoEquipo;
use App\Entity\Location;
use App\Entity\Marca;
use App\Entity\Persona;
use App\Entity\TipoEquipo;
use App\Entity\TipoPersona;
use Doctrine\ORM\EntityManagerInterface;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:importar-inventario',
    description: 'Importa equipos, personas, ubicaciones y marcas desde el Excel',
)]
class ImportarInventarioCommand extends Command
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        parent::__construct();
        $this->em = $em;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Importando inventario desde Excel...');

        $archivo = __DIR__ . '/../../var/inventario/base_datos.xlsx';

        if (!file_exists($archivo)) {
            $io->error('No se encontró el archivo en var/inventario/base_datos.xlsx');
            return Command::FAILURE;
        }

        // Responsables a ignorar
        $ignorar = ['baja en sidia', 'nueva ubicación?', 'nueva ubicacion?', 'none', ''];

        // Mapeo de descripciones a tipos de equipo
        $mapaTimpos = [
            'computadora de escritorio' => 'Desktop',
            'computadora portátil'      => 'Laptop',
            'computadora portatil'      => 'Laptop',
            'servidor'                  => 'Servidor',
            'gabinete servidores'       => 'Servidor',
            'impresora'                 => 'Impresora',
            'impresora 3d'              => 'Impresora',
            'fotocopiadora'             => 'Impresora',
            'escáner'                   => 'Impresora',
            'escaner'                   => 'Impresora',
            'punto de acceso'           => 'Access Point',
            'switch'                    => 'Switch',
            'tableta'                   => 'Tableta',
            'cámara'                    => 'Audiovisual',
            'camara'                    => 'Audiovisual',
            'monitor'                   => 'Audiovisual',
            'monitor '                  => 'Audiovisual',
            'proyector'                 => 'Audiovisual',
            'pantalla'                  => 'Audiovisual',
            'videocámara'               => 'Audiovisual',
            'videocamara'               => 'Audiovisual',
            'sistema de seguridad'      => 'Otro',
            'dispositivo de seguridad para correo electrónico' => 'Otro',
            'dispositivo de seguridad para correo electronico' => 'Otro',
            'teléfono'                  => 'Otro',
            'telefono'                  => 'Otro',
            'ups'                       => 'Otro',
            'pizarrón interactivo'      => 'Otro',
            'pizarron interactivo'      => 'Otro',
            'microfono'                 => 'Otro',
            'micrófono'                 => 'Otro',
        ];

        // Estado disponible y asignado
        $estadoDisponible = $this->em->getRepository(EstadoEquipo::class)->findOneBy(['nombre' => 'Disponible']);
        $estadoAsignado   = $this->em->getRepository(EstadoEquipo::class)->findOneBy(['nombre' => 'Asignado']);

        if (!$estadoDisponible || !$estadoAsignado) {
            $io->error('No se encontraron los estados Disponible y Asignado. Créalos primero en el catálogo.');
            return Command::FAILURE;
        }

        // Tipo de persona por defecto
        $tipoPersonaDefault = $this->em->getRepository(TipoPersona::class)->findOneBy([]);

        if (!$tipoPersonaDefault) {
            $io->error('No hay tipos de persona. Créalos primero en el catálogo.');
            return Command::FAILURE;
        }

        $spreadsheet = IOFactory::load($archivo);
        $sheet       = $spreadsheet->getActiveSheet();
        $rows        = $sheet->toArray();

        $contEquipos     = 0;
        $contMarcas      = 0;
        $contTipos       = 0;
        $contUbicaciones = 0;
        $contPersonas    = 0;

        foreach ($rows as $index => $row) {
            // Saltar fila de encabezados
            if ($index < 2) continue;

            $inventario  = trim((string)($row[1] ?? ''));
            $descripcion = trim((string)($row[2] ?? ''));
            $marcaNombre = trim((string)($row[3] ?? ''));
            $modelo      = trim((string)($row[4] ?? ''));
            $serie       = trim((string)($row[5] ?? ''));
            $ubicacion   = trim((string)($row[6] ?? ''));
            $responsable = trim((string)($row[7] ?? ''));

            if (empty($descripcion)) continue;

            // --- TIPO DE EQUIPO ---
            $tipoNombre = $mapaTimpos[mb_strtolower($descripcion)] ?? 'Otro';
            $tipoEquipo = $this->em->getRepository(TipoEquipo::class)->findOneBy(['nombre' => $tipoNombre]);
            if (!$tipoEquipo) {
                $tipoEquipo = new TipoEquipo();
                $tipoEquipo->setNombre($tipoNombre);
                $tipoEquipo->setActivo(true);
                $this->em->persist($tipoEquipo);
                $this->em->flush();
                $contTipos++;
            }

            // --- MARCA ---
            if (empty($marcaNombre) || $marcaNombre === 'None') $marcaNombre = 'Sin marca';
            $marca = $this->em->getRepository(Marca::class)->findOneBy(['nombre' => $marcaNombre]);
            if (!$marca) {
                $marca = new Marca();
                $marca->setNombre($marcaNombre);
                $marca->setActivo(true);
                $this->em->persist($marca);
                $this->em->flush();
                $contMarcas++;
            }

            // --- UBICACION ---
            $location = null;
            if (!empty($ubicacion) && $ubicacion !== 'None') {
                $location = $this->em->getRepository(Location::class)->findOneBy(['nombre' => $ubicacion]);
                if (!$location) {
                    $location = new Location();
                    $location->setNombre($ubicacion);
                    $location->setActivo(true);
                    $this->em->persist($location);
                    $this->em->flush();
                    $contUbicaciones++;
                }
            }

            // --- PERSONA RESPONSABLE ---
            $persona = null;
            $tieneResponsable = !empty($responsable) && !in_array(mb_strtolower($responsable), $ignorar);

            if ($tieneResponsable) {
                $partes  = $this->separarNombre($responsable);
                $persona = $this->em->getRepository(Persona::class)->findOneBy([
                    'nombre'    => $partes['nombre'],
                    'apellidos' => $partes['apellidos'],
                ]);
                if (!$persona) {
                    $persona = new Persona();
                    $persona->setNombre($partes['nombre']);
                    $persona->setApellidos($partes['apellidos']);
                    $persona->setCargo($partes['cargo']);
                    $persona->setActivo(true);
                    $persona->setTipoPersona($tipoPersonaDefault);
                    $this->em->persist($persona);
                    $this->em->flush();
                    $contPersonas++;
                }
            }

            // --- EQUIPO ---
            $estado = $tieneResponsable ? $estadoAsignado : $estadoDisponible;

            $equipament = new Equipament();
            $equipament->setNumeroInventario(!empty($inventario) ? $inventario : null);
            $equipament->setNumeroSerie(!empty($serie) && $serie !== 'None' ? $serie : null);
            $equipament->setModelo(!empty($modelo) ? $modelo : null);
            $equipament->setActivo(true);
            $equipament->setTipoEquipo($tipoEquipo);
            $equipament->setEstadoEquipo($estado);
            $equipament->setMarca($marca);
            $equipament->setLocation($location);
            $equipament->setPersona($persona);
            $this->em->persist($equipament);
            $this->em->flush();
            $contEquipos++;
        }

        $io->success("Importación completada:");
        $io->listing([
            "Equipos importados: $contEquipos",
            "Marcas creadas: $contMarcas",
            "Tipos de equipo creados: $contTipos",
            "Ubicaciones creadas: $contUbicaciones",
            "Personas creadas: $contPersonas",
        ]);

        return Command::SUCCESS;
    }

    private function separarNombre(string $nombreCompleto): array
    {
        $prefijos = ['Dr.', 'Dra.', 'Ing.', 'Lic.', 'M.A.', 'Mtra.', 'Mtro.', 'Biol.', 'L.C.', 'L.D.G.D.', 'L.L.L.H.'];

        $cargo  = '';
        $nombre = $nombreCompleto;

        foreach ($prefijos as $prefijo) {
            if (str_starts_with($nombreCompleto, $prefijo)) {
                $cargo  = $prefijo;
                $nombre = trim(substr($nombreCompleto, strlen($prefijo)));
                break;
            }
        }

        $palabras  = explode(' ', $nombre);
        $total     = count($palabras);
        $apellidos = '';

        if ($total >= 4) {
            $nombre    = implode(' ', array_slice($palabras, 0, 2));
            $apellidos = implode(' ', array_slice($palabras, 2));
        } elseif ($total == 3) {
            $nombre    = implode(' ', array_slice($palabras, 0, 2));
            $apellidos = $palabras[2];
        } elseif ($total == 2) {
            $nombre    = $palabras[0];
            $apellidos = $palabras[1];
        }

        return [
            'cargo'     => $cargo,
            'nombre'    => $nombre,
            'apellidos' => $apellidos,
        ];
    }
}
