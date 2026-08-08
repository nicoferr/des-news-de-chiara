<?php

namespace App\Controller;

use App\Repository\NewsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{
    #[Route('/admin/{order<\w+>?}', name: 'admin')]
    public function index(NewsRepository $newsRepository, ?string $order): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $newsList = $newsRepository->findAll();

        if($order === 'desc') {
            $newsList = array_reverse($newsList);
        }

        return $this->render('admin/index.html.twig', [
            'newsList' => $newsList,
            'order' => $order
        ]);
    }

}
