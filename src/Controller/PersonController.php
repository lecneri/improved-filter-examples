<?php

namespace App\Controller;

use App\Filter\PersonFilter;
use App\Repository\PersonRepository;
use Lecneri\ImprovedFilter\Form\FilterType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PersonController extends AbstractController
{
    #[Route('/person', name: 'app_person')]
    #[Route('/', name: 'app_home')]
    public function index(Request $request, PersonRepository $personRepository): Response
    {
        $filterData = new PersonFilter();
        $filterForm = $this->createForm(FilterType::class, $filterData);
        $filterForm->handleRequest($request);
        $people = $personRepository->applyFilterAndGetQueryBuilder($filterData)->getQuery()->getResult();
        return $this->render('person/index.html.twig', [
            'filter_form' => $filterForm,
            'people' => $people,
        ]);
    }
}
