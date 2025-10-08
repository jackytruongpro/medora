<?php

namespace App\Controller;

use App\Entity\MedicalAct;
use App\Repository\MedicalActRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MedicalActController extends AbstractController
{
    #[Route('/medical-act', name: 'medical_act_list', methods: ['GET', 'POST'])]
    public function index(Request $request, MedicalActRepository $medicalActRepository): Response
    {
        $acts = $medicalActRepository->findAll();

        $remboursement = null;
        $resteAPayer = null;
        $selectedAct = null;
        $amount = null;

        if ($request->isMethod('POST')) {
            $actId  = $request->request->get('medical_act_id');
            $amount = (float) $request->request->get('consultation_amount');

            if ($actId && $selectedAct = $medicalActRepository->find($actId)) {
                $base = $selectedAct->getReimbursementBase();
                $montantPrisEnCompte = min($amount, $base);
                $remboursement = $montantPrisEnCompte * $selectedAct->getReimbursementRate();

                // Calcul du reste à charge
                $resteAPayer = $amount - $remboursement;
            }
        }

        return $this->render('medical_act/index.html.twig', [
            'acts'          => $acts,
            'remboursement' => $remboursement,
            'resteAPayer'   => $resteAPayer,
            'selectedAct'   => $selectedAct,
            'enteredAmount' => $amount,
        ]);
    }
}