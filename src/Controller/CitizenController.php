<?php

namespace App\Controller;

use App\Entity\Citizen;
use App\Form\CitizenType;
use App\Repository\CitizenRepository;
use App\Service\CitizenService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CitizenController extends AbstractController
{
    #[Route('/', name: 'app_citizen')]
    public function index(
        Request $request,
        CitizenService $citizenService
    ): Response {

        $citizen = new Citizen();

        $form = $this->createForm(
            CitizenType::class,
            $citizen
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            try {

                $citizenService->create($citizen);

                $this->addFlash(
                    'success',
                    'Cidadão cadastrado com sucesso!'
                );

                return $this->redirectToRoute('app_citizen');

            } catch (\Exception $e) {

                $this->addFlash(
                    'danger',
                    $e->getMessage()
                );
            }
        }

        return $this->render('citizen/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/search', name: 'app_citizen_search')]
    public function search(
        Request $request,
        CitizenRepository $repository
    ): Response {

        $term = trim(
            $request->query->get('term', '')
        );

        $citizens = [];

        if (!empty($term)) {
            $citizens = $repository->searchByNameOrCpf($term);
        }

        return $this->render('citizen/search.html.twig', [
            'term' => $term,
            'citizens' => $citizens
        ]);
    }
}