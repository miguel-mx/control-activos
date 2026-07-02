<?php

namespace App\Controller;

use App\Entity\Asset;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/censo')]
#[IsGranted('ROLE_USER')]
final class CensoController extends AbstractController
{
    #[Route('', name: 'app_censo', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        return $this->render('censo/index.html.twig', $this->buildCensoData($em));
    }

    #[Route('/imprimir', name: 'app_censo_print', methods: ['GET'])]
    public function print(EntityManagerInterface $em): Response
    {
        return $this->render('censo/print.html.twig', $this->buildCensoData($em));
    }

    private function buildCensoData(EntityManagerInterface $em): array
    {
        // ── Computadoras ──────────────────────────────────────────────────────
        $computadoras = $em->createQueryBuilder()
            ->select('a', 'cd', 'proc', 'so', 'vso', 'm', 'tp')
            ->from(Asset::class, 'a')
            ->join('a.computerDetail', 'cd')
            ->leftJoin('cd.procesador', 'proc')
            ->leftJoin('cd.sistemaOperativo', 'so')
            ->leftJoin('cd.versionSO', 'vso')
            ->join('a.marca', 'm')
            ->leftJoin('a.tipoPersona', 'tp')
            ->where('a.activo = true')
            ->getQuery()->getResult();

        // ── Tablets ───────────────────────────────────────────────────────────
        $tablets = $em->createQueryBuilder()
            ->select('a', 'td', 'so', 'vso', 'm', 'tp')
            ->from(Asset::class, 'a')
            ->join('a.tabletDetail', 'td')
            ->leftJoin('td.sistemaOperativo', 'so')
            ->leftJoin('td.versionSO', 'vso')
            ->join('a.marca', 'm')
            ->leftJoin('a.tipoPersona', 'tp')
            ->where('a.activo = true')
            ->getQuery()->getResult();

        // ── Servidores ────────────────────────────────────────────────────────
        $servidores = $em->createQueryBuilder()
            ->select('a', 'sd', 'proc', 'so', 'vso', 'm', 'tp')
            ->from(Asset::class, 'a')
            ->join('a.serverDetail', 'sd')
            ->leftJoin('sd.procesador', 'proc')
            ->leftJoin('sd.sistemaOperativo', 'so')
            ->leftJoin('sd.versionSO', 'vso')
            ->join('a.marca', 'm')
            ->leftJoin('a.tipoPersona', 'tp')
            ->where('a.activo = true')
            ->getQuery()->getResult();

        // ── Impresoras ────────────────────────────────────────────────────────
        $impresoras = $em->createQueryBuilder()
            ->select('a', 'pd', 'm', 'tp')
            ->from(Asset::class, 'a')
            ->join('a.printerDetail', 'pd')
            ->join('a.marca', 'm')
            ->leftJoin('a.tipoPersona', 'tp')
            ->where('a.activo = true')
            ->getQuery()->getResult();

        // ── Switches ──────────────────────────────────────────────────────────
        $switches = $em->createQueryBuilder()
            ->select('a', 't', 'm', 'l')
            ->from(Asset::class, 'a')
            ->join('a.tipoEquipo', 't')
            ->join('a.marca', 'm')
            ->leftJoin('a.location', 'l')
            ->where('a.activo = true')
            ->andWhere('LOWER(t.nombre) LIKE :sw')
            ->setParameter('sw', '%switch%')
            ->orderBy('m.nombre', 'ASC')
            ->addOrderBy('a.modelo', 'ASC')
            ->getQuery()->getResult();

        // ── Recopilar tipos de persona únicos ─────────────────────────────────
        $tiposPersonaSet = [];
        foreach (array_merge($computadoras, $tablets, $servidores, $impresoras) as $asset) {
            $tp = $asset->getTipoPersona()?->getNombre() ?? 'Sin clasificar';
            $tiposPersonaSet[$tp] = true;
        }
        $tiposPersona = array_keys($tiposPersonaSet);
        sort($tiposPersona);

        // ── Procesar computadoras por factorFormato ────────────────────────────
        $gruposPC = [];
        foreach ($computadoras as $asset) {
            $cd  = $asset->getComputerDetail();
            $fmt = $cd->getFactorFormato()?->label() ?? 'Sin especificar';
            $so  = $cd->getSistemaOperativo()?->getNombre() ?? 'Sin SO';
            $ver = $cd->getVersionSO()?->getNombre();
            $tp  = $asset->getTipoPersona()?->getNombre() ?? 'Sin clasificar';

            if (!isset($gruposPC[$fmt])) {
                $gruposPC[$fmt] = ['soXpersona' => [], 'versionSO' => [], 'edadRanges' => $this->initEdad(), 'total' => 0];
            }

            $gruposPC[$fmt]['soXpersona'][$so][$tp] = ($gruposPC[$fmt]['soXpersona'][$so][$tp] ?? 0) + 1;
            $verKey = $ver ? $so . ' ' . $ver : $so;
            $gruposPC[$fmt]['versionSO'][$verKey] = ($gruposPC[$fmt]['versionSO'][$verKey] ?? 0) + 1;
            $gruposPC[$fmt]['edadRanges'][$this->getEdadRango($asset->getEdadAnios())]++;
            $gruposPC[$fmt]['total']++;
        }
        foreach ($gruposPC as $fmt => &$grupo) {
            $grupo = array_merge($grupo, $this->calcTotals($grupo, $tiposPersona));
        }
        unset($grupo);

        // ── Procesar tablets ──────────────────────────────────────────────────
        $tabletData = ['soXpersona' => [], 'versionSO' => [], 'edadRanges' => $this->initEdad(), 'total' => 0];
        foreach ($tablets as $asset) {
            $td  = $asset->getTabletDetail();
            $so  = $td->getSistemaOperativo()?->getNombre() ?? 'Sin SO';
            $ver = $td->getVersionSO()?->getNombre();
            $tp  = $asset->getTipoPersona()?->getNombre() ?? 'Sin clasificar';

            $tabletData['soXpersona'][$so][$tp] = ($tabletData['soXpersona'][$so][$tp] ?? 0) + 1;
            $verKey = $ver ? $so . ' ' . $ver : $so;
            $tabletData['versionSO'][$verKey] = ($tabletData['versionSO'][$verKey] ?? 0) + 1;
            $tabletData['edadRanges'][$this->getEdadRango($asset->getEdadAnios())]++;
            $tabletData['total']++;
        }
        $tabletData = array_merge($tabletData, $this->calcTotals($tabletData, $tiposPersona));

        // ── Procesar servidores ───────────────────────────────────────────────
        $servidorData = ['soXpersona' => [], 'versionSO' => [], 'edadRanges' => $this->initEdad(), 'total' => 0, 'lista' => $servidores, 'porFormato' => []];
        foreach ($servidores as $asset) {
            $sd  = $asset->getServerDetail();
            $so  = $sd->getSistemaOperativo()?->getNombre() ?? 'Sin SO';
            $ver = $sd->getVersionSO()?->getNombre();
            $tp  = $asset->getTipoPersona()?->getNombre() ?? 'Sin clasificar';
            $fmt = $sd->getFactorFormato()?->label() ?? 'Sin especificar';

            $servidorData['soXpersona'][$so][$tp] = ($servidorData['soXpersona'][$so][$tp] ?? 0) + 1;
            $verKey = $ver ? $so . ' ' . $ver : $so;
            $servidorData['versionSO'][$verKey] = ($servidorData['versionSO'][$verKey] ?? 0) + 1;
            $servidorData['edadRanges'][$this->getEdadRango($asset->getEdadAnios())]++;
            $servidorData['porFormato'][$fmt] = ($servidorData['porFormato'][$fmt] ?? 0) + 1;
            $servidorData['total']++;
        }
        $servidorData = array_merge($servidorData, $this->calcTotals($servidorData, $tiposPersona));

        // ── Impresoras ────────────────────────────────────────────────────────
        $impPorTecnologia = [];
        $impColor         = ['Color' => 0, 'Blanco y negro' => 0];
        $impRed           = ['En red' => 0, 'Local' => 0];
        $impEdad          = $this->initEdad();

        foreach ($impresoras as $asset) {
            $pd = $asset->getPrinterDetail();
            $tec = $pd->getTecnologia()?->label() ?? 'Sin especificar';
            $colorKey = $pd->isEsColor() ? 'Color' : 'Blanco y negro';
            $tec .= ' ' . $colorKey;
            $impPorTecnologia[$tec] = ($impPorTecnologia[$tec] ?? 0) + 1;
            $pd->isEsColor() ? $impColor['Color']++ : $impColor['Blanco y negro']++;
            ($pd->isRedEnabled() || $pd->isWifiEnabled()) ? $impRed['En red']++ : $impRed['Local']++;
            $impEdad[$this->getEdadRango($asset->getEdadAnios())]++;
        }

        // Calcular % antigüedad impresoras
        $impEdadPct = $this->calcEdadPct($impEdad, count($impresoras));

        // ── Switches ──────────────────────────────────────────────────────────
        $switchPorModelo = [];
        foreach ($switches as $asset) {
            $key = $asset->getMarca()->getNombre() . ' ' . ($asset->getModelo() ?? '—');
            $switchPorModelo[$key] = ($switchPorModelo[$key] ?? 0) + 1;
        }

        return [
            'tiposPersona'     => $tiposPersona,
            'gruposPC'         => $gruposPC,
            'tabletData'       => $tabletData,
            'servidorData'     => $servidorData,
            'impresoras'       => $impresoras,
            'impPorTecnologia' => $impPorTecnologia,
            'impColor'         => $impColor,
            'impRed'           => $impRed,
            'impEdad'          => $impEdad,
            'impEdadPct'       => $impEdadPct,
            'switches'         => $switches,
            'switchPorModelo'  => $switchPorModelo,
            'generadoEn'       => new \DateTime(),
        ];
    }

    private function initEdad(): array
    {
        return ['Menor a 2 años' => 0, 'Entre 2 y 3 años' => 0, 'Entre 4 y 5 años' => 0, 'Mayor a 6 años' => 0, 'Sin fecha' => 0];
    }

    private function getEdadRango(?int $anos): string
    {
        if ($anos === null) return 'Sin fecha';
        if ($anos < 2)     return 'Menor a 2 años';
        if ($anos < 4)     return 'Entre 2 y 3 años';
        if ($anos < 6)     return 'Entre 4 y 5 años';
        return 'Mayor a 6 años';
    }

    private function calcTotals(array $grupo, array $tiposPersona): array
    {
        $soTotals   = [];
        $tpTotals   = array_fill_keys($tiposPersona, 0);
        $grandTotal = 0;

        foreach ($grupo['soXpersona'] as $so => $porPersona) {
            $soTotal = 0;
            foreach ($porPersona as $tp => $cnt) {
                $soTotal += $cnt;
                $tpTotals[$tp] = ($tpTotals[$tp] ?? 0) + $cnt;
            }
            $soTotals[$so] = $soTotal;
            $grandTotal   += $soTotal;
        }

        $edadPct = $this->calcEdadPct($grupo['edadRanges'], $grupo['total']);

        return ['soTotals' => $soTotals, 'tpTotals' => $tpTotals, 'grandTotal' => $grandTotal, 'edadPct' => $edadPct];
    }

    private function calcEdadPct(array $edadRanges, int $total): array
    {
        $sinFecha = $edadRanges['Sin fecha'] ?? 0;
        $base     = $total - $sinFecha;
        $pct      = [];
        foreach ($edadRanges as $rango => $cnt) {
            $pct[$rango] = ($base > 0 && $rango !== 'Sin fecha') ? round(($cnt / $base) * 100) : 0;
        }
        return $pct;
    }
}
