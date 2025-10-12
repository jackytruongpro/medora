<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\MedicalActRepository;
use App\Service\MedicalActCalculator;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MedicalActController extends AbstractController
{
    private MedicalActCalculator $calculator;
    private MedicalActRepository $medicalActRepository;
    private ManagerRegistry $doctrine;

    public function __construct(
        MedicalActCalculator $calculator,
        MedicalActRepository $medicalActRepository,
        ManagerRegistry $doctrine
    ) {
        $this->calculator = $calculator;
        $this->medicalActRepository = $medicalActRepository;
        $this->doctrine = $doctrine;
    }

    #[Route('/medical-act', name: 'medical_act_list', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        // Récupérer tous les actes et catégories
        $acts = $this->medicalActRepository->findBy([], ['category' => 'ASC', 'label' => 'ASC']);
        $categories = $this->doctrine
            ->getRepository(Category::class)
            ->findBy([], ['name' => 'ASC']);

        // Initialisation des variables
        $remboursement = null;
        $depassement = null;
        $participationForfaitaire = null;
        $remboursementFinal = null;
        $resteAPayer = null;
        $selectedAct = null;
        $enteredAmount = null;

        // Traitement POST
        if ($request->isMethod('POST')) {
            $actId = $request->request->get('medical_act_id');
            $enteredAmount = (float) $request->request->get('consultation_amount');
            $situation = $request->request->get('situation_exonere');

            if ($actId && $selectedAct = $this->medicalActRepository->find($actId)) {
                $resultats = $this->calculator->calculate(
                    $selectedAct,
                    $enteredAmount,
                    $situation
                );

                $remboursement = $resultats['remboursement'];
                $depassement = $resultats['depassement'];
                $participationForfaitaire = $resultats['participation'];
                $remboursementFinal = $resultats['remboursementFinal'];
                $resteAPayer = $resultats['resteAPayer'];
            }
        }

        // Rendu du template
        return $this->render('medical_act/index.html.twig', [
            'acts'                     => $acts,
            'categories'              => $categories,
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
