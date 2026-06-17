<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieController extends AbstractController
{
    private array $movies = [
        1 => ['id' => 1, 'title' => 'Вольт', 'year' => 2008, 'description' => 'Пес с именем Вольт который всю жизнь думал что обладает супергеройскими силами по ошибке попадает со съемочной площадки в реальный мир и погружается в него со всеми его трудностями, ведь его ждет долгий путь до дома'],
        2 => ['id' => 2, 'title' => 'Пираты Карибского Моря:Проклятие Черной Жемчужины', 'year' => 2003, 'description' => 'пирату Джеку Воробью,у которого отобрали его корабль, предстоит сразиться с командой проклятых пиратов, которые при свете луны превращаются в бессмертных скелетов. '],
        3 => ['id' => 3, 'title' => 'Мост в Терабитию', 'year' => 2007, 'description' => 'История о непростой жизни двух ребят которые решают найти убежище в выдуманной стране'],
    ];

    #[Route('/movies', name: 'movie_index')]
    public function index(): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $this->movies,
        ]);
    }

    #[Route('/movies/random', name: 'movie_random')]
    public function random(): Response
    {
        $randomId = array_rand($this->movies);
        return $this->redirectToRoute('movie_show', ['id' => $randomId]);
    }

    #[Route('/movies/{id}', name: 'movie_show')]
    public function show(int $id): Response
    {
        $movie = $this->movies[$id] ?? null;

        if (!$movie) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
}
