<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\NewsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class NewsController extends AbstractController
{
    #[Route('/{order<\w+>?}', name: 'news')]
    public function index(NewsRepository $newsRepository, ?string $order, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $newsList = $newsRepository->findBy(["status" => true]);
        $additionalImages = [];

        if($order === 'desc') {
            $newsList = array_reverse($newsList);
        }

        foreach($newsList as $news){
            $additionalImages[$news->getId()] = explode(',',$news->getAdditionalImages());
        }


        return $this->render('news/index.html.twig', [
            'newsList' => $newsList,
            'additionalImages' => $additionalImages,
            'order' => $order
        ]);
    }
}
