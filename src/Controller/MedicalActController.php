<?php

namespace App\Controller;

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

        // Initialiser toutes les variables ici pour qu'elles existent toujours
        $remboursement = null;
        $resteAPayer = null;
        $depassement = null; // <-- Correction : initialisation déplacée ici
        $selectedAct = null;
        $amount = null;

        if ($request->isMethod('POST')) {
            $actId = $request->request->get('medical_act_id');
            $amount = (float)$request->request->get('consultation_amount');

            if ($actId && $selectedAct = $medicalActRepository->find($actId)) {
                $base = $selectedAct->getReimbursementBase();
                $taux = $selectedAct->getReimbursementRate();
                
                $montantPrisEnCompte = min($amount, $base);

                // Calculs effectués uniquement en POST
                $remboursement = $montantPrisEnCompte * $taux;
                $depassement = max(0, $amount - $base);
                $resteAPayer = $amount - $remboursement;
            }
        }

        // Toutes les variables sont maintenant garanties d'exister
        return $this->render('medical_act/index.html.twig', [
            'acts'          => $acts,
            'remboursement' => $remboursement,
            'resteAPayer'   => $resteAPayer,
            'depassement'   => $depassement,
            'selectedAct'   => $selectedAct,
            'enteredAmount' => $amount,
        ]);
    }
}
