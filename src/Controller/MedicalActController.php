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
        $depassement = null;
        $participationForfaitaire = null; // <-- CORRECTION: Initialisation ici
        $remboursementFinal = null;       // <-- CORRECTION: Initialisation ici
        $selectedAct = null;
        $amount = null;

        if ($request->isMethod('POST')) {
            $actId = $request->request->get('medical_act_id');
            $amount = (float)$request->request->get('consultation_amount');
            
            // Le bloc if complet que vous avez demandé
            if ($actId && $selectedAct = $medicalActRepository->find($actId)) {
                $base = $selectedAct->getReimbursementBase();
                $taux = $selectedAct->getReimbursementRate();
                
                $montantPrisEnCompte = min($amount, $base);

                $remboursement = $montantPrisEnCompte * $taux;
                $depassement = max(0, $amount - $base);
                
                $participationForfaitaire = 2.0;
                $situation = $request->request->get('situation_exonere');
                
                if (in_array($situation, ['under_18', 'pregnant', 'css_ame'])) {
                    $participationForfaitaire = 0;
                }

                $remboursementFinal = $remboursement - $participationForfaitaire;
                $remboursementFinal = max(0, $remboursementFinal);
                
                $resteAPayer = $amount - $remboursementFinal;
            }
        }

        // Toutes les variables sont maintenant garanties d'exister lors du rendu
        return $this->render('medical_act/index.html.twig', [
            'acts'                     => $acts,
            'remboursement'            => $remboursement,
            'resteAPayer'              => $resteAPayer,
            'depassement'              => $depassement,
            'participationForfaitaire' => $participationForfaitaire, // <-- CORRECTION: Passée au template
            'remboursementFinal'       => $remboursementFinal,       // <-- CORRECTION: Passée au template
            'selectedAct'              => $selectedAct,
            'enteredAmount'            => $amount,
        ]);
    }
}
