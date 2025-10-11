<?php

namespace App\Controller;

use App\Repository\MedicalActRepository;
use App\Service\MedicalActCalculator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MedicalActController extends AbstractController
{
    private MedicalActCalculator $calculator;

    public function __construct(MedicalActCalculator $calculator)
    {
        $this->calculator = $calculator;
    }

    #[Route('/medical-act', name: 'medical_act_list', methods: ['GET', 'POST'])]
    public function index(Request $request, MedicalActRepository $medicalActRepository): Response
    {
        $acts          = $medicalActRepository->findAll();
        $remboursement = null;
        $depassement   = null;
        $participationForfaitaire = null;
        $remboursementFinal       = null;
        $resteAPayer              = null;
        $selectedAct              = null;
        $enteredAmount            = null;

        if ($request->isMethod('POST')) {
            $actId      = $request->request->get('medical_act_id');
            $enteredAmount   = (float) $request->request->get('consultation_amount');
            $situation = $request->request->get('situation_exonere');

            if ($actId && $selectedAct = $medicalActRepository->find($actId)) {
                $resultats = $this->calculator->calculate(
                    $selectedAct,
                    $enteredAmount,
                    $situation
                );

                $remboursement            = $resultats['remboursement'];
                $depassement              = $resultats['depassement'];
                $participationForfaitaire = $resultats['participation'];
                $remboursementFinal       = $resultats['remboursementFinal'];
                $resteAPayer              = $resultats['resteAPayer'];
            }
        }

        return $this->render('medical_act/index.html.twig', [
            'acts'                     => $acts,
            'selectedAct'              => $selectedAct,
            'enteredAmount'            => $enteredAmount,
            'remboursement'            => $remboursement,
            'depassement'              => $depassement,
            'participationForfaitaire' => $participationForfaitaire,
            'remboursementFinal'       => $remboursementFinal,
            'resteAPayer'              => $resteAPayer,
        ]);
    }
}
