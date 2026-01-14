<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig');
    }

    #[Route('/about')]
    public function about(): Response
    {
        return $this->render('home/about.html.twig');
    }

    #[Route('/projects')]
    public function projects(): Response
    {
        $projects = [
            [
                'name' => 'AI Student Assistant',
                'description' => 'Full-stack AI-powered chatbot application for university students',
                'language' => 'JavaScript',
                'url' => 'https://github.com/whybecauseican/ai-student-assistant',
                'icon' => '🤖',
                'technologies' => ['JavaScript', 'AI', 'Chat'],
            ],
            [
                'name' => 'Gov Advisor Chatbot',
                'description' => 'Strategic Governance & Public Sentiment Assistant for elected officials',
                'language' => 'Python',
                'url' => 'https://github.com/whybecauseican/govAdvisorChatbot',
                'icon' => '🏛️',
                'technologies' => ['Python', 'AI', 'NLP'],
            ],
            [
                'name' => 'Kabaw Flask Chat Client',
                'description' => 'Simple WebSocket chat client built with Flask and JavaScript for real-time messaging',
                'language' => 'HTML/Flask',
                'url' => 'https://github.com/whybecauseican/kabaw-flask-chat-client',
                'icon' => '💬',
                'technologies' => ['Flask', 'WebSocket', 'JavaScript'],
            ],
            [
                'name' => 'AWS EC2 Infrastructure',
                'description' => 'Cloud architecture, DevOps practices, and scalable application deployment',
                'language' => 'Shell/Infrastructure',
                'url' => 'https://github.com/whybecauseican/---Follow-docs-aws-setup.md-to-recreate-the-infrastructure',
                'icon' => '☁️',
                'technologies' => ['AWS', 'EC2', 'DevOps'],
            ],
            [
                'name' => 'Tala Calendar',
                'description' => 'Smart Calendar for students with AI assistant, reminders, and time management',
                'language' => 'Java',
                'url' => 'https://github.com/whybecauseican/Tala-Calendar',
                'icon' => '📅',
                'technologies' => ['Java', 'AI', 'NLP'],
            ],
            [
                'name' => 'ChatGPT Clone',
                'description' => 'AI-powered chat application inspired by ChatGPT',
                'language' => 'JavaScript',
                'url' => 'https://github.com/whybecauseican/chatgpt-clone',
                'icon' => '✨',
                'technologies' => ['JavaScript', 'React', 'API'],
            ],
        ];

        return $this->render('home/projects.html.twig', [
            'projects' => $projects,
        ]);
    }

    #[Route('/contact')]
    public function contact(): Response
    {
        return $this->render('home/contact.html.twig');
    }
}