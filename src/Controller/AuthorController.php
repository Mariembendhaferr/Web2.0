<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AuthorRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Author;

final class AuthorController extends AbstractController
{
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    #[Route('/getAll', name: 'app_get')]
    public function getAllAuthor(AuthorRepository $authorRepo): Response
    {
        $authors = $authorRepo->findAll();
        
        return $this->render('author/index.html.twig', [
            'authors' => $authors,
        ]);
    }
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    #[Route('/addAll', name: 'app_add')]
    public function addAllAuthor(ManagerRegistry $em): Response
    {
      $auth1 = new Author();
      $auth1->setUsername('Victor Hugo');
      $auth1->setEmail('victor@esprit.tn');

      $auth2 = new Author();
      $auth2->setUsername('Glory');
      $auth2->setEmail('Glory@esprit.tn');

      $em->getManager()->persist($auth1);
      $em->getManager()->persist($auth2);
      $em->getManager()->flush();
      
      return new Response('Ajout avec success');
    }
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    #[Route('/rmAll/{id}', name: 'app_rm')]
    public function deleteAuthor(AuthorRepository $authorRepo,ManagerRegistry $em, $id): Response
    {
        $author = $authorRepo->find($id);
        if (!$author) {
            throw $this->createNotFoundException(
                'No author found for id '.$id
            );
        }
        $em->getManager()->remove($author);
        $em->getManager()->flush();
      
      return new Response('delete avec success');
    }

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    #[Route('/editAll/{id}', name: 'app_edit')]
    public function editAuthor(AuthorRepository $authorRepo,ManagerRegistry $em, $id): Response
    {
        $author = $authorRepo->find($id);
        if (!$author) {
            throw $this->createNotFoundException(
                'No author found for id '.$id
            );
        }
        $author->setUsername('Updated Name');
        $author->setEmail('updated@email.com');
    
        $em->getManager()->flush();
    
        return new Response('Author updated successfully!');
    }
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////    
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    #[Route('/author/list', name: 'list_author')]
    public function listAuthors(): Response
    {
        $authors = array(
        array('id' => 1, 'picture' => '/images/Victor-Hugo.jpg','username' => 'Victor Hugo', 'email' =>
        'victor.hugo@gmail.com ', 'nb_books' => 100),
        array('id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => ' William Shakespeare', 'email' =>
        ' william.shakespeare@gmail.com', 'nb_books' => 200 ),
        array('id' => 3, 'picture' => '/images/Taha-Hussein.jpg','username' => 'Taha Hussein', 'email' =>
        'taha.hussein@gmail.com', 'nb_books' => 300),
        );

        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    #[Route('/author/details/{id}', name: 'detail_author')]
    public function authorDetails(string $id ): Response
    {
        $authors = [
        ['id' => 1, 'picture' => '/images/Victor-Hugo.jpg','username' => 'Victor Hugo','email'=>'victor.hugo@gmail.com','nb_books'=>100],
        ['id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => 'William Shakespeare','email'=>'william.shakespeare@gmail.com','nb_books'=>200],
        ['id' => 3, 'picture' => '/images/Taha-Hussein.jpg','username' => 'Taha Hussein','email'=>'taha.hussein@gmail.com','nb_books'=>300],
    ];

        $author = null;
        for ($i = 0; $i < count($authors); $i++) {
            if ($authors[$i]['id'] == $id) {
                $author = $authors[$i];
                break;
            }
        }

        if(!$author){
            throw $this->createNotFoundException('Auteur non trouvé');
        }

        return $this->render('author/showAuthor.html.twig', [
            'author' => $author,
        ]);
    }
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    #[Route('/author/{name}', name: 'show_author')]
    public function showAuthor(string $name ): Response
    {
        /*return new Response('The author is : ' . $name);*/
        return $this->render('author/show.html.twig', [
            'name' => $name,
        ]);
    }
}
