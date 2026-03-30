<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class IndexController extends AbstractController
{
    #[Route('/')]
    public function home()
    {
        $articles = ['Article 1', 'Article 2', 'Article 3'];
        return $this->render('article/index.html.twig', ['articles' => $articles]);
    }
}