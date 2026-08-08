<?php

namespace App\Controller;

use App\Entity\News;
use App\Form\NewsType;
use App\Repository\NewsRepository;
use App\Services\UploadFileService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class NewsFormController extends AbstractController
{
    #[Route('/news/form', name: 'news_form')]
    #[Route('/edit/{id}', name: 'edit_form')]
    public function index(Request $request, News $news, UploadFileService $uploadFileService, EntityManagerInterface $em): Response
    {
        $edit = $news->getId() !== null && $news->isStatus();

        if(!$edit) {
            $news = new News();
        }

        $form = $this->createForm(NewsType::class, $news);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            /** @var UploadedFile $coverImageFile */
            $coverImageFile = $form->get('image')->getData();

            if(!empty($coverImageFile)) {
                $coverImageFilename = $uploadFileService->upload($coverImageFile,'cover_images');
                $news->setCoverImage($coverImageFilename);
            }

            $addImagesFiles = $form->get('images')->getData();

            if(!empty($addImagesFiles)) {
                $addImagesFileNames = [];
                forEach($addImagesFiles as $addImagesFile) {
                    /** @var UploadedFile $imageFile */
                    $imageFile = $addImagesFile;
                    $addImagesFileNames[] = $uploadFileService->upload($imageFile,'additional_images');
                }

                $news->setAdditionalImages(implode(',', $addImagesFileNames));
            }

            $news->setStatus(true);

            if(!$edit) {
                $news->setCreatedAt(new \DateTimeImmutable('now'));
                $em->persist($news);
            }
            $em->flush();

            return $this->redirectToRoute('admin');
        }

        return $this->render('news_form/index.html.twig', [
            'form' => $form->createView(),
            'edit' => $edit,
            'news' => $news
        ]);
    }

    #[Route('/news/delete/{id}', name: 'delete')]
    public function delete(News $news, NewsRepository $newsRepository, Filesystem $filesystem, EntityManagerInterface $entityManager ) : Response {

//        if(!empty($news->getCoverImage())) {
//            $filesystem->remove($this->getParameter("public_dir").'cover_images/'.$news->getCoverImage());
//        }
//
//        $images = explode(',', $news->getAdditionalImages());
//        foreach($images as $image) {
//            if(!empty($image)) {
//                $filesystem->remove($this->getParameter("public_dir").'additional_images/'.$image);
//            }
//        }
//
//        $entityManager->remove($news);

        $news->setStatus(false);

        $entityManager->flush();

        return $this->redirectToRoute('admin');
    }

    #[Route('/news/activate/{id}', name: 'activate')]
    public function activate(News $news, EntityManagerInterface $entityManager ) : Response {

        $news->setStatus(true);

        $entityManager->flush();

        return $this->redirectToRoute('admin');
    }
}
