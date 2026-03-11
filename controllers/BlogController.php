<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */


class BlogController extends AbstractController
{
    public function home() : void
    {   
        $postManager = new PostManager();
        $posts = $postManager->findLatest();
        $categoryManager = new CategoryManager();
        $categories = $categoryManager->findAll();
        $this->render("home", ['posts' => $posts , 'categories' => $categories]);
    }

    public function category(string $categoryId) : void
    {
        $categoryManager = new CategoryManager();
        $category = $categoryManager->findOne((int)$categoryId);
        if($category === null) {
            $this->redirect('index.php');
            return;
        }
        $categories = $categoryManager->findAll();
        $postManager = new PostManager();
        $posts = $postManager->findByCategory((int)$categoryId);
        $this->render("category", ['category' => $category, 'posts' => $posts , 'categories' => $categories]);

    }

    public function post(string $postId) : void
    {
        $postManager = new PostManager();
        $post = $postManager->findOne((int)$postId);
        if($post === null) {
            $this->redirect('index.php');
            return;
        } 
        $commentManager = new CommentManager();
        $comment = $commentManager->findByPost((int)$postId);
        $categoryManager = new CategoryManager();
        $categories = $categoryManager->findAll();
        $this->render("post", ['post' => $post, 'comment' => $comment, 'categories' => $categories]);

    }

    public function checkComment() : void
    {   
        if(!isset($_POST['csrf-token'], $_POST['content'], $_POST['post_id'])){
            $this->redirect('index.php');
            return;
        }
        $csrfManager = new CSRFTokenManager();
        if($csrfManager->validateCSRFToken($_POST['csrf-token']) === false){
        
        $this->redirect("index.php");
        return;
    }
    $content = htmlspecialchars($_POST['content']);
    $postManager = new PostManager();
    $post = $postManager->findOne((int)$_POST['post_id']);
    if($post === null) {
        $this->redirect('index.php');
        return;
    }
    $userManager = new UserManager();
    $user = $userManager->findOne($_SESSION['user_id']);
    $comment = new Comment($content, $user, $post);
    $commentManager = new CommentManager();
    $commentManager->create($comment);
    
    $this->redirect("index.php?route=post&post_id=" . $post->getId());
}
}