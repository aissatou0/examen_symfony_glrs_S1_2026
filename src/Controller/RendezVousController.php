<?php

namespace App\Controller;

use App\Entity\DemandeRendezVous;
use App\Entity\Patient;
use App\Form\DemandeRendezVousCreateType;
use App\Form\DemandeRendezVousValidationType;
use App\Repository\DemandeRendezVousRepository;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RendezVousController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home(DemandeRendezVousRepository $repo): Response
    {
        // petite page d’accueil simple (optionnel) : redirige vers création
        return $this->redirectToRoute('rdv_create');
    }

    // PAGE 1 : Enregistrement patient
    #[Route('/rdv/nouveau', name: 'rdv_create')]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        PatientRepository $patientRepo
    ): Response {
        $demande = new DemandeRendezVous(); // statut EN_ATTENTE

        $form = $this->createForm(DemandeRendezVousCreateType::class, $demande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $telephone = trim((string)$form->get('telephone')->getData());
            $nom = trim((string)$form->get('nom')->getData());
            $prenom = trim((string)$form->get('prenom')->getData());
            $adresse = trim((string)$form->get('adresse')->getData());

            // On réutilise un patient existant (fixtures) si même téléphone, sinon on crée
            $patient = $patientRepo->findOneByTelephone($telephone);

            if (!$patient) {
                $patient = new Patient();
                $patient->setTelephone($telephone);
            }

            $patient->setNom($nom)
                ->setPrenom($prenom)
                ->setAdresse($adresse);

            $demande->setPatient($patient);
            $demande->setStatut(DemandeRendezVous::STATUT_EN_ATTENTE);

            $em->persist($patient);
            $em->persist($demande);
            $em->flush();

            // Après enregistrement, on redirige vers la validation secrétaire
            return $this->redirectToRoute('rdv_validate', ['id' => $demande->getId()]);
        }

        return $this->render('rdv/create.html.twig', [
            'form' => $form,
        ]);
    }

    // PAGE 2 : Validation secrétaire
    #[Route('/rdv/validation/{id}', name: 'rdv_validate')]
    public function validate(
        int $id,
        Request $request,
        EntityManagerInterface $em,
        DemandeRendezVousRepository $repo
    ): Response {
        $demande = $repo->find($id);
        if (!$demande) {
            throw $this->createNotFoundException('Demande introuvable');
        }

        $form = $this->createForm(DemandeRendezVousValidationType::class, [
            'specialiste' => $demande->getSpecialiste(),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $specialiste = $form->get('specialiste')->getData();
            $decision = $form->get('decision')->getData();

            $demande->setSpecialiste($specialiste ? trim($specialiste) : null);

            if ($decision === 'OUI') {
                $demande->setStatut(DemandeRendezVous::STATUT_CONFIRME);
            } else {
                $demande->setStatut(DemandeRendezVous::STATUT_REFUSE);
            }

            $em->flush();

            return $this->render('rdv/success.html.twig', [
                'demande' => $demande,
            ]);
        }

        return $this->render('rdv/validate.html.twig', [
            'demande' => $demande,
            'form' => $form,
        ]);
    }
}
