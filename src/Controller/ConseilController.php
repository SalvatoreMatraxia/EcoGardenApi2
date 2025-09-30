<?php

namespace App\Controller;

use App\Entity\Conseil;
use App\Entity\Month;
use App\Repository\ConseilRepository;
use App\Repository\MonthRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ConseilController extends AbstractController
{
    #[Route('/conseil', name: 'conseil_current_month', methods: ['GET'])]
    public function getCurrentMonthConseils(ConseilRepository $conseilRepository): JsonResponse
    {
        $currentMonth = (int)date('n');
        return $this->index($currentMonth, $conseilRepository);
    }

    #[Route('/conseil/{mois}', name: 'conseil_by_month', methods: ['GET'], requirements: ['mois' => '\d+'])]
    public function index(int $mois, ConseilRepository $conseilRepository): JsonResponse
    {
        if ($mois < 1 || $mois > 12) {
            return $this->json(['error' => 'Le mois doit être entre 1 et 12'], 400);
        }
        $conseils = $conseilRepository->findByMonth($mois);
        return $this->json($conseils, 200, [], ['groups' => ['conseil.read']]);
    }

    #[Route('/conseil', name: 'conseil_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        MonthRepository $monthRepository,
        ValidatorInterface $validator
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['content'])) {
            return $this->json(['error' => 'Le contenu du conseil est requis'], 400);
        }

        if (!isset($data['months']) || !is_array($data['months']) || empty($data['months'])) {
            return $this->json(['error' => 'Au moins un mois doit être spécifié'], 400);
        }

        $conseil = new Conseil();
        $conseil->setContent($data['content']);

        // Ajouter les mois
        foreach ($data['months'] as $monthId) {
            if (!is_numeric($monthId) || $monthId < 1 || $monthId > 12) {
                return $this->json(['error' => "Mois invalide: $monthId"], 400);
            }

            $month = $monthRepository->find($monthId);
            if (!$month) {
                return $this->json(['error' => "Mois non trouvé: $monthId"], 404);
            }

            $conseil->addMonth($month);
        }

        $errors = $validator->validate($conseil);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return $this->json(['errors' => $errorMessages], 400);
        }

        $entityManager->persist($conseil);
        $entityManager->flush();

        return $this->json($conseil, 201, [], ['groups' => ['conseil.read']]);
    }

    #[Route('/conseil/{id}', name: 'conseil_update', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function update(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        MonthRepository $monthRepository,
        ValidatorInterface $validator
    ): JsonResponse {
        $conseil = $entityManager->getRepository(Conseil::class)->find($id);

        if (!$conseil) {
            return $this->json(['error' => 'Conseil non trouvé'], 404);
        }

        $data = json_decode($request->getContent(), true);
        if (!$data) {
            return $this->json(['error' => 'Données invalides'], 400);
        }

        // Mettre à jour le contenu si fourni
        if (isset($data['content'])) {
            $conseil->setContent($data['content']);
        }

        // Mettre à jour les mois si fournis
        if (isset($data['months'])) {
            if (!is_array($data['months'])) {
                return $this->json(['error' => 'Les mois doivent être un tableau'], 400);
            }

            // Supprimer tous les mois existants
            foreach ($conseil->getMonths() as $month) {
                $conseil->removeMonth($month);
            }

            // Ajouter les nouveaux mois
            foreach ($data['months'] as $monthId) {
                if (!is_numeric($monthId) || $monthId < 1 || $monthId > 12) {
                    return $this->json(['error' => "Mois invalide: $monthId"], 400);
                }

                $month = $monthRepository->find($monthId);
                if (!$month) {
                    return $this->json(['error' => "Mois non trouvé: $monthId"], 404);
                }

                $conseil->addMonth($month);
            }
        }

        $errors = $validator->validate($conseil);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return $this->json(['errors' => $errorMessages], 400);
        }

        $entityManager->flush();

        return $this->json($conseil, 200, [], ['groups' => ['conseil.read']]);
    }

    #[Route('/conseil/{id}', name: 'conseil_delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $conseil = $entityManager->getRepository(Conseil::class)->find($id);

        if (!$conseil) {
            return $this->json(['error' => 'Conseil non trouvé'], 404);
        }

        $entityManager->remove($conseil);
        $entityManager->flush();

        return $this->json(['message' => 'Conseil supprimé avec succès'], 200);
    }
}
