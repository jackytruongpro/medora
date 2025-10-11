<?php

namespace App\Service;

use App\Entity\MedicalAct;

class MedicalActCalculator
{
    public function calculate(
        MedicalAct $act,
        float $amount,
        string $situationExonere,
        float $participationForfaitaire = 2.0
    ): array {
        $base = $act->getReimbursementBase();
        $taux = $act->getReimbursementRate();
        $prisEnCompte = min($amount, $base);

        $remboursement = $prisEnCompte * $taux;
        $depassement   = max(0, $amount - $base);

        if (in_array($situationExonere, ['under_18', 'pregnant', 'css_ame'])) {
            $participationForfaitaire = 0;
        }

        $remboursementFinal = max(0, $remboursement - $participationForfaitaire);
        $resteAPayer        = $amount - $remboursementFinal;

        return [
            'remboursement'       => $remboursement,
            'depassement'         => $depassement,
            'participation'       => $participationForfaitaire,
            'remboursementFinal'  => $remboursementFinal,
            'resteAPayer'         => $resteAPayer,
        ];
    }
}
